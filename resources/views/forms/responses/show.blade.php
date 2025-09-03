@extends('layouts.app')

@section('title', 'Detalle de Respuesta # ' . $formResponse->id)

@section('content')
<div class="bg-white p-6 rounded-lg shadow-md max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-4 text-center">Detalle de Respuesta #{{ $formResponse->id }}</h1>
    <p class="text-gray-600 text-center mb-8">Formulario: <span class="font-semibold">{{ $formResponse->form->title }}</span> | Enviado el: {{ $formResponse->submitted_at->format('d/m/Y H:i') }}</p>

    <div class="space-y-4">
        @foreach ($formResponse->answers as $answer)
            <div class="bg-gray-50 border border-gray-200 rounded-md p-4">
                <p class="text-lg font-semibold text-gray-800 mb-1">{{ $answer->formField->label }}:</p>
                <p class="text-gray-700">
                    @php
                        $value = $answer->getParsedValue();
                        if (is_array($value)) {
                            echo implode(', ', $value);
                        } else {
                            echo $value;
                        }
                    @endphp
                </p>
            </div>
        @endforeach
    </div>

    <div class="flex justify-between items-center mt-8">
        <a href="{{ route('forms.responses.index', $formResponse->form_id) }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-md shadow-md">
            <i class="fas fa-arrow-left mr-2"></i> Volver a Respuestas
        </a>
        <form action="{{ route('forms.responses.destroy', $formResponse->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que quieres eliminar esta respuesta?');" class="inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-md shadow-md">
                <i class="fas fa-trash-alt mr-2"></i> Eliminar Respuesta
            </button>
        </form>
    </div>
</div>
@endsection
