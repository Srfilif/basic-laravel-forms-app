<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\FormField;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

class FormFieldController extends Controller
{
    /**
     * Constructor para aplicar middleware de autenticación.
     */
    public function __construct()
    {
        // Puedes aplicar middleware aquí si es necesario, por ejemplo:
        // $this->middleware('auth');
    }

    /**
     * Muestra el formulario para añadir un nuevo campo a un formulario.
     *
     * @param  \App\Models\Form  $form
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function create(Form $form)
    {
        // Asegurarse de que el usuario autenticado sea el propietario del formulario
        if ($form->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para añadir campos a este formulario.');
        }

        // Retorna la vista 'form_fields.create' para añadir un campo al formulario dado
        return view('form_fields.create', compact('form'));
    }


    public function store(Request $request, Form $form)
    {
        try {
            // Validar los datos del campo
            $validatedData = $request->validate([
                'type' => ['required', 'string', Rule::in(['text', 'textarea', 'email', 'number', 'select', 'radio', 'checkbox', 'file', 'multiple_files'])], // Añadido 'file' y 'multiple_files'
                'label' => ['required', 'string', 'max:255'],
                'placeholder' => ['nullable', 'string', 'max:255'],
                'required' => ['nullable', 'boolean'],
                'options' => ['nullable', 'array'],
                'options.*.value' => ['required_with:options', 'string', 'max:255'],
                // Para campos de archivo, podrías añadir validaciones adicionales si es necesario
                // Por ejemplo, para restringir tipos de archivo o tamaño, aunque esto se manejaría más en el proceso de subida
                'allowed_file_types' => ['nullable', 'string', 'max:255'], // Por ejemplo, 'pdf,doc,docx'
                'max_file_size' => ['nullable', 'integer', 'min:0'], // Tamaño máximo en KB
            ]);

            // Determinar el siguiente orden para el campo
            $nextOrder = ($form->fields()->max('order') ?? 0) + 1;

            // Crear el nuevo campo
            $field = $form->fields()->create([
                'type' => $validatedData['type'],
                'label' => $validatedData['label'],
                'placeholder' => $validatedData['placeholder'] ?? null,
                'required' => $validatedData['required'] ?? false,
                'order' => $nextOrder,
                // Almacenar las propiedades adicionales para campos de archivo
                'properties' => in_array($validatedData['type'], ['file', 'multiple_files']) ? json_encode([
                    'allowed_file_types' => $validatedData['allowed_file_types'] ?? null,
                    'max_file_size' => $validatedData['max_file_size'] ?? null,
                ]) : null,
            ]);

            if (!$field) {
                return redirect()->back()->withInput()->withErrors(['field' => 'No se pudo crear el campo.']);
            }

            // Si hay opciones, crearlas (aplicable para select, radio, checkbox)
            if (in_array($field->type, ['select', 'radio', 'checkbox']) && !empty($validatedData['options'])) {
                foreach ($validatedData['options'] as $index => $optionData) {
                    $created = $field->options()->create([
                        'option_value' => $optionData['value'],
                        'order' => $index + 1,
                    ]);

                    if (!$created) {
                        return redirect()->back()->withInput()->withErrors(['options' => 'No se pudo crear una de las opciones.']);
                    }
                }
            }

            return redirect()->route('forms.edit', $form->id)
                             ->with('success', 'Campo añadido exitosamente.');

        } catch (\Exception $e) {
            // Registrar el error para debug
            Log::error('Error al crear campo: ' . $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Ocurrió un error inesperado al crear el campo.']);
        }
    }

    /**
     * Muestra el formulario para editar un campo existente.
     *
     * @param  \App\Models\FormField  $field
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function edit(FormField $field)
    {
        // Asegurarse de que el usuario autenticado sea el propietario del formulario al que pertenece el campo
        if ($field->form->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para editar este campo.');
        }

        // Cargar las opciones del campo si las tiene
        $field->load('options');

        // Retorna la vista 'form_fields.edit' con los datos del campo
        return view('form_fields.edit', compact('field'));
    }

    /**
     * Actualiza un campo existente en la base de datos.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\FormField  $field
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, FormField $field)
    {
        // Asegurarse de que el usuario autenticado sea el propietario del formulario al que pertenece el campo
        if ($field->form->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para actualizar este campo.');
        }

        // Validar los datos de entrada para el campo
        $validatedData = $request->validate([
            'type' => ['required', 'string', Rule::in(['text', 'textarea', 'email', 'number', 'select', 'radio', 'checkbox', 'file', 'multiple_files'])], // Añadido 'file' y 'multiple_files'
            'label' => 'required|string|max:255',
            'placeholder' => 'nullable|string|max:255',
            'required' => 'boolean',
            'order' => 'required|integer', // El orden del campo
            'options' => 'nullable|array',
            'options.*.id' => 'nullable|exists:form_field_options,id', // ID de opción existente
            'options.*.value' => 'required_with:options|string|max:255',
            'options_to_delete' => 'nullable|array', // IDs de opciones a eliminar
            'options_to_delete.*' => 'exists:form_field_options,id',
            // Validaciones adicionales para campos de archivo en la actualización
            'allowed_file_types' => ['nullable', 'string', 'max:255'],
            'max_file_size' => ['nullable', 'integer', 'min:0'],
        ]);

        // Actualizar los atributos del campo
        $field->update([
            'type' => $validatedData['type'],
            'label' => $validatedData['label'],
            'placeholder' => $validatedData['placeholder'],
            'required' => $validatedData['required'] ?? false,
            'order' => $validatedData['order'],
            // Actualizar las propiedades adicionales para campos de archivo
            'properties' => in_array($validatedData['type'], ['file', 'multiple_files']) ? json_encode([
                'allowed_file_types' => $validatedData['allowed_file_types'] ?? null,
                'max_file_size' => $validatedData['max_file_size'] ?? null,
            ]) : null,
        ]);

        // Eliminar opciones marcadas para eliminación
        if (isset($validatedData['options_to_delete'])) {
            $field->options()->whereIn('id', $validatedData['options_to_delete'])->delete();
        }

        // Actualizar o crear opciones (solo si el tipo de campo lo requiere)
        if (in_array($field->type, ['select', 'radio', 'checkbox'])) {
            if (isset($validatedData['options'])) {
                foreach ($validatedData['options'] as $index => $optionData) {
                    if (isset($optionData['id'])) {
                        // Actualizar opción existente
                        $field->options()->where('id', $optionData['id'])->update([
                            'option_value' => $optionData['value'],
                            'order' => $index + 1,
                        ]);
                    } else {
                        // Crear nueva opción
                        $field->options()->create([
                            'option_value' => $optionData['value'],
                            'order' => $index + 1,
                        ]);
                    }
                }
            }
        } else {
            // Si el campo cambió a un tipo sin opciones, eliminarlas todas
            $field->options()->delete();
        }

        // Redirigir de vuelta a la página de edición del formulario
        return redirect()->route('forms.edit', $field->form_id)
                         ->with('success', 'Campo actualizado exitosamente.');
    }

    /**
     * Elimina un campo de la base de datos.
     *
     * @param  \App\Models\FormField  $field
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(FormField $field)
    {
        // Asegurarse de que el usuario autenticado sea el propietario del formulario al que pertenece el campo
        if ($field->form->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para eliminar este campo.');
        }

        $formId = $field->form_id; // Guardar el ID del formulario antes de eliminar el campo

        // Eliminar el campo (esto también eliminará sus opciones y respuestas de respuestas asociadas)
        $field->delete();

        // Redirigir de vuelta a la página de edición del formulario
        return redirect()->route('forms.edit', $formId)
                         ->with('success', 'Campo eliminado exitosamente.');
    }

    /**
     * Reordena los campos de un formulario.
     * Este método podría ser llamado por AJAX o un formulario oculto.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Form  $form
     * @return \Illuminate\Http\RedirectResponse
     */
    public function reorder(Request $request, Form $form)
    {
        // Asegurarse de que el usuario autenticado sea el propietario del formulario
        if ($form->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para reordenar los campos de este formulario.');
        }

        $request->validate([
            'field_ids' => 'required|array',
            'field_ids.*' => 'exists:form_fields,id',
        ]);

        foreach ($request->input('field_ids') as $index => $fieldId) {
            // Asegurarse de que el campo pertenezca al formulario y al usuario
            $field = $form->fields()->where('id', $fieldId)->first();
            if ($field) {
                $field->update(['order' => $index + 1]);
            }
        }

        return redirect()->route('forms.edit', $form->id)
                         ->with('success', 'Campos reordenados exitosamente.');
    }
}