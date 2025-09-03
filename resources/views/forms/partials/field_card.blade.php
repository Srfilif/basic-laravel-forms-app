<div class="bg-gray-50 border border-gray-200 rounded-md p-4 flex justify-between items-center shadow-sm field-card" data-field-id="{{ $field->id }}">
    <div>
        <p class="text-lg font-medium text-gray-900 field-label">{{ $field->label }} <span class="text-gray-500 text-sm field-type">({{ $field->type }})</span></p>
        @if ($field->required)
            <span class="text-red-500 text-xs field-required-badge">Requerido</span>
        @else
            <span class="text-red-500 text-xs field-required-badge hidden">Requerido</span>
        @endif
        @if ($field->hasOptions())
            <ul class="list-disc list-inside text-sm text-gray-600 mt-1 field-options-list">
                @foreach ($field->options as $option)
                    <li>{{ $option->option_value }}</li>
                @endforeach
            </ul>
        @else
            <ul class="list-disc list-inside text-sm text-gray-600 mt-1 field-options-list hidden">
                </ul>
        @endif
    </div>
    <div class="flex space-x-2">
        <button type="button" class="text-indigo-600 hover:text-indigo-900 edit-field-btn" title="Editar Campo" data-field-id="{{ $field->id }}">
            <i class="fas fa-edit"></i>
        </button>
        <button type="button" class="text-red-600 hover:text-red-900 delete-field-btn" title="Eliminar Campo" data-field-id="{{ $field->id }}">
            <i class="fas fa-trash-alt"></i>
        </button>
    </div>
</div>