<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFormFieldRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('form'));
    }

    public function rules(): array
    {
        $rules = [
            'type' => 'required|in:text,email,number,textarea,select,radio,checkbox',
            'label' => 'required|string|max:255',
            'placeholder' => 'nullable|string|max:255',
            'required' => 'boolean',
        ];

        // Si el tipo requiere opciones, validarlas
        if (in_array($this->input('type'), ['select', 'radio', 'checkbox'])) {
            $rules['options'] = 'required|array|min:1';
            $rules['options.*'] = 'required|string|max:255';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'type.required' => 'El tipo de campo es obligatorio.',
            'type.in' => 'El tipo de campo seleccionado no es válido.',
            'label.required' => 'La etiqueta del campo es obligatoria.',
            'label.max' => 'La etiqueta no puede tener más de 255 caracteres.',
            'placeholder.max' => 'El placeholder no puede tener más de 255 caracteres.',
            'options.required' => 'Este tipo de campo requiere al menos una opción.',
            'options.min' => 'Debe agregar al menos una opción.',
            'options.*.required' => 'Todas las opciones deben tener un valor.',
            'options.*.max' => 'Las opciones no pueden tener más de 255 caracteres.',
        ];
    }
}