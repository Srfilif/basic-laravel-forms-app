@extends('layouts.app')

@section('title', 'Editar Campo: ' . $field->label)

@section('content')
<div class="bg-white p-6 rounded-lg shadow-md max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Editar Campo: <span class="text-blue-600">{{ $field->label }}</span></h1>

    <form action="{{ route('fields.update', $field->id) }}" method="POST">
        @csrf
        @method('PUT')
        <input type="hidden" name="order" value="{{ old('order', $field->order) }}"> {{-- Mantener old() para el order --}}

        <div class="mb-4">
            <label for="label" class="block text-gray-700 text-sm font-bold mb-2">Etiqueta del Campo:</label>
            <input type="text" name="label" id="label" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('label') border-red-500 @enderror" value="{{ old('label', $field->label) }}" required>
            @error('label')
                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="type" class="block text-gray-700 text-sm font-bold mb-2">Tipo de Campo:</label>
            <select name="type" id="type" class="shadow border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('type') border-red-500 @enderror" required onchange="toggleFieldSections()">
                <option value="">Selecciona un tipo</option>
                <option value="text" {{ old('type', $field->type) == 'text' ? 'selected' : '' }}>Texto Corto</option>
                <option value="textarea" {{ old('type', $field->type) == 'textarea' ? 'selected' : '' }}>Texto Largo</option>
                <option value="email" {{ old('type', $field->type) == 'email' ? 'selected' : '' }}>Email</option>
                <option value="number" {{ old('type', $field->type) == 'number' ? 'selected' : '' }}>Número</option>
                <option value="select" {{ old('type', $field->type) == 'select' ? 'selected' : '' }}>Lista Desplegable (Select)</option>
                <option value="radio" {{ old('type', $field->type) == 'radio' ? 'selected' : '' }}>Opciones de Radio</option>
                <option value="checkbox" {{ old('type', $field->type) == 'checkbox' ? 'selected' : '' }}>Casillas de Verificación (Checkbox)</option>
                <option value="file" {{ old('type', $field->type) == 'file' ? 'selected' : '' }}>Subir Archivo Único</option> {{-- Nuevo --}}
                <option value="multiple_files" {{ old('type', $field->type) == 'multiple_files' ? 'selected' : '' }}>Subir Múltiples Archivos</option> {{-- Nuevo --}}
            </select>
            @error('type')
                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="placeholder" class="block text-gray-700 text-sm font-bold mb-2">Texto de Marcador de Posición (Opcional):</label>
            <input type="text" name="placeholder" id="placeholder" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('placeholder') border-red-500 @enderror" value="{{ old('placeholder', $field->placeholder) }}">
            @error('placeholder')
                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4 flex items-center">
            <input type="checkbox" name="required" id="required" class="form-checkbox h-5 w-5 text-blue-600" value="1" {{ old('required', $field->required) ? 'checked' : '' }}>
            <label for="required" class="ml-2 text-gray-700 text-sm font-bold">Campo Requerido</label>
        </div>

        <div id="options-section" class="mb-6 border-t pt-4 mt-4 hidden">
            <h3 class="text-xl font-semibold text-gray-700 mb-3">Opciones del Campo</h3>
            <div id="options-container" class="space-y-3">
                @php $optionIndex = 0; @endphp
                {{-- Cargar opciones existentes del campo --}}
                @foreach ($field->options as $option)
                    <div class="flex items-center space-x-2 option-item">
                        <input type="hidden" name="options[{{ $optionIndex }}][id]" value="{{ $option->id }}">
                        <input type="text" name="options[{{ $optionIndex }}][value]" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Valor de la opción" value="{{ old('options.' . $optionIndex . '.value', $option->option_value) }}" required>
                        <button type="button" onclick="removeOption(this, {{ $option->id }})" class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-md shadow-sm">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    @php $optionIndex++; @endphp
                @endforeach
                {{-- Cargar nuevas opciones del old input si hubo error de validación --}}
                @if (old('options'))
                    @foreach (old('options') as $index => $option)
                        @if (!isset($option['id'])) {{-- Solo añadir las nuevas opciones del old input --}}
                            <div class="flex items-center space-x-2 option-item">
                                <input type="text" name="options[{{ $optionIndex }}][value]" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Valor de la opción" value="{{ $option['value'] }}" required>
                                <button type="button" onclick="removeOption(this)" class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-md shadow-sm">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            @php $optionIndex++; @endphp
                        @endif
                    @endforeach
                @endif
            </div>
            <button type="button" onclick="addOption()" class="mt-4 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-md shadow-sm">
                <i class="fas fa-plus mr-2"></i> Añadir Opción
            </button>
            <input type="hidden" name="options_to_delete" id="options-to-delete" value="">
            @error('options')
                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
            @enderror
            @error('options.*.value')
                <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div id="file-options-section" class="mb-6 border-t pt-4 mt-4 hidden">
            <h3 class="text-xl font-semibold text-gray-700 mb-3">Opciones de Archivo</h3>
            @php
                $fieldProperties = json_decode($field->properties ?? '{}'); // Decodificar las propiedades JSON
            @endphp
            <div class="mb-4">
                <label for="allowed_file_types" class="block text-gray-700 text-sm font-bold mb-2">Tipos de Archivo Permitidos (ej. pdf, docx, jpg, png):</label>
                <input type="text" name="allowed_file_types" id="allowed_file_types" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('allowed_file_types') border-red-500 @enderror" value="{{ old('allowed_file_types', $fieldProperties->allowed_file_types ?? '') }}" placeholder="Separar por comas, sin puntos">
                @error('allowed_file_types')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="max_file_size" class="block text-gray-700 text-sm font-bold mb-2">Tamaño Máximo del Archivo (KB):</label>
                <input type="number" name="max_file_size" id="max_file_size" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('max_file_size') border-red-500 @enderror" value="{{ old('max_file_size', $fieldProperties->max_file_size ?? '') }}" min="0">
                @error('max_file_size')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex items-center justify-between mt-6">
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-md shadow-md focus:outline-none focus:shadow-outline">
                <i class="fas fa-save mr-2"></i> Actualizar Campo
            </button>
            <a href="{{ route('forms.edit', $field->form_id) }}" class="inline-block align-baseline font-bold text-sm text-gray-600 hover:text-gray-800">
                Cancelar
            </a>
        </div>
    </form>
</div>

<script>
    let optionsToDelete = [];
    let currentOptionIndex = {{ $optionIndex }}; // Para nuevas opciones

    function addOption() {
        const optionsContainer = document.getElementById('options-container');
        const newOptionDiv = document.createElement('div');
        newOptionDiv.classList.add('flex', 'items-center', 'space-x-2', 'option-item');
        newOptionDiv.innerHTML = `
            <input type="text" name="options[${currentOptionIndex}][value]" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Valor de la opción" required>
            <button type="button" onclick="removeOption(this)" class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-md shadow-sm">
                <i class="fas fa-times"></i>
            </button>
        `;
        optionsContainer.appendChild(newOptionDiv);
        currentOptionIndex++;
    }

    function removeOption(button, optionId = null) {
        const optionsContainer = document.getElementById('options-container');
        const optionItem = button.closest('.option-item');

        // Solo permitir eliminar si hay más de 1 opción, o si es una opción existente con ID
        // y no es la única opción visible para los tipos que requieren opciones.
        const typeSelect = document.getElementById('type');
        const selectedType = typeSelect.value;
        const requiresOptions = ['select', 'radio', 'checkbox'].includes(selectedType);

        if (optionId) { // Es una opción existente
            optionsToDelete.push(optionId);
            document.getElementById('options-to-delete').value = JSON.stringify(optionsToDelete);
            optionItem.remove();
        } else if (optionsContainer.children.length > 1 || !requiresOptions) { // Es una nueva opción o el tipo no requiere opciones
            optionItem.remove();
        } else {
            // Si el tipo requiere opciones y es la última, no permitir eliminar.
            alert('Debe haber al menos una opción para este tipo de campo.'); // Usar un modal personalizado en un entorno real
        }
    }

    function toggleFieldSections() {
        const typeSelect = document.getElementById('type');
        const optionsSection = document.getElementById('options-section');
        const fileOptionsSection = document.getElementById('file-options-section');
        const optionsContainer = document.getElementById('options-container');
        const selectedType = typeSelect.value;

        // Ocultar todas las secciones primero
        optionsSection.classList.add('hidden');
        fileOptionsSection.classList.add('hidden');

        // Mostrar sección según el tipo seleccionado
        if (['select', 'radio', 'checkbox'].includes(selectedType)) {
            optionsSection.classList.remove('hidden');
            // Asegurarse de que haya al menos una opción si no hay ninguna
            // o si el campo tiene opciones existentes y se ha vuelto a este tipo
            if (optionsContainer.children.length === 0 && !optionsToDelete.length) {
                // Solo añadir una opción si realmente no hay ninguna opción y no estamos esperando recargar opciones eliminadas
                addOption();
            }
        } else if (['file', 'multiple_files'].includes(selectedType)) {
            fileOptionsSection.classList.remove('hidden');
            // Si el campo cambió de tipo a archivo, marcar las opciones existentes para eliminación
            optionsContainer.querySelectorAll('.option-item').forEach(item => {
                const optionIdInput = item.querySelector('input[name$="[id]"]');
                if (optionIdInput && optionIdInput.value && !optionsToDelete.includes(parseInt(optionIdInput.value))) {
                    optionsToDelete.push(parseInt(optionIdInput.value));
                }
            });
            document.getElementById('options-to-delete').value = JSON.stringify(optionsToDelete);
            // Limpiar opciones visualmente si el tipo de campo cambia a archivo
            optionsContainer.innerHTML = '';
        } else {
            // Para otros tipos de campo que no requieren opciones ni propiedades de archivo
            // Marcar las opciones existentes para eliminación
            optionsContainer.querySelectorAll('.option-item').forEach(item => {
                const optionIdInput = item.querySelector('input[name$="[id]"]');
                if (optionIdInput && optionIdInput.value && !optionsToDelete.includes(parseInt(optionIdInput.value))) {
                    optionsToDelete.push(parseInt(optionIdInput.value));
                }
            });
            document.getElementById('options-to-delete').value = JSON.stringify(optionsToDelete);
            // Limpiar opciones visualmente
            optionsContainer.innerHTML = '';
        }
    }

    // Llamar al toggle al cargar la página para manejar el estado inicial (ej. si hay errores de validación)
    document.addEventListener('DOMContentLoaded', toggleFieldSections);

    // Si hay opciones eliminadas previamente por un error de validación, cargarlas en optionsToDelete
    const oldOptionsToDelete = document.getElementById('options-to-delete').value;
    if (oldOptionsToDelete) {
        optionsToDelete = JSON.parse(oldOptionsToDelete);
    }
</script>
@endsection