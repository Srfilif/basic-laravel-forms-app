@extends('layouts.app')

@section('title', 'Campos del Formulario')

@section('content')
<div class="container">
    <h1 class="mb-4">Campos del Formulario: {{ $form->name }}</h1>

    <a href="{{ route('forms.fields.create', $form) }}" class="btn btn-success mb-3">Agregar Campo</a>
    <a href="{{ route('forms.index') }}" class="btn btn-secondary mb-3">Volver a Formularios</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <ul id="field-list" class="list-group">
        @foreach($fields as $field)
            <li class="list-group-item d-flex justify-content-between align-items-center" data-id="{{ $field->id }}">
                <span><strong>{{ $field->label }}</strong> ({{ ucfirst($field->type) }})</span>
                <span>
                    <input type="number" class="form-control order-input d-inline-block w-auto me-2" value="{{ $field->order }}" min="1" style="width: 60px;">
                    <a href="{{ route('forms.fields.edit', [$form, $field]) }}" class="btn btn-sm btn-primary">Editar</a>
                    <form action="{{ route('forms.fields.destroy', [$form, $field]) }}" method="POST" class="d-inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro?')">Eliminar</button>
                    </form>
                </span>
            </li>
        @endforeach
    </ul>

    <button id="save-order" class="btn btn-primary mt-3">Guardar Orden</button>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('save-order').addEventListener('click', function () {
    const items = document.querySelectorAll('#field-list li');
    const fields = [];

    items.forEach((item, index) => {
        const id = item.getAttribute('data-id');
        const order = item.querySelector('.order-input').value;
        fields.push({ id: id, order: order });
    });

    fetch("{{ route('forms.fields.reorder', $form) }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ fields })
    }).then(response => response.json())
      .then(data => {
          if (data.success) {
              alert('Orden guardado correctamente.');
              location.reload();
          }
      });
});
</script>
@endpush