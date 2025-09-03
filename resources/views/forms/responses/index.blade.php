@extends('layouts.app')

@section('title', 'Respuestas de: ' . $form->title)

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        
        <!-- Header Section con estilo Google Forms -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg mb-8 overflow-hidden transition-colors duration-300">
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 dark:from-blue-700 dark:to-purple-700 px-8 py-6">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center">
                    <div class="mb-4 sm:mb-0">
                        <div class="flex items-center mb-2">
                            <div class="bg-white dark:bg-gray-700 p-3 rounded-full mr-4">
                                <i class="fas fa-poll-h text-blue-600 dark:text-blue-400 text-xl"></i>
                            </div>
                            <h1 class="text-2xl sm:text-3xl font-bold text-white">
                                Respuestas del formulario
                            </h1>
                        </div>
                        <p class="text-blue-100 dark:text-blue-200 text-lg font-medium">{{ $form->title }}</p>
                    </div>
                    <a href="{{ route('forms.edit', $form->id) }}" 
                       class="bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-gray-800 dark:text-white font-semibold py-3 px-6 rounded-xl shadow-md transition duration-300 flex items-center">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Volver a Edición
                    </a>
                </div>
            </div>

            <!-- Stats Section -->
            @if (!$responses->isEmpty())
                <div class="px-8 py-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                        <div class="text-center">
                            <div class="bg-green-100 dark:bg-green-900 p-3 rounded-full w-fit mx-auto mb-2">
                                <i class="fas fa-chart-line text-green-600 dark:text-green-400 text-xl"></i>
                            </div>
                            <div class="text-3xl font-bold text-gray-900 dark:text-white">{{ $responses->count() }}</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">Total de respuestas</div>
                        </div>
                        <div class="text-center">
                            <div class="bg-blue-100 dark:bg-blue-900 p-3 rounded-full w-fit mx-auto mb-2">
                                <i class="fas fa-calendar text-blue-600 dark:text-blue-400 text-xl"></i>
                            </div>
                            <div class="text-3xl font-bold text-gray-900 dark:text-white">{{ $responses->first()->submitted_at->format('d/m') }}</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">Última respuesta</div>
                        </div>
                        <div class="text-center">
                            <div class="bg-purple-100 dark:bg-purple-900 p-3 rounded-full w-fit mx-auto mb-2">
                                <i class="fas fa-share-alt text-purple-600 dark:text-purple-400 text-xl"></i>
                            </div>
                            <a href="{{ route('public_forms.show', $form->id) }}" target="_blank" 
                               class="text-purple-600 dark:text-purple-400 hover:text-purple-800 dark:hover:text-purple-200 font-semibold transition duration-200">
                                Ver formulario público
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        @if ($responses->isEmpty())
            <!-- Empty State con estilo Google Forms -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-12 text-center transition-colors duration-300">
                <div class="max-w-md mx-auto">
                    <div class="bg-gray-100 dark:bg-gray-700 p-6 rounded-full w-24 h-24 mx-auto mb-6 flex items-center justify-center">
                        <i class="fas fa-inbox text-4xl text-gray-400 dark:text-gray-500"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">
                        Aún no hay respuestas
                    </h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-8 leading-relaxed">
                        Una vez que las personas comiencen a enviar respuestas, aparecerán aquí. 
                        Comparte tu formulario para empezar a recopilar datos.
                    </p>
                    <div class="space-y-4">
                        <a href="{{ route('public_forms.show', $form->id) }}" 
                           target="_blank" 
                           class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800 text-white font-semibold py-3 px-8 rounded-xl shadow-md transition duration-300 inline-flex items-center">
                            <i class="fas fa-external-link-alt mr-2"></i>
                            Ver formulario público
                        </a>
                        <div class="mt-4">
                            <button onclick="copyToClipboard('{{ route('public_forms.show', $form->id) }}')" 
                                    class="bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-medium py-2 px-6 rounded-lg transition duration-200 inline-flex items-center">
                                <i class="fas fa-copy mr-2"></i>
                                Copiar enlace
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Responses Table con estilo Google Forms -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden transition-colors duration-300">
                <!-- Table Header -->
                <div class="px-8 py-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center">
                        <div class="mb-4 sm:mb-0">
                            <h2 class="text-xl font-bold text-gray-900 dark:text-white flex items-center">
                                <i class="fas fa-table mr-3 text-gray-500 dark:text-gray-400"></i>
                                Todas las respuestas
                            </h2>
                            <p class="text-gray-500 dark:text-gray-400 mt-1">{{ $responses->count() }} respuesta(s) registrada(s)</p>
                        </div>
                        <div class="flex space-x-3">
                            <button class="bg-green-600 hover:bg-green-700 dark:bg-green-700 dark:hover:bg-green-800 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition duration-300 flex items-center">
                                <i class="fas fa-download mr-2"></i>
                                Exportar CSV
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Responsive Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="py-4 px-6 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    <div class="flex items-center">
                                        <i class="fas fa-hashtag mr-2"></i>
                                        ID
                                    </div>
                                </th>
                                <th class="py-4 px-6 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    <div class="flex items-center">
                                        <i class="fas fa-clock mr-2"></i>
                                        Fecha de envío
                                    </div>
                                </th>
                                @foreach ($formFields as $field)
                                    <th class="py-4 px-6 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        <div class="flex items-center">
                                            @switch($field->type)
                                                @case('text')
                                                    <i class="fas fa-font mr-2"></i>
                                                    @break
                                                @case('email')
                                                    <i class="fas fa-envelope mr-2"></i>
                                                    @break
                                                @case('number')
                                                    <i class="fas fa-sort-numeric-up mr-2"></i>
                                                    @break
                                                @case('textarea')
                                                    <i class="fas fa-align-left mr-2"></i>
                                                    @break
                                                @case('select')
                                                    <i class="fas fa-list mr-2"></i>
                                                    @break
                                                @case('radio')
                                                    <i class="fas fa-dot-circle mr-2"></i>
                                                    @break
                                                @case('checkbox')
                                                    <i class="fas fa-check-square mr-2"></i>
                                                    @break
                                                @default
                                                    <i class="fas fa-question-circle mr-2"></i>
                                            @endswitch
                                            {{ $field->label }}
                                        </div>
                                    </th>
                                @endforeach
                                <th class="py-4 px-6 text-left text-xs font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    <div class="flex items-center">
                                        <i class="fas fa-cog mr-2"></i>
                                        Acciones
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach ($responses as $response)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-200">
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 font-bold py-1 px-3 rounded-lg text-sm">
                                                #{{ $response->id }}
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        <div class="flex flex-col">
                                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                {{ $response->submitted_at->format('d/m/Y') }}
                                            </div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ $response->submitted_at->format('H:i') }}
                                            </div>
                                        </div>
                                    </td>
                                    @foreach ($formFields as $field)
                                        @php
                                            $answer = $response->answers->firstWhere('form_field_id', $field->id);
                                            $displayValue = $answer ? $answer->getParsedValue() : '';

                                            // Si es un array (checkboxes), unir con coma
                                            if (is_array($displayValue)) {
                                                $displayValue = implode(', ', $displayValue);
                                            }
                                        @endphp
                                        <td class="py-4 px-6">
                                            <div class="text-sm text-gray-900 dark:text-white max-w-xs">
                                                @if(empty($displayValue))
                                                    <span class="text-gray-400 dark:text-gray-500 italic">Sin respuesta</span>
                                                @else
                                                    <div class="truncate" title="{{ $displayValue }}">
                                                        {{ Str::limit($displayValue, 50) }}
                                                    </div>
                                                    @if(strlen($displayValue) > 50)
                                                        <button onclick="showFullText('{{ addslashes($displayValue) }}')" 
                                                                class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-200 text-xs mt-1 transition duration-200">
                                                            Ver más...
                                                        </button>
                                                    @endif
                                                @endif
                                            </div>
                                        </td>
                                    @endforeach
                                    <td class="py-4 px-6 whitespace-nowrap">
                                        <div class="flex items-center space-x-3">
                                            <a href="{{ route('forms.responses.show', $response->id) }}" 
                                               class="bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 hover:bg-blue-200 dark:hover:bg-blue-800 p-2 rounded-lg transition duration-200" 
                                               title="Ver Detalle">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <form action="{{ route('forms.responses.destroy', $response->id) }}" 
                                                  method="POST" 
                                                  onsubmit="return confirm('¿Estás seguro de que quieres eliminar esta respuesta?');" 
                                                  class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="bg-red-100 dark:bg-red-900 text-red-600 dark:text-red-400 hover:bg-red-200 dark:hover:bg-red-800 p-2 rounded-lg transition duration-200" 
                                                        title="Eliminar Respuesta">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Modal para mostrar texto completo -->
<div id="textModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-2xl w-full max-h-96 overflow-hidden">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Respuesta completa</h3>
                <button onclick="hideTextModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition duration-200">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        <div class="p-6 overflow-y-auto max-h-72">
            <p id="modalText" class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap"></p>
        </div>
    </div>
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // Aquí podrías mostrar una notificación de éxito
        alert('Enlace copiado al portapapeles');
    });
}

function showFullText(text) {
    document.getElementById('modalText').textContent = text;
    document.getElementById('textModal').classList.remove('hidden');
    document.getElementById('textModal').classList.add('flex');
}

function hideTextModal() {
    document.getElementById('textModal').classList.add('hidden');
    document.getElementById('textModal').classList.remove('flex');
}

// Cerrar modal al hacer clic fuera
document.getElementById('textModal').addEventListener('click', function(e) {
    if (e.target === this) {
        hideTextModal();
    }
});
</script>

@endsection