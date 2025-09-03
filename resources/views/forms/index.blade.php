@extends('layouts.app')

@section('title', 'Mis Formularios')

@section('content')
<div class="max-w-7xl mx-auto p-6 sm:p-10 bg-gray-100 dark:bg-gray-900 min-h-screen transition-colors duration-300">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
            <div class="flex items-center mb-4 sm:mb-0">
                <div class="p-3 bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 rounded-full mr-4">
                    <i class="fas fa-clipboard-list text-xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Mis Formularios</h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">Gestiona y administra todos tus formularios</p>
                </div>
            </div>
            <a href="{{ route('forms.create') }}" 
               class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800 text-white font-semibold py-3 px-6 rounded-lg shadow-md flex items-center transition duration-300 ease-in-out transform hover:scale-105">
                <i class="fas fa-plus mr-2"></i> 
                Crear Nuevo Formulario
            </a>
        </div>
    </div>

    @if ($forms->isEmpty())
        <!-- Empty State -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 transition-colors duration-300">
            <div class="text-center py-16 px-6">
                <div class="p-6 bg-gray-100 dark:bg-gray-700 text-gray-400 dark:text-gray-500 rounded-full w-20 h-20 mx-auto mb-6 flex items-center justify-center">
                    <i class="fas fa-clipboard-list text-3xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">No hay formularios aún</h3>
                <p class="text-gray-600 dark:text-gray-400 text-lg mb-6">Aún no tienes formularios creados.</p>
                <p class="text-gray-500 dark:text-gray-500 mb-8">¡Empieza creando uno ahora mismo!</p>
                <a href="{{ route('forms.create') }}" 
                   class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800 text-white font-semibold py-3 px-6 rounded-lg shadow-md inline-flex items-center transition duration-300 ease-in-out">
                    <i class="fas fa-plus mr-2"></i> 
                    Crear Mi Primer Formulario
                </a>
            </div>
        </div>
    @else
        <!-- Forms Grid/Table -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden transition-colors duration-300">
            <!-- Table Header -->
            <div class="bg-gray-50 dark:bg-gray-700 px-6 py-4 border-b border-gray-200 dark:border-gray-600">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center">
                        <i class="fas fa-table mr-2 text-gray-500 dark:text-gray-400"></i>
                        Lista de Formularios
                    </h2>
                    <div class="flex items-center space-x-2">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                            {{ $forms->count() }} formulario{{ $forms->count() !== 1 ? 's' : '' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Responsive Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <i class="fas fa-heading mr-2"></i>
                                    Título
                                </div>
                            </th>
                            <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <i class="fas fa-align-left mr-2"></i>
                                    Descripción
                                </div>
                            </th>
                            <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <i class="fas fa-list-ul mr-2"></i>
                                    Campos
                                </div>
                            </th>
                            <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <i class="fas fa-chart-bar mr-2"></i>
                                    Respuestas
                                </div>
                            </th>
                            <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <i class="fas fa-calendar-alt mr-2"></i>
                                    Creado
                                </div>
                            </th>
                            <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <i class="fas fa-cogs mr-2"></i>
                                    Acciones
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach ($forms as $form)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-200">
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white">
                                        {{ $form->title }}
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="text-sm text-gray-700 dark:text-gray-300 max-w-xs">
                                        {{ Str::limit($form->description, 60) }}
                                    </div>
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200">
                                        {{ $form->getFieldsCount() }} campo{{ $form->getFieldsCount() !== 1 ? 's' : '' }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <a href="{{ route('forms.responses.index', $form->id) }}" 
                                       class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-200 transition-colors duration-300 font-medium">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                            {{ $form->getResponsesCount() }} respuesta{{ $form->getResponsesCount() !== 1 ? 's' : '' }}
                                        </span>
                                    </a>
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="text-sm text-gray-700 dark:text-gray-300">
                                        {{ $form->created_at->format('d/m/Y') }}
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $form->created_at->diffForHumans() }}
                                    </div>
                                </td>
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="flex space-x-3">
                                        <a href="{{ route('forms.edit', $form->id) }}" 
                                           class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-200 transition-colors duration-300 p-2 rounded-lg hover:bg-indigo-50 dark:hover:bg-indigo-900" 
                                           title="Editar Formulario">
                                            <i class="fas fa-edit text-sm"></i>
                                        </a>
                                        <a href="{{ route('forms.show', $form->id) }}" 
                                           target="_blank" 
                                           class="text-green-600 dark:text-green-400 hover:text-green-800 dark:hover:text-green-200 transition-colors duration-300 p-2 rounded-lg hover:bg-green-50 dark:hover:bg-green-900" 
                                           title="Previsualizar">
                                            <i class="fas fa-eye text-sm"></i>
                                        </a>
                                        <a href="{{ route('public_forms.show', $form->id) }}" 
                                           target="_blank" 
                                           class="text-purple-600 dark:text-purple-400 hover:text-purple-800 dark:hover:text-purple-200 transition-colors duration-300 p-2 rounded-lg hover:bg-purple-50 dark:hover:bg-purple-900" 
                                           title="Ver Formulario Público">
                                            <i class="fas fa-share-alt text-sm"></i>
                                        </a>
                                        <form action="{{ route('forms.destroy', $form->id) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('¿Estás seguro de que quieres eliminar este formulario? Esto eliminará también todos sus campos y respuestas.');" 
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-200 transition-colors duration-300 p-2 rounded-lg hover:bg-red-50 dark:hover:bg-red-900" 
                                                    title="Eliminar Formulario">
                                                <i class="fas fa-trash-alt text-sm"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Table Footer -->
            <div class="bg-gray-50 dark:bg-gray-700 px-6 py-4 border-t border-gray-200 dark:border-gray-600">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-700 dark:text-gray-300">
                        Mostrando {{ $forms->count() }} de {{ $forms->count() }} formularios
                    </div>
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('forms.create') }}" 
                           class="bg-gray-200 hover:bg-gray-300 dark:bg-gray-600 dark:hover:bg-gray-500 text-gray-800 dark:text-gray-200 font-medium py-2 px-4 rounded-lg transition duration-300 ease-in-out text-sm">
                            <i class="fas fa-plus mr-1"></i>
                            Nuevo
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Quick Stats Section -->
    @if (!$forms->isEmpty())
        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Forms -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-6 transition-colors duration-300 transform hover:scale-105">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 rounded-full">
                        <i class="fas fa-clipboard-list text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Formularios</p>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $forms->count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Total Fields -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-6 transition-colors duration-300 transform hover:scale-105">
                <div class="flex items-center">
                    <div class="p-3 bg-purple-100 dark:bg-purple-900 text-purple-600 dark:text-purple-400 rounded-full">
                        <i class="fas fa-list-ul text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Campos</p>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $forms->sum(function($form) { return $form->getFieldsCount(); }) }}</p>
                    </div>
                </div>
            </div>

            <!-- Total Responses -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-6 transition-colors duration-300 transform hover:scale-105">
                <div class="flex items-center">
                    <div class="p-3 bg-green-100 dark:bg-green-900 text-green-600 dark:text-green-400 rounded-full">
                        <i class="fas fa-chart-bar text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Respuestas</p>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $forms->sum(function($form) { return $form->getResponsesCount(); }) }}</p>
                    </div>
                </div>
            </div>

            <!-- Most Recent -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-6 transition-colors duration-300 transform hover:scale-105">
                <div class="flex items-center">
                    <div class="p-3 bg-indigo-100 dark:bg-indigo-900 text-indigo-600 dark:text-indigo-400 rounded-full">
                        <i class="fas fa-clock text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Más Reciente</p>
                        <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $forms->first()->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection