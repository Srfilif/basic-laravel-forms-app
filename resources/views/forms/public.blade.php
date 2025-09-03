@extends('layouts.dash')

@section('content')
<style>
    :root {
        --primary-color: {{ $form->settings->primary_color ?? '#007bff' }};
        --secondary-color: {{ $form->settings->secondary_color ?? '#6c757d' }};
        --font-family: {{ $form->settings->font_family ?? 'Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif' }};
    }
    
    .form-container {
        font-family: var(--font-family);
        min-height: 100vh;
        @if($form->settings->background_image ?? false)
            background-image: url('{{ $form->settings->background_image }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        @else
            background: linear-gradient(135deg, var(--primary-color)20, var(--secondary-color)20);
        @endif
    }
    
    .form-overlay {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }
    
    .banner-section {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        text-align: center;
        padding: 3rem 2rem;
        margin-bottom: 2rem;
        border-radius: 15px 15px 0 0;
        position: relative;
        overflow: hidden;
    }
    
    .banner-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('{{ $form->settings->banner_image ?? "" }}') center/cover;
        opacity: 0.3;
        z-index: 0;
    }
    
    .banner-content {
        position: relative;
        z-index: 1;
    }
    
    .banner-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }
    
    .banner-description {
        font-size: 1.1rem;
        opacity: 0.95;
        max-width: 600px;
        margin: 0 auto;
        line-height: 1.6;
    }
    
    .form-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        overflow: hidden;
        border: none;
    }
    
    .form-body {
        padding: 2.5rem;
    }
    
    .form-label {
        color: var(--primary-color);
        font-weight: 600;
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
    }
    
    .form-control, .form-select {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        font-family: var(--font-family);
    }
    
    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(var(--primary-color-rgb), 0.25);
        outline: none;
    }
    
    .form-check-input:checked {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }
    
    .form-check-input:focus {
        box-shadow: 0 0 0 0.2rem rgba(var(--primary-color-rgb), 0.25);
    }
    
    .form-check-label {
        color: #495057;
        margin-left: 0.5rem;
    }
    
    .submit-button {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        border: none;
        padding: 1rem 2rem;
        font-size: 1.1rem;
        font-weight: 600;
        border-radius: 50px;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-family: var(--font-family);
    }
    
    .submit-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        filter: brightness(1.1);
    }
    
    .required-asterisk {
        color: #dc3545;
        font-weight: bold;
        margin-left: 3px;
    }
    
    .field-group {
        margin-bottom: 2rem;
        position: relative;
    }
    
    .field-group:last-of-type {
        margin-bottom: 1rem;
    }
    
    @media (max-width: 768px) {
        .banner-title {
            font-size: 2rem;
        }
        
        .form-body {
            padding: 1.5rem;
        }
        
        .banner-section {
            padding: 2rem 1rem;
        }
    }
</style>

<div class="form-container py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="form-overlay p-4 rounded-3">
                    <div class="form-card">
                        <!-- Banner Section -->
                        <div class="banner-section">
                            <div class="banner-content">
                                <h1 class="banner-title">{{ $form->title }}</h1>
                                @if($form->description)
                                    <p class="banner-description">{{ $form->description }}</p>
                                @endif
                            </div>
                        </div>

                        <!-- Form Body -->
                        <div class="form-body">
                            <form method="POST" action="#" novalidate>
                                @csrf

                                @foreach($form->fields as $field)
                                    <div class="field-group">
                                        <label for="field_{{ $field->id }}" class="form-label">
                                            {{ $field->label }}
                                            @if($field->required)
                                                <span class="required-asterisk">*</span>
                                            @endif
                                        </label>
                                        
                                        @if($field->type === 'text' || $field->type === 'email' || $field->type === 'number')
                                            <input type="{{ $field->type }}" 
                                                   class="form-control" 
                                                   id="field_{{ $field->id }}" 
                                                   name="fields[{{ $field->id }}]"
                                                   placeholder="Ingrese {{ strtolower($field->label) }}"
                                                   @if($field->required) required @endif>
                                        
                                        @elseif($field->type === 'textarea')
                                            <textarea class="form-control" 
                                                      id="field_{{ $field->id }}" 
                                                      name="fields[{{ $field->id }}]"
                                                      rows="4"
                                                      placeholder="Escriba su respuesta aquí..."
                                                      @if($field->required) required @endif></textarea>
                                        
                                        @elseif($field->type === 'select')
                                            <select class="form-select" 
                                                    id="field_{{ $field->id }}" 
                                                    name="fields[{{ $field->id }}]"
                                                    @if($field->required) required @endif>
                                                <option value="">Seleccione una opción</option>
                                                @foreach($field->options as $option)
                                                    <option value="{{ $option->value }}">{{ $option->label }}</option>
                                                @endforeach
                                            </select>
                                        
                                        @elseif($field->type === 'radio')
                                            <div class="mt-2">
                                                @foreach($field->options as $option)
                                                    <div class="form-check mb-2">
                                                        <input class="form-check-input" 
                                                               type="radio" 
                                                               name="fields[{{ $field->id }}]" 
                                                               id="option_{{ $option->id }}" 
                                                               value="{{ $option->value }}"
                                                               @if($field->required) required @endif>
                                                        <label class="form-check-label" for="option_{{ $option->id }}">
                                                            {{ $option->label }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        
                                        @elseif($field->type === 'checkbox')
                                            <div class="mt-2">
                                                @foreach($field->options as $option)
                                                    <div class="form-check mb-2">
                                                        <input class="form-check-input" 
                                                               type="checkbox" 
                                                               name="fields[{{ $field->id }}][]" 
                                                               id="option_{{ $option->id }}" 
                                                               value="{{ $option->value }}">
                                                        <label class="form-check-label" for="option_{{ $option->id }}">
                                                            {{ $option->label }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif

                                        @error("fields.{$field->id}")
                                            <div class="text-danger mt-1 small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endforeach

                                <div class="text-center pt-3">
                                    <button type="submit" class="btn submit-button px-5">
                                        <i class="fas fa-paper-plane me-2"></i>
                                        Enviar Respuesta
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Smooth scroll para mejor experiencia
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const submitBtn = form.querySelector('.submit-button');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Enviando...';
            submitBtn.disabled = true;
        });
    }
    
    // Validación en tiempo real
    const inputs = document.querySelectorAll('input[required], select[required], textarea[required]');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value.trim() === '') {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            }
        });
        
        input.addEventListener('input', function() {
            if (this.classList.contains('is-invalid') && this.value.trim() !== '') {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            }
        });
    });
});
</script>
@endsection