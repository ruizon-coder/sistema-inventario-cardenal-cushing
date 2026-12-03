@extends('layouts.college')

@section('title', $row->exists ? 'Editar ítem' : 'Nuevo ítem')

@section('content')
<div class="card p-4">
    <form method="POST" enctype="multipart/form-data"
          action="{{ $row->exists ? route('inventario.update', $row) : route('inventario.store') }}">
        @csrf
        @if ($row->exists)
            @method('PUT')
        @endif

        <div class="mb-3">
            <label for="name" class="form-label">Nombre del ítem</label>
            <input id="name" name="name" class="form-control" required
                   value="{{ old('name', $row->name) }}">
            @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Descripción</label>
            <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $row->description) }}</textarea>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-5">
                <label for="quantity" class="form-label">Cantidad inicial / actual</label>
                <input id="quantity" type="number" min="0" name="quantity"
                       class="form-control" required value="{{ old('quantity', $row->quantity ?? 0) }}">
            </div>
            <div class="col-md-7">
                <label for="location_id" class="form-label">Ubicación</label>
                <select id="location_id" name="location_id" class="form-select" required>
                    <option value="">Seleccionar...</option>
                    @foreach ($locations as $location)
                        <option value="{{ $location->id }}"
                                @selected(old('location_id', $row->location_id) == $location->id)>
                            {{ $location->name }}{{ $location->place ? ' — ' . $location->place : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-4">
            <label for="photo" class="form-label">Fotografía del ítem (opcional)</label>
            @if ($row->photo_path)
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $row->photo_path) }}"
                         alt="Fotografía de {{ $row->name }}"
                         class="img-fluid rounded-3 border" style="max-height: 220px; object-fit: cover;">
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" name="remove_photo"
                               value="1" id="remove_photo">
                        <label class="form-check-label" for="remove_photo">Quitar fotografía actual</label>
                    </div>
                </div>
            @endif
            <input id="photo" type="file" name="photo" class="form-control"
                   accept="image/jpeg,image/png,image/webp">
            <div class="form-text">JPG, PNG o WEBP. Máximo 4 MB.</div>
            @error('photo') <div class="text-danger small">{{ $message }}</div> @enderror
            <img id="photo-preview" alt="Vista previa de la fotografía seleccionada"
                 class="img-fluid rounded-3 border mt-3" style="max-height: 220px; display: none;">
        </div>

        <button class="btn btn-primary" type="submit">Guardar</button>
        <a href="{{ route('inventario.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    </form>
</div>
<script>
    document.getElementById('photo').addEventListener('change', function () {
        const preview = document.getElementById('photo-preview');
        const file = this.files[0];
        if (!file) {
            preview.style.display = 'none';
            preview.removeAttribute('src');
            return;
        }
        const reader = new FileReader();
        reader.onload = (event) => {
            preview.src = event.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    });
</script>
@endsection
