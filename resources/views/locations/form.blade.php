@extends('layouts.college')

@section('title', $row->exists ? 'Editar ubicación' : 'Nueva ubicación')

@section('content')
<div class="card p-3 p-sm-4">
    <div class="section-heading mb-4">
        <span class="eyebrow">GESTIÓN DE ESPACIOS</span>
        <h3 class="h5 fw-semibold mb-1">{{ $row->exists ? 'Editar ubicación' : 'Registrar ubicación' }}</h3>
        <p class="text-secondary mb-0">Indicá la ubicación, el lugar específico y una descripción opcional.</p>
    </div>

    <form enctype="multipart/form-data" method="POST" action="{{ $row->exists ? route('ubicaciones.update', $row) : route('ubicaciones.store') }}">
        @csrf
        @if ($row->exists)
            @method('PUT')
        @endif

        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label for="name" class="form-label">Ubicación <span class="text-danger">*</span></label>
                <input id="name" type="text" name="name" maxlength="255" required
                       class="form-control @error('name') is-invalid @enderror"
                       placeholder="Ej.: Curso 1" value="{{ old('name', $row->name) }}">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="place" class="form-label">Lugar</label>
                <input id="place" type="text" name="place" maxlength="255"
                       class="form-control @error('place') is-invalid @enderror"
                       placeholder="Ej.: Cajón, armario, estante" value="{{ old('place', $row->place) }}">
                @error('place') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label for="description" class="form-label">Descripción</label>
                <textarea id="description" name="description" rows="4" maxlength="3000"
                          class="form-control @error('description') is-invalid @enderror"
                          placeholder="Detalles adicionales de la ubicación">{{ old('description', $row->description) }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12 col-md-6">
                <label for="photo" class="form-label">Fotografía de la ubicación (opcional)</label>
                <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp"
                       class="form-control @error('photo') is-invalid @enderror">
                <div class="form-text">JPG, PNG o WEBP, máximo 4 MB.</div>
                @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                @if ($row->photo_path)
                    <img src="{{ asset('storage/' . $row->photo_path) }}" alt="Fotografía actual"
                         class="img-fluid rounded-3 border mt-3" style="max-height: 220px; object-fit: cover;">
                    <label class="d-block mt-2"><input type="checkbox" name="remove_photo" value="1"> Quitar foto actual</label>
                @endif
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Guardar ubicación</button>
            <a class="btn btn-outline-secondary" href="{{ route('ubicaciones.index') }}">Cancelar</a>
        </div>
    </form>
</div>
@endsection
