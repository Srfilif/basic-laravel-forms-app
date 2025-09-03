<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\FormResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon; // Para manejar fechas y horas
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage; // Don't forget to import Storage

class FormResponseController extends Controller
{
    /**
     * Muestra el formulario para que un usuario lo complete.
     * Esta ruta será pública.
     *
     * @param  \App\Models\Form  $form
     * @return \Illuminate\View\View
     */
    public function showPublicForm(Form $form)
    {
        // Cargar los campos del formulario y sus opciones para mostrar el formulario al público
        $form->load('fields.options');

        // Retorna la vista 'public_forms.show' con los datos del formulario
        return view('public_forms.show', compact('form'));
    }

    /**
     * Almacena las respuestas enviadas por un usuario para un formulario.
     * Esta ruta será pública.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Form  $form
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request, Form $form)
    {
        $rules = [];
        foreach ($form->fields as $field) {
            $fieldName = 'field_' . $field->id;
            $fieldRules = [];

            // Add 'nullable' or 'required' based on field configuration
            if ($field->required) {
                $fieldRules[] = 'required';
            } else {
                $fieldRules[] = 'nullable';
            }

            // Add specific validation rules based on field type
            switch ($field->type) {
                case 'email':
                    $fieldRules[] = 'email';
                    break;
                case 'number':
                    $fieldRules[] = 'numeric';
                    break;
                case 'checkbox':
                    $fieldRules[] = 'array'; // Checkboxes should be an array
                    break;
                case 'file':
                    $fieldRules[] = 'file'; // Must be a file
                    // Add file specific rules from properties
                    $properties = json_decode($field->properties);
                    if ($properties) {
                        if (isset($properties->allowed_file_types) && $properties->allowed_file_types) {
                            // Ensure the 'accept' attribute in HTML matches this for better UX
                            $fieldRules[] = 'mimes:' . str_replace(' ', '', $properties->allowed_file_types);
                        }
                        if (isset($properties->max_file_size) && $properties->max_file_size > 0) {
                            $fieldRules[] = 'max:' . $properties->max_file_size; // Laravel's 'max' for files is in KB
                        }
                    }
                    break;
                case 'multiple_files':
                    $fieldRules[] = 'array'; // Must be an array of files
                    $fieldRules[] = 'min:1'; // Requires at least one file if 'required'
                    // For multiple files, apply rules to each item in the array
                    $itemRules = ['file'];
                    $properties = json_decode($field->properties);
                    if ($properties) {
                        if (isset($properties->allowed_file_types) && $properties->allowed_file_types) {
                            $itemRules[] = 'mimes:' . str_replace(' ', '', $properties->allowed_file_types);
                        }
                        if (isset($properties->max_file_size) && $properties->max_file_size > 0) {
                            $itemRules[] = 'max:' . $properties->max_file_size;
                        }
                    }
                    $rules[$fieldName . '.*'] = implode('|', $itemRules); // Apply rules to each file
                    break;
                default:
                    $fieldRules[] = 'string'; // Default to string for text, textarea, etc.
                    $fieldRules[] = 'max:255'; // Common max length
                    break;
            }

            // If the field has options (select, radio, checkbox), validate against them
            if (in_array($field->type, ['select', 'radio', 'checkbox']) && $field->options->isNotEmpty()) {
                $validOptions = $field->options->pluck('option_value')->toArray();
                if ($field->type === 'checkbox') {
                    // For checkboxes, each element of the array must be in the valid options
                    // This rule is added to the wildcard field name below if it applies
                } else {
                    // For select and radio, the single value must be in the valid options
                    $fieldRules[] = Rule::in($validOptions);
                }
            }

            // Special handling for checkboxes where values are validated per item if they come in as an array
            if ($field->type === 'checkbox' && $field->options->isNotEmpty()) {
                $validOptions = $field->options->pluck('option_value')->toArray();
                 // This ensures that even if it's an array, each individual value is valid
                $rules[$fieldName . '.*'] = ['string', Rule::in($validOptions)];
            }

            // Final assembly of rules for the main field name
            if (!isset($rules[$fieldName])) { // Avoid overwriting if '.*' rule was already set
                $rules[$fieldName] = implode('|', $fieldRules);
            }
        }

        // Log the generated rules for debugging if needed
        Log::info('Validation Rules:', $rules);

        try {
            $validatedData = $request->validate($rules);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error for Form ' . $form->id . ':', $e->errors());
            return redirect()->back()->withInput()->withErrors($e->errors());
        } catch (\Exception $e) {
            Log::error('Unexpected error during validation: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Ocurrió un error inesperado durante la validación del formulario.');
        }


        // Create a new form response
        $formResponse = $form->responses()->create([
            'submitted_at' => Carbon::now(), // Record submission date and time
        ]);

        // Save each individual answer
        foreach ($form->fields as $field) {
            $answerValue = null; // Default to null, will be populated based on type
            $fieldName = 'field_' . $field->id;

            if ($field->type === 'file') {
                if ($request->hasFile($fieldName)) {
                    $uploadedFile = $request->file($fieldName);
                    // Store the file and get its path
                    $answerValue = $uploadedFile->store('form_uploads'); // Stores in storage/app/form_uploads
                    Log::info("File stored for field {$field->id}: " . $answerValue);
                } else {
                    // If not required and no file, answerValue remains null.
                    // If required and no file, validation should have caught it.
                    $answerValue = null; // Explicitly set null if no file, if database allows it
                    Log::warning("No file uploaded for field {$field->id}, type 'file'. Required: " . ($field->required ? 'Yes' : 'No'));
                }
            } elseif ($field->type === 'multiple_files') {
                if ($request->hasFile($fieldName)) {
                    $paths = [];
                    foreach ($request->file($fieldName) as $file) {
                        $paths[] = $file->store('form_uploads');
                    }
                    $answerValue = json_encode($paths); // Store an array of paths as JSON string
                    Log::info("Multiple files stored for field {$field->id}: " . $answerValue);
                } else {
                    // If not required and no files, answerValue remains null.
                    // If required and no files, validation should have caught it.
                    $answerValue = null; // Explicitly set null if no files, if database allows it
                    Log::warning("No files uploaded for field {$field->id}, type 'multiple_files'. Required: " . ($field->required ? 'Yes' : 'No'));
                }
            } elseif ($field->type === 'checkbox') {
                $checkboxValues = $request->input($fieldName);
                if (is_array($checkboxValues)) {
                    $answerValue = json_encode($checkboxValues); // Encode array to JSON string
                } else {
                    $answerValue = json_encode([]); // Ensure an empty array for no selections
                }
            } else {
                // For all other field types (text, textarea, email, number, select, radio)
                $answerValue = $request->input($fieldName);
            }

            // If a required field's value is truly empty/null at this point,
            // it means validation failed to catch it, or the database column is NOT NULL
            // and we're trying to insert NULL.
            // Ensure $answerValue is an empty string for required fields if no specific value is captured
            // and the database column doesn't allow NULL.
            if ($field->required && is_null($answerValue) && !in_array($field->type, ['file', 'multiple_files'])) {
                $answerValue = ''; // Fallback to empty string for required non-file fields
            }

            $formResponse->answers()->create([
                'form_field_id' => $field->id,
                'answer_value' => $answerValue,
            ]);
        }

        // Redirect to a thank you page
        return redirect()->route('public_forms.thank_you', $form->id)
                         ->with('success', '¡Gracias por completar el formulario!');
    }

    /**
     * Muestra la página de agradecimiento después de enviar un formulario.
     *
     * @param  \App\Models\Form  $form
     * @return \Illuminate\View\View
     */
    public function thankYou(Form $form)
    {
        return view('public_forms.thank_you', compact('form'));
    }

    /**
     * Muestra una lista de todas las respuestas para un formulario específico.
     *
     * @param  \App\Models\Form  $form
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function index(Form $form)
    {
        // Asegurarse de que el usuario autenticado sea el propietario del formulario
        if ($form->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para ver las respuestas de este formulario.');
        }

        // Cargar las respuestas del formulario, incluyendo las respuestas individuales y sus campos asociados
        $responses = $form->responses()->with('answers.formField')->orderBy('submitted_at', 'desc')->get();

        // Obtener los campos del formulario para usar como encabezados de columna
        $formFields = $form->fields()->orderBy('order')->get();

        // Retorna la vista 'forms.responses.index' con las respuestas y los campos
        return view('forms.responses.index', compact('form', 'responses', 'formFields'));
    }

    /**
     * Muestra una respuesta específica de un formulario.
     *
     * @param  \App\Models\FormResponse  $formResponse
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function show(FormResponse $formResponse)
    {
        // Asegurarse de que el usuario autenticado sea el propietario del formulario
        if ($formResponse->form->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para ver esta respuesta.');
        }

        // Cargar las respuestas individuales y sus campos asociados
        $formResponse->load('answers.formField');

        // Retorna la vista 'forms.responses.show' con la respuesta
        return view('forms.responses.show', compact('formResponse'));
    }

    /**
     * Elimina una respuesta de formulario específica.
     *
     * @param  \App\Models\FormResponse  $formResponse
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(FormResponse $formResponse)
    {
        // Asegurarse de que el usuario autenticado sea el propietario del formulario
        if ($formResponse->form->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para eliminar esta respuesta.');
        }

        $formId = $formResponse->form_id; // Guardar el ID del formulario antes de eliminar la respuesta

        // Eliminar la respuesta del formulario (esto también eliminará las respuestas individuales)
        $formResponse->delete();

        // Redirigir de vuelta a la página de respuestas del formulario
        return redirect()->route('forms.responses.index', $formId)
                         ->with('success', 'Respuesta eliminada exitosamente.');
    }
}
