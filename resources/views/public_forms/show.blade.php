<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $form->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&family=Open+Sans:wght@300;400;500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: {{ $form->primary_color ?? '#3B82F6' }};
            --secondary-color: {{ $form->secondary_color ?? '#1E40AF' }};
            --font-family: {{ $form->font_family ?? 'Inter' }}, sans-serif;
        }
        
        body {
            font-family: var(--font-family);
            @if($form->background_image)
                background-image: url('{{ $form->background_image }}');
                background-size: cover;
                background-position: center;
                background-attachment: fixed;
            @endif
        }
        
        .primary-bg {
            background-color: var(--primary-color);
        }
        
        .secondary-bg {
            background-color: var(--secondary-color);
        }
        
        .primary-text {
            color: var(--primary-color);
        }
        
        .secondary-text {
            color: var(--secondary-color);
        }
        
        .primary-border {
            border-color: var(--primary-color);
        }
        
        .hover-primary:hover {
            background-color: var(--secondary-color);
        }
        
        .focus-primary:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .banner-overlay {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        }
        
        .form-container {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, {{ $form->background_image ? '0.95' : '1' }});
        }
    </style>
</head>
<body class="{{ $form->background_image ? '' : 'bg-gray-100' }} font-sans antialiased min-h-screen">
    
    <div class="flex items-center justify-center min-h-screen py-4 px-4">
        <div class="form-container p-8 rounded-2xl shadow-2xl max-w-4xl w-full">
            
            @if($form->banner_image || $form->show_banner !== false)
            <div class="relative w-[calc(100%+4rem)] h-64 md:h-80 -mt-8 -mx-8 mb-8 overflow-hidden rounded-t-2xl">
                @if($form->banner_image)
                    <img src="{{ $form->banner_image }}" alt="Banner" class="w-full h-full object-cover">
                    <div class="absolute inset-0 banner-overlay opacity-60"></div>
                @else
                    <div class="w-full h-full banner-overlay"></div>
                @endif
                
                <div class="absolute inset-0 flex items-center justify-center text-white text-center px-4">
                    <div>
                        <h1 class="text-4xl md:text-6xl font-bold mb-4 drop-shadow-lg">{{ $form->title }}</h1>
                        @if ($form->description)
                            <p class="text-lg md:text-xl opacity-90 max-w-2xl drop-shadow">{{ $form->description }}</p>
                        @endif
                    </div>
                </div>
                
           <div class="absolute bottom-0 w-full">
    <svg viewBox="0 0 1200 120" preserveAspectRatio="none"
        class="relative block w-full h-12 fill-current text-white transform scale-y-[-1]">
        <path
            d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z">
        </path>
    </svg>
</div>

            </div>
            @endif

            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-6 py-4 rounded-lg mb-6" role="alert">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-3"></i>
                        <div>
                            <strong class="font-bold">¡Éxito!</strong>
                            <span class="block sm:inline ml-2">{{ session('success') }}</span>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-6 py-4 rounded-lg mb-6" role="alert">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-triangle mr-3"></i>
                        <div>
                            <strong class="font-bold">¡Error!</strong>
                            <span class="block sm:inline ml-2">{{ session('error') }}</span>
                        </div>
                    </div>
                </div>
            @endif

            <form action="{{ route('public_forms.submit', $form->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="space-y-8">
                    @if ($form->fields->isEmpty())
                        <div class="text-center py-12 text-gray-600">
                            <i class="fas fa-file-alt text-6xl mb-4 opacity-50"></i>
                            <p class="text-xl">Este formulario aún no tiene campos definidos.</p>
                        </div>
                    @else
                        @foreach ($form->fields as $field)
                            <div class="group">
                                <label for="field_{{ $field->id }}" class="block secondary-text text-sm font-semibold mb-3 tracking-wide uppercase">
                                    {{ $field->label }} 
                                    @if($field->required)
                                        <span class="text-red-500 ml-1">*</span>
                                    @endif
                                </label>

                                @if ($field->type === 'text' || $field->type === 'email' || $field->type === 'number')
                                    <input type="{{ $field->type }}" id="field_{{ $field->id }}" name="field_{{ $field->id }}"
                                            class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 focus-primary focus:outline-none transition-all duration-300 @error('field_' . $field->id) border-red-500 @enderror"
                                            placeholder="{{ $field->placeholder }}" {{ $field->required ? 'required' : '' }} value="{{ old('field_' . $field->id) }}">
                                            
                                @elseif ($field->type === 'textarea')
                                    <textarea id="field_{{ $field->id }}" name="field_{{ $field->id }}" rows="4"
                                              class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 focus-primary focus:outline-none transition-all duration-300 @error('field_' . $field->id) border-red-500 @enderror"
                                              placeholder="{{ $field->placeholder }}" {{ $field->required ? 'required' : '' }}>{{ old('field_' . $field->id) }}</textarea>
                                              
                                @elseif ($field->type === 'select')
                                    <select id="field_{{ $field->id }}" name="field_{{ $field->id }}"
                                             class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 focus-primary focus:outline-none transition-all duration-300 @error('field_' . $field->id) border-red-500 @enderror"
                                             {{ $field->required ? 'required' : '' }}>
                                        <option value="">Selecciona una opción</option>
                                        @foreach ($field->options as $option)
                                            <option value="{{ $option->option_value }}" {{ old('field_' . $field->id) == $option->option_value ? 'selected' : '' }}>{{ $option->option_value }}</option>
                                        @endforeach
                                    </select>
                                    
                                @elseif ($field->type === 'radio')
                                    <div class="mt-3 space-y-3">
                                        @foreach ($field->options as $option)
                                            <label class="flex items-center p-3 rounded-lg border-2 border-gray-200 hover:border-gray-300 cursor-pointer transition-all duration-200">
                                                <input type="radio" name="field_{{ $field->id }}" value="{{ $option->option_value }}" 
                                                       class="w-4 h-4 primary-text focus:ring-2 focus:ring-opacity-50" 
                                                       {{ old('field_' . $field->id) == $option->option_value ? 'checked' : '' }} 
                                                       {{ $field->required ? 'required' : '' }}>
                                                <span class="ml-3 text-gray-700 font-medium">{{ $option->option_value }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    
                                @elseif ($field->type === 'checkbox')
                                    <div class="mt-3 space-y-3">
                                        @foreach ($field->options as $option)
                                            <label class="flex items-center p-3 rounded-lg border-2 border-gray-200 hover:border-gray-300 cursor-pointer transition-all duration-200">
                                                <input type="checkbox" name="field_{{ $field->id }}[]" value="{{ $option->option_value }}" 
                                                       class="w-4 h-4 primary-text focus:ring-2 focus:ring-opacity-50" 
                                                       {{ is_array(old('field_' . $field->id)) && in_array($option->option_value, old('field_' . $field->id)) ? 'checked' : '' }}>
                                                <span class="ml-3 text-gray-700 font-medium">{{ $option->option_value }}</span>
                                            </label>
                                        @endforeach
                                        @if($field->required)
                                            <p class="text-sm text-gray-500 mt-2 ml-1">Selecciona al menos una opción.</p>
                                        @endif
                                    </div>
                                    
                                @elseif ($field->type === 'file')
                                    <div class="relative">
                                        <input type="file" id="field_{{ $field->id }}" name="field_{{ $field->id }}"
                                               class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 focus-primary focus:outline-none transition-all duration-300 @error('field_' . $field->id) border-red-500 @enderror"
                                               {{ $field->required ? 'required' : '' }}
                                               @if ($field->properties && isset(json_decode($field->properties)->allowed_file_types))
                                                   accept="{{ implode(',', array_map(fn($type) => '.' . trim($type), explode(',', json_decode($field->properties)->allowed_file_types))) }}"
                                               @endif>
                                    </div>
                                    @if ($field->properties)
                                        @php
                                            $props = json_decode($field->properties);
                                        @endphp
                                        <div class="mt-2 text-sm text-gray-500 space-y-1">
                                            @if (isset($props->allowed_file_types) && $props->allowed_file_types)
                                                <p><i class="fas fa-file-alt mr-1"></i>Tipos permitidos: {{ $props->allowed_file_types }}</p>
                                            @endif
                                            @if (isset($props->max_file_size) && $props->max_file_size > 0)
                                                <p><i class="fas fa-weight mr-1"></i>Tamaño máximo: {{ round($props->max_file_size / 1024, 2) }} MB</p>
                                            @endif
                                        </div>
                                    @endif
                                    
                                @elseif ($field->type === 'multiple_files')
                                    <div class="relative">
                                        <input type="file" id="field_{{ $field->id }}" name="field_{{ $field->id }}[]" multiple
                                               class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 focus-primary focus:outline-none transition-all duration-300 @error('field_' . $field->id) border-red-500 @enderror"
                                               {{ $field->required ? 'required' : '' }}
                                               @if ($field->properties && isset(json_decode($field->properties)->allowed_file_types))
                                                   accept="{{ implode(',', array_map(fn($type) => '.' . trim($type), explode(',', json_decode($field->properties)->allowed_file_types))) }}"
                                               @endif>
                                    </div>
                                    @if ($field->properties)
                                        @php
                                            $props = json_decode($field->properties);
                                        @endphp
                                        <div class="mt-2 text-sm text-gray-500 space-y-1">
                                            @if (isset($props->allowed_file_types) && $props->allowed_file_types)
                                                <p><i class="fas fa-file-alt mr-1"></i>Tipos permitidos: {{ $props->allowed_file_types }}</p>
                                            @endif
                                            @if (isset($props->max_file_size) && $props->max_file_size > 0)
                                                <p><i class="fas fa-weight mr-1"></i>Tamaño máximo por archivo: {{ round($props->max_file_size / 1024, 2) }} MB</p>
                                            @endif
                                        </div>
                                    @endif
                                @endif
                                
                                @error('field_' . $field->id)
                                    <p class="text-red-500 text-sm italic mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        @endforeach
                    @endif
                </div>

                <div class="flex items-center justify-center mt-12">
                    <button type="submit" class="primary-bg hover-primary text-white font-bold py-4 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 text-lg flex items-center">
                        <i class="fas fa-paper-plane mr-3"></i> 
                        Enviar Formulario
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>