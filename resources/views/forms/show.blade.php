@extends('layouts.app')

@section('title', 'Previsualizar Formulario: ' . $form->title)

@section('content')
<div class="bg-white p-6 rounded-lg shadow-md max-w-3xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-4 text-center">{{ $form->title }}</h1>
    @if ($form->description)
        <p class="text-gray-600 text-center mb-8">{{ $form->description }}</p>
    @endif

    <div class="space-y-6">
        @if ($form->fields->isEmpty())
            <div class="text-center py-8 text-gray-600">
                <p>Este formulario aún no tiene campos.</p>
                <p>Puedes añadir campos desde la <a href="{{ route('forms.edit', $form->id) }}" class="text-blue-600 hover:underline">página de edición</a>.</p>
            </div>
        @else
            @foreach ($form->fields as $field)
                <div class="mb-4 p-4 border border-gray-200 rounded-md bg-gray-50">
                    <label for="field_{{ $field->id }}" class="block text-gray-700 text-sm font-bold mb-2">
                        {{ $field->label }} @if($field->required)<span class="text-red-500">*</span>@endif
                    </label>

                    @if ($field->type === 'text' || $field->type === 'email' || $field->type === 'number')
                        <input type="{{ $field->type }}" id="field_{{ $field->id }}" name="field_{{ $field->id }}"
                               class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                               placeholder="{{ $field->placeholder }}" {{ $field->required ? 'required' : '' }} disabled>
                    @elseif ($field->type === 'textarea')
                        <textarea id="field_{{ $field->id }}" name="field_{{ $field->id }}" rows="4"
                                  class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                  placeholder="{{ $field->placeholder }}" {{ $field->required ? 'required' : '' }} disabled></textarea>
                    @elseif ($field->type === 'select')
                        <select id="field_{{ $field->id }}" name="field_{{ $field->id }}"
                                class="shadow border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                {{ $field->required ? 'required' : '' }} disabled>
                            <option value="">Selecciona una opción</option>
                            @foreach ($field->options as $option)
                                <option value="{{ $option->option_value }}">{{ $option->option_value }}</option>
                            @endforeach
                        </select>
                    @elseif ($field->type === 'radio')
                        <div class="mt-2">
                            @foreach ($field->options as $option)
                                <label class="inline-flex items-center mr-4">
                                    <input type="radio" name="field_{{ $field->id }}" value="{{ $option->option_value }}" class="form-radio text-blue-600" {{ $field->required ? 'required' : '' }} disabled>
                                    <span class="ml-2 text-gray-700">{{ $option->option_value }}</span>
                                </label>
                            @endforeach
                        </div>
                    @elseif ($field->type === 'checkbox')
                        <div class="mt-2">
                            @foreach ($field->options as $option)
                                <label class="inline-flex items-center mr-4">
                                    <input type="checkbox" name="field_{{ $field->id }}[]" value="{{ $option->option_value }}" class="form-checkbox text-blue-600" disabled>
                                    <span class="ml-2 text-gray-700">{{ $option->option_value }}</span>
                                </label>
                            @endforeach
                            @if($field->required)
                                <p class="text-xs text-gray-500 mt-1">Selecciona al menos una opción.</p>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        @endif
    </div>

    <div class="flex justify-between items-center mt-8">
        <a href="{{ route('forms.edit', $form->id) }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-md shadow-md">
            <i class="fas fa-edit mr-2"></i> Volver a Edición
        </a>
        <a href="{{ route('public_forms.show', $form->id) }}" target="_blank" class="bg-purple-500 hover:bg-purple-600 text-white font-bold py-2 px-4 rounded-md shadow-md">
            <i class="fas fa-share-alt mr-2"></i> Ver Formulario Público
        </a>
    </div>
</div>
@endsection
