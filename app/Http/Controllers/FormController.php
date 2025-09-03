<?php

namespace App\Http\Controllers;

use App\Models\Form;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class FormController extends Controller
{
    /**
     * Constructor para aplicar middleware de autenticación.
     */
    public function __construct()
    {
       
    }

    /**
     * Muestra una lista de todos los formularios del usuario autenticado.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Obtener los formularios del usuario autenticado, ordenados por fecha de creación descendente
        $forms = Auth::user()->forms()->orderBy('created_at', 'desc')->get();

        // Pasar los formularios a la vista 'forms.index'
        return view('forms.index', compact('forms'));
    }

    /**
     * Muestra el formulario para crear un nuevo formulario.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        // Retorna la vista 'forms.create' para la creación de un nuevo formulario
        return view('forms.create');
    }

    /**
     * Almacena un nuevo formulario en la base de datos.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validar los datos de entrada del formulario
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Crear un nuevo formulario asociado al usuario autenticado
        $form = Auth::user()->forms()->create([
            'title' => $request->input('title'),
            'description' => $request->input('description'),
        ]);

        // Redirigir al usuario a la página de edición del formulario recién creado
        // Esto permite al usuario empezar a añadir campos inmediatamente
        return redirect()->route('forms.edit', $form->id)
                         ->with('success', 'Formulario creado exitosamente. ¡Ahora puedes añadir campos!');
    }

    /**
     * Muestra un formulario específico, incluyendo sus campos y opciones.
     *
     * @param  \App\Models\Form  $form
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function show(Form $form)
    {
        // Asegurarse de que el usuario autenticado sea el propietario del formulario
        if ($form->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para ver este formulario.');
        }

        // Cargar los campos del formulario y sus opciones asociadas
        // Esto es crucial para construir el formulario en la vista
        $form->load('fields.options');

        // Retorna la vista 'forms.show' con los datos del formulario
        return view('forms.show', compact('form'));
    }

    /**
     * Muestra el formulario para editar un formulario existente.
     *
     * @param  \App\Models\Form  $form
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function edit(Form $form)
    {
        // Asegurarse de que el usuario autenticado sea el propietario del formulario
        if ($form->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para editar este formulario.');
        }

        // Cargar los campos del formulario y sus opciones para la edición
        $form->load('fields.options');

        // Retorna la vista 'forms.edit' con los datos del formulario
        return view('forms.edit', compact('form'));
    }

    /**
     * Actualiza un formulario existente en la base de datos.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Form  $form
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Form $form)
    {
        // Asegurarse de que el usuario autenticado sea el propietario del formulario
        if ($form->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para actualizar este formulario.');
        }

        // Validar los datos de entrada
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Actualizar los atributos del formulario
        $form->update([
            'title' => $request->input('title'),
            'description' => $request->input('description'),
        ]);

        // Redirigir de vuelta a la página de edición con un mensaje de éxito
        return redirect()->route('forms.edit', $form->id)
                         ->with('success', 'Formulario actualizado exitosamente.');
    }

    /**
     * Elimina un formulario de la base de datos.
     *
     * @param  \App\Models\Form  $form
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Form $form)
    {
        // Asegurarse de que el usuario autenticado sea el propietario del formulario
        if ($form->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para eliminar este formulario.');
        }

        // Eliminar el formulario (esto también eliminará los campos, opciones, respuestas y respuestas de respuestas
        // debido a las configuraciones de cascada en las migraciones, si las has definido)
        $form->delete();

        // Redirigir al índice de formularios con un mensaje de éxito
        return redirect()->route('forms.index')
                         ->with('success', 'Formulario eliminado exitosamente.');
    }
}
