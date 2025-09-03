@extends('layouts.app')

@section('title', 'Editar Formulario: ' . $form->title)

@section('content')
<div class="max-w-7xl mx-auto p-6 sm:p-10 bg-gray-100 dark:bg-gray-900 min-h-screen transition-colors duration-300">
    <!-- Header Principal -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-8 mb-8 transition-colors duration-300">
        <div class="flex items-center justify-center mb-6">
            <div class="p-3 bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 rounded-full mr-4">
                <i class="fas fa-edit text-2xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                Editar Formulario: <span class="text-blue-600 dark:text-blue-400">{{ $form->title }}</span>
            </h1>
        </div>
    </div>

    <!-- Grid de Contenido -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Columna Principal - Información del Formulario -->
        <div class="lg:col-span-2">
            <!-- Sección para editar el título y descripción del formulario -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-8 mb-8 transition-colors duration-300 transform hover:scale-105 transition duration-300">
                <div class="flex items-center mb-6">
                    <div class="p-3 bg-green-100 dark:bg-green-900 text-green-600 dark:text-green-400 rounded-full mr-4">
                        <i class="fas fa-info-circle text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Información del Formulario</h2>
                </div>
                
                <form action="{{ route('forms.update', $form->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <div class="space-y-2">
                        <label for="title" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                            <i class="fas fa-heading mr-2 text-blue-600 dark:text-blue-400"></i>Título:
                        </label>
                        <input type="text" 
                               name="title" 
                               id="title" 
                               class="w-full px-4 py-3 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300 @error('title') border-red-500 ring-2 ring-red-500 @enderror" 
                               value="{{ old('title', $form->title) }}" 
                               required
                               placeholder="Ingresa el título del formulario">
                        @error('title')
                            <div class="flex items-center mt-2 text-red-600 dark:text-red-400">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                <p class="text-sm">{{ $message }}</p>
                            </div>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="description" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                            <i class="fas fa-align-left mr-2 text-purple-600 dark:text-purple-400"></i>Descripción:
                        </label>
                        <textarea name="description" 
                                  id="description" 
                                  rows="4" 
                                  class="w-full px-4 py-3 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-300 resize-none @error('description') border-red-500 ring-2 ring-red-500 @enderror"
                                  placeholder="Describe el propósito del formulario...">{{ old('description', $form->description) }}</textarea>
                        @error('description')
                            <div class="flex items-center mt-2 text-red-600 dark:text-red-400">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                <p class="text-sm">{{ $message }}</p>
                            </div>
                        @enderror
                    </div>

                    <div class="flex justify-end pt-4">
                        <button type="submit" 
                                class="bg-green-600 hover:bg-green-700 dark:bg-green-700 dark:hover:bg-green-800 text-white font-semibold py-3 px-6 rounded-lg shadow-md transition duration-300 ease-in-out transform hover:scale-105 flex items-center">
                            <i class="fas fa-save mr-2"></i> 
                            Actualizar Formulario
                        </button>
                    </div>
                </form>
            </div>

            <!-- Sección para gestionar los campos del formulario -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-8 transition-colors duration-300">
                <div class="flex justify-between items-center mb-6">
                    <div class="flex items-center">
                        <div class="p-3 bg-indigo-100 dark:bg-indigo-900 text-indigo-600 dark:text-indigo-400 rounded-full mr-4">
                            <i class="fas fa-list-ul text-xl"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Campos del Formulario</h2>
                    </div>
                    <a href="{{ route('forms.fields.create', $form->id) }}" 
                       class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800 text-white font-semibold py-2 px-4 rounded-lg shadow-md transition duration-300 ease-in-out transform hover:scale-105 flex items-center">
                        <i class="fas fa-plus mr-2"></i> 
                        Añadir Campo
                    </a>
                </div>

                @if ($form->fields->isEmpty())
                    <div class="text-center py-12 text-gray-600 dark:text-gray-400">
                        <div class="p-4 bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 rounded-full w-20 h-20 mx-auto mb-4 flex items-center justify-center">
                            <i class="fas fa-clipboard-list text-3xl"></i>
                        </div>
                        <p class="text-lg font-medium mb-2">Sin campos configurados</p>
                        <p class="text-sm">Este formulario aún no tiene campos. ¡Añade uno para empezar!</p>
                    </div>
                @else
                    <div class="space-y-4" id="form-fields-list">
                        @foreach ($form->fields as $field)
                            <div class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-600 border border-gray-200 dark:border-gray-600 rounded-xl p-6 transition duration-200 hover:shadow-md transform hover:scale-105">
                                <div class="flex justify-between items-start">
                                    <div class="flex-grow">
                                        <div class="flex items-center mb-2">
                                            <div class="p-2 bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 rounded-lg mr-3">
                                                <i class="fas fa-{{ $field->type === 'text' ? 'font' : ($field->type === 'email' ? 'envelope' : ($field->type === 'select' ? 'list' : 'check-square')) }}"></i>
                                            </div>
                                            <div>
                                                <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $field->label }}</h3>
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 dark:bg-gray-600 dark:text-gray-200">
                                                    {{ $field->type }}
                                                </span>
                                            </div>
                                        </div>
                                        
                                        @if ($field->required)
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200 mb-2">
                                                <i class="fas fa-asterisk mr-1"></i>Requerido
                                            </span>
                                        @endif
                                        
                                        @if ($field->hasOptions())
                                            <div class="mt-3">
                                                <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Opciones disponibles:</p>
                                                <div class="flex flex-wrap gap-2">
                                                    @foreach ($field->options as $option)
                                                        <span class="px-3 py-1 text-xs bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200 rounded-full">
                                                            {{ $option->option_value }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <div class="flex space-x-3 ml-4">
                                        <a href="{{ route('fields.edit', $field->id) }}" 
                                           class="p-2 text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-200 hover:bg-indigo-100 dark:hover:bg-indigo-900 rounded-lg transition duration-200" 
                                           title="Editar Campo">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('fields.destroy', $field->id) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('¿Estás seguro de que quieres eliminar este campo? Esto eliminará también todas las respuestas asociadas a este campo.');" 
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="p-2 text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-200 hover:bg-red-100 dark:hover:bg-red-900 rounded-lg transition duration-200" 
                                                    title="Eliminar Campo">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Columna Lateral - Navegación y Acciones -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Estadísticas Rápidas -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-6 transition-colors duration-300">
                <div class="flex items-center mb-4">
                    <div class="p-3 bg-purple-100 dark:bg-purple-900 text-purple-600 dark:text-purple-400 rounded-full mr-3">
                        <i class="fas fa-chart-bar text-lg"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Estadísticas</h3>
                </div>
                
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-700 dark:text-gray-300">Total Campos:</span>
                        <span class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $form->fields->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-700 dark:text-gray-300">Respuestas:</span>
                        <span class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $form->getResponsesCount() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-700 dark:text-gray-300">Campos Requeridos:</span>
                        <span class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $form->fields->where('required', true)->count() }}</span>
                    </div>
                </div>
            </div>

            <!-- Enlaces de Navegación -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-6 transition-colors duration-300">
                <div class="flex items-center mb-4">
                    <div class="p-3 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 rounded-full mr-3">
                        <i class="fas fa-link text-lg"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Acciones Rápidas</h3>
                </div>
                
                <div class="space-y-3">
                    <a href="{{ route('forms.index') }}" 
                       class="w-full bg-gray-200 hover:bg-gray-300 dark:bg-gray-600 dark:hover:bg-gray-500 text-gray-800 dark:text-gray-200 font-semibold py-3 px-4 rounded-lg shadow-md transition duration-300 ease-in-out flex items-center justify-center">
                        <i class="fas fa-arrow-left mr-2"></i> 
                        Volver a Mis Formularios
                    </a>
                    
                    <a href="{{ route('public_forms.show', $form->id) }}" 
                       target="_blank" 
                       class="w-full bg-purple-600 hover:bg-purple-700 dark:bg-purple-700 dark:hover:bg-purple-800 text-white font-semibold py-3 px-4 rounded-lg shadow-md transition duration-300 ease-in-out flex items-center justify-center">
                        <i class="fas fa-share-alt mr-2"></i> 
                        Ver Formulario Público
                    </a>
                    
                    <a href="{{ route('forms.responses.index', $form->id) }}" 
                       class="w-full bg-green-600 hover:bg-green-700 dark:bg-green-700 dark:hover:bg-green-800 text-white font-semibold py-3 px-4 rounded-lg shadow-md transition duration-300 ease-in-out flex items-center justify-center">
                        <i class="fas fa-list-alt mr-2"></i> 
                        Ver Respuestas ({{ $form->getResponsesCount() }})
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection