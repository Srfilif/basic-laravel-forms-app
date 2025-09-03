@extends('layouts.app')

@section('title', 'Añadir Campo a ' . $form->title)

@section('content')
<div class="max-w-7xl mx-auto p-6 sm:p-10 bg-gray-100 dark:bg-gray-900 min-h-screen transition-colors duration-300">
    <!-- Header Principal -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-8 mb-8 transition-colors duration-300">
        <div class="flex items-center justify-center">
            <div class="p-3 bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 rounded-full mr-4">
                <i class="fas fa-plus-circle text-2xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white text-center">
                Añadir Campo a: <span class="text-blue-600 dark:text-blue-400">{{ $form->title }}</span>
            </h1>
        </div>
    </div>

    <!-- Grid de Contenido -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Formulario Principal -->
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-8 transition-colors duration-300">
                <!-- Alertas de Error -->
                @if ($errors->any())
                    <div class="bg-red-50 dark:bg-red-900 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-200 rounded-xl p-6 mb-8">
                        <div class="flex items-center mb-3">
                            <div class="p-2 bg-red-100 dark:bg-red-800 text-red-600 dark:text-red-400 rounded-lg mr-3">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <strong class="font-semibold">¡Ups! Algo salió mal:</strong>
                        </div>
                        <ul class="list-disc list-inside text-sm space-y-1 ml-8">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('forms.fields.store', $form->id) }}" method="POST" class="space-y-8">
                    @csrf
                    
                    <!-- Sección Información Básica -->
                    <div class="space-y-6">
                        <div class="flex items-center mb-6">
                            <div class="p-3 bg-green-100 dark:bg-green-900 text-green-600 dark:text-green-400 rounded-full mr-4">
                                <i class="fas fa-info-circle text-xl"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Información Básica</h2>
                        </div>

                        <!-- Etiqueta del Campo -->
                        <div class="space-y-2">
                            <label for="label" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                                <i class="fas fa-tag mr-2 text-blue-600 dark:text-blue-400"></i>Etiqueta del Campo:
                            </label>
                            <input type="text" 
                                   name="label" 
                                   id="label" 
                                   class="w-full px-4 py-3 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300 @error('label') border-red-500 ring-2 ring-red-500 @enderror" 
                                   value="{{ old('label') }}" 
                                   required
                                   placeholder="Ej: Nombre completo, Email, Teléfono...">
                            @error('label')
                                <div class="flex items-center mt-2 text-red-600 dark:text-red-400">
                                    <i class="fas fa-exclamation-triangle mr-2"></i>
                                    <p class="text-sm">{{ $message }}</p>
                                </div>
                            @enderror
                        </div>

                        <!-- Tipo de Campo -->
                        <div class="space-y-2">
                            <label for="type" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                                <i class="fas fa-cogs mr-2 text-purple-600 dark:text-purple-400"></i>Tipo de Campo:
                            </label>
                            <select name="type" 
                                    id="type" 
                                    class="w-full px-4 py-3 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-300 @error('type') border-red-500 ring-2 ring-red-500 @enderror" 
                                    required 
                                    onchange="toggleFieldSections()">
                                <option value="">Selecciona un tipo</option>
                                <option value="text" {{ old('type') == 'text' ? 'selected' : '' }}>📝 Texto Corto</option>
                                <option value="textarea" {{ old('type') == 'textarea' ? 'selected' : '' }}>📄 Texto Largo</option>
                                <option value="email" {{ old('type') == 'email' ? 'selected' : '' }}>📧 Email</option>
                                <option value="number" {{ old('type') == 'number' ? 'selected' : '' }}>🔢 Número</option>
                                <option value="select" {{ old('type') == 'select' ? 'selected' : '' }}>📋 Lista Desplegable (Select)</option>
                                <option value="radio" {{ old('type') == 'radio' ? 'selected' : '' }}>🔘 Opciones de Radio</option>
                                <option value="checkbox" {{ old('type') == 'checkbox' ? 'selected' : '' }}>☑️ Casillas de Verificación</option>
                                <option value="file" {{ old('type') == 'file' ? 'selected' : '' }}>📎 Subir Archivo Único</option>
                                <option value="multiple_files" {{ old('type') == 'multiple_files' ? 'selected' : '' }}>📎 Subir Múltiples Archivos</option>
                            </select>
                            @error('type')
                                <div class="flex items-center mt-2 text-red-600 dark:text-red-400">
                                    <i class="fas fa-exclamation-triangle mr-2"></i>
                                    <p class="text-sm">{{ $message }}</p>
                                </div>
                            @enderror
                        </div>

                        <!-- Placeholder -->
                        <div class="space-y-2">
                            <label for="placeholder" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                                <i class="fas fa-font mr-2 text-indigo-600 dark:text-indigo-400"></i>Texto de Marcador de Posición (Opcional):
                            </label>
                            <input type="text" 
                                   name="placeholder" 
                                   id="placeholder" 
                                   class="w-full px-4 py-3 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-300 @error('placeholder') border-red-500 ring-2 ring-red-500 @enderror" 
                                   value="{{ old('placeholder') }}"
                                   placeholder="Texto que aparece en el campo vacío...">
                            @error('placeholder')
                                <div class="flex items-center mt-2 text-red-600 dark:text-red-400">
                                    <i class="fas fa-exclamation-triangle mr-2"></i>
                                    <p class="text-sm">{{ $message }}</p>
                                </div>
                            @enderror
                        </div>

                        <!-- Campo Obligatorio -->
                        <div class="flex items-center space-x-3 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <input type="checkbox" 
                                   name="required" 
                                   value="1" 
                                   {{ old('required') ? 'checked' : '' }}
                                   class="w-5 h-5 text-red-600 bg-gray-100 dark:bg-gray-600 border-gray-300 dark:border-gray-500 rounded focus:ring-red-500 dark:focus:ring-red-600 focus:ring-2">
                            <div class="flex items-center">
                                <i class="fas fa-asterisk text-red-600 dark:text-red-400 mr-2"></i>
                                <span class="text-gray-900 dark:text-white font-medium">¿Este campo es obligatorio?</span>
                            </div>
                        </div>
                    </div>

                    <!-- Sección de Opciones (Select/Radio/Checkbox) -->
                    <div id="options-section" class="space-y-6 border-t border-gray-200 dark:border-gray-700 pt-8 hidden">
                        <div class="flex items-center mb-6">
                            <div class="p-3 bg-yellow-100 dark:bg-yellow-900 text-yellow-600 dark:text-yellow-400 rounded-full mr-4">
                                <i class="fas fa-list text-xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white">Opciones del Campo</h3>
                        </div>
                        
                        <div id="options-container" class="space-y-4">
                            @if (old('options'))
                                @foreach (old('options') as $index => $option)
                                    <div class="flex items-center space-x-3 option-item bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                        <div class="p-2 bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 rounded-lg">
                                            <i class="fas fa-grip-vertical"></i>
                                        </div>
                                        <input type="text" 
                                               name="options[{{ $index }}][value]" 
                                               class="flex-1 px-4 py-3 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300" 
                                               placeholder="Valor de la opción" 
                                               value="{{ $option['value'] }}" 
                                               required>
                                        <button type="button" 
                                                onclick="removeOption(this)" 
                                                class="p-3 bg-red-100 dark:bg-red-900 text-red-600 dark:text-red-400 hover:bg-red-200 dark:hover:bg-red-800 rounded-lg transition duration-200">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                @endforeach
                            @else
                                <div class="flex items-center space-x-3 option-item bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                    <div class="p-2 bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 rounded-lg">
                                        <i class="fas fa-grip-vertical"></i>
                                    </div>
                                    <input type="text" 
                                           name="options[0][value]" 
                                           class="flex-1 px-4 py-3 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300" 
                                           placeholder="Valor de la opción" 
                                           required>
                                    <button type="button" 
                                            onclick="removeOption(this)" 
                                            class="p-3 bg-red-100 dark:bg-red-900 text-red-600 dark:text-red-400 hover:bg-red-200 dark:hover:bg-red-800 rounded-lg transition duration-200">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            @endif
                        </div>
                        
                        <button type="button" 
                                onclick="addOption()" 
                                class="w-full bg-gray-200 hover:bg-gray-300 dark:bg-gray-600 dark:hover:bg-gray-500 text-gray-800 dark:text-gray-200 font-semibold py-3 px-4 rounded-lg shadow-md transition duration-300 ease-in-out flex items-center justify-center">
                            <i class="fas fa-plus mr-2"></i> Añadir Opción
                        </button>
                        
                        @error('options')
                            <div class="flex items-center mt-2 text-red-600 dark:text-red-400">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                <p class="text-sm">{{ $message }}</p>
                            </div>
                        @enderror
                        @error('options.*.value')
                            <div class="flex items-center mt-2 text-red-600 dark:text-red-400">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                <p class="text-sm">{{ $message }}</p>
                            </div>
                        @enderror
                    </div>

                    <!-- Sección de Opciones de Archivo -->
                    <div id="file-options-section" class="space-y-6 border-t border-gray-200 dark:border-gray-700 pt-8 hidden">
                        <div class="flex items-center mb-6">
                            <div class="p-3 bg-orange-100 dark:bg-orange-900 text-orange-600 dark:text-orange-400 rounded-full mr-4">
                                <i class="fas fa-file-upload text-xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white">Configuración de Archivos</h3>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="allowed_file_types" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                                    <i class="fas fa-file-alt mr-2 text-green-600 dark:text-green-400"></i>Tipos de Archivo Permitidos:
                                </label>
                                <input type="text" 
                                       name="allowed_file_types" 
                                       id="allowed_file_types" 
                                       class="w-full px-4 py-3 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-green-500 focus:border-transparent transition duration-300 @error('allowed_file_types') border-red-500 ring-2 ring-red-500 @enderror" 
                                       value="{{ old('allowed_file_types') }}" 
                                       placeholder="pdf, docx, jpg, png">
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    <i class="fas fa-info-circle mr-1"></i>Separar por comas, sin puntos
                                </p>
                                @error('allowed_file_types')
                                    <div class="flex items-center mt-2 text-red-600 dark:text-red-400">
                                        <i class="fas fa-exclamation-triangle mr-2"></i>
                                        <p class="text-sm">{{ $message }}</p>
                                    </div>
                                @enderror
                            </div>
                            
                            <div class="space-y-2">
                                <label for="max_file_size" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                                    <i class="fas fa-weight-hanging mr-2 text-red-600 dark:text-red-400"></i>Tamaño Máximo (KB):
                                </label>
                                <input type="number" 
                                       name="max_file_size" 
                                       id="max_file_size" 
                                       class="w-full px-4 py-3 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-red-500 focus:border-transparent transition duration-300 @error('max_file_size') border-red-500 ring-2 ring-red-500 @enderror" 
                                       value="{{ old('max_file_size') }}" 
                                       min="0"
                                       placeholder="5000">
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    <i class="fas fa-info-circle mr-1"></i>Ej: 5000 KB = 5 MB
                                </p>
                                @error('max_file_size')
                                    <div class="flex items-center mt-2 text-red-600 dark:text-red-400">
                                        <i class="fas fa-exclamation-triangle mr-2"></i>
                                        <p class="text-sm">{{ $message }}</p>
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="flex flex-col sm:flex-row justify-between items-center pt-8 border-t border-gray-200 dark:border-gray-700 space-y-4 sm:space-y-0">
                        <a href="{{ route('forms.edit', $form->id) }}" 
                           class="w-full sm:w-auto bg-gray-200 hover:bg-gray-300 dark:bg-gray-600 dark:hover:bg-gray-500 text-gray-800 dark:text-gray-200 font-semibold py-3 px-6 rounded-lg shadow-md transition duration-300 ease-in-out flex items-center justify-center">
                            <i class="fas fa-times mr-2"></i> 
                            Cancelar
                        </a>
                        
                        <button type="submit" 
                                class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800 text-white font-semibold py-3 px-6 rounded-lg shadow-md transition duration-300 ease-in-out transform hover:scale-105 flex items-center justify-center">
                            <i class="fas fa-save mr-2"></i> 
                            Guardar Campo
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sidebar - Información y Ayuda -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Guía Rápida -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-6 transition-colors duration-300">
                <div class="flex items-center mb-4">
                    <div class="p-3 bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 rounded-full mr-3">
                        <i class="fas fa-question-circle text-lg"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Guía Rápida</h3>
                </div>
                
                <div class="space-y-3 text-sm text-gray-700 dark:text-gray-300">
                    <div class="flex items-start">
                        <div class="p-1 bg-green-100 dark:bg-green-900 text-green-600 dark:text-green-400 rounded mr-2 mt-0.5">
                            <i class="fas fa-check text-xs"></i>
                        </div>
                        <p>La <strong>etiqueta</strong> es lo que verán los usuarios</p>
                    </div>
                    <div class="flex items-start">
                        <div class="p-1 bg-green-100 dark:bg-green-900 text-green-600 dark:text-green-400 rounded mr-2 mt-0.5">
                            <i class="fas fa-check text-xs"></i>
                        </div>
                        <p>El <strong>placeholder</strong> da pistas sobre qué escribir</p>
                    </div>
                    <div class="flex items-start">
                        <div class="p-1 bg-green-100 dark:bg-green-900 text-green-600 dark:text-green-400 rounded mr-2 mt-0.5">
                            <i class="fas fa-check text-xs"></i>
                        </div>
                        <p>Marca <strong>obligatorio</strong> si es información esencial</p>
                    </div>
                </div>
            </div>

            <!-- Tipos de Campo -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-6 transition-colors duration-300">
                <div class="flex items-center mb-4">
                    <div class="p-3 bg-purple-100 dark:bg-purple-900 text-purple-600 dark:text-purple-400 rounded-full mr-3">
                        <i class="fas fa-toolbox text-lg"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Tipos de Campo</h3>
                </div>
                
                <div class="space-y-2 text-sm">
                    <div class="flex items-center p-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-200">
                        <span class="mr-2">📝</span>
                        <span class="text-gray-700 dark:text-gray-300"><strong>Texto:</strong> Respuestas cortas</span>
                    </div>
                    <div class="flex items-center p-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-200">
                        <span class="mr-2">📧</span>
                        <span class="text-gray-700 dark:text-gray-300"><strong>Email:</strong> Valida formato</span>
                    </div>
                    <div class="flex items-center p-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-200">
                        <span class="mr-2">🔘</span>
                        <span class="text-gray-700 dark:text-gray-300"><strong>Radio:</strong> Una opción</span>
                    </div>
                    <div class="flex items-center p-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition duration-200">
                        <span class="mr-2">☑️</span>
                        <span class="text-gray-700 dark:text-gray-300"><strong>Checkbox:</strong> Múltiples</span>
                    </div>
                </div>
            </div>

            <!-- Estadísticas del Formulario -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-6 transition-colors duration-300">
                <div class="flex items-center mb-4">
                    <div class="p-3 bg-green-100 dark:bg-green-900 text-green-600 dark:text-green-400 rounded-full mr-3">
                        <i class="fas fa-chart-line text-lg"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Estado Actual</h3>
                </div>
                
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-700 dark:text-gray-300">Campos actuales:</span>
                        <span class="text-xl font-bold text-blue-600 dark:text-blue-400">{{ $form->fields->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-700 dark:text-gray-300">Formulario:</span>
                        <span class="px-2 py-1 text-xs bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 rounded-full">Activo</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Inicializa optionIndex de forma más robusta
    let optionIndex = {{ count(old('options', [])) }};

    function addOption() {
        const optionsContainer = document.getElementById('options-container');
        const newOptionDiv = document.createElement('div');
        newOptionDiv.classList.add('flex', 'items-center', 'space-x-3', 'option-item', 'bg-gray-50', 'dark:bg-gray-700', 'p-4', 'rounded-lg');
        newOptionDiv.innerHTML = `
            <div class="p-2 bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 rounded-lg">
                <i class="fas fa-grip-vertical"></i>
            </div>
            <input type="text" 
                   name="options[${optionIndex}][value]" 
                   class="flex-1 px-4 py-3 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-300" 
                   placeholder="Valor de la opción" 
                   required>
            <button type="button" 
                    onclick="removeOption(this)" 
                    class="p-3 bg-red-100 dark:bg-red-900 text-red-600 dark:text-red-400 hover:bg-red-200 dark:hover:bg-red-800 rounded-lg transition duration-200">
                <i class="fas fa-times"></i>
            </button>
        `;
        optionsContainer.appendChild(newOptionDiv);
        optionIndex++;
    }

    function removeOption(button) {
        const optionsContainer = document.getElementById('options-container');
        const optionItem = button.closest('.option-item');
        if (optionsContainer.children.length > 1) {
            optionItem.remove();
        } else {
            // Mostrar notificación visual en lugar de console.warn
            const notification = document.createElement('div');
            notification.className = 'fixed top-4 right-4 bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded-lg shadow-lg z-50';
            notification.innerHTML = `
                <div class="flex items-center">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <span>Debe haber al menos una opción</span>
                </div>
            `;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 3000);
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
            if (optionsContainer.children.length === 0) {
                addOption();
            }
        } else if (['file', 'multiple_files'].includes(selectedType)) {
            fileOptionsSection.classList.remove('hidden');
            // Limpiar opciones si el tipo de campo cambia a archivo
            optionsContainer.innerHTML = '';
            optionIndex = 0; // Resetear el índice de opciones
        } else {
            // Limpiar opciones si el tipo de campo no las requiere
            optionsContainer.innerHTML = '';
            optionIndex = 0; // Resetear el índice de opciones
        }
    }

    // Llamar al toggle al cargar la página para manejar el estado inicial (ej. si hay errores de validación)
    document.addEventListener('DOMContentLoaded', toggleFieldSections);
</script>
@endsection