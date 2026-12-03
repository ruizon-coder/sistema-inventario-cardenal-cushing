@extends('layouts.college')

@section('title', 'Ubicaciones')

@section('content')
<div class="card p-3 p-sm-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <span class="eyebrow">ESPACIOS REGISTRADOS</span>
            <h3 class="h5 fw-semibold mb-1">Ubicaciones del colegio</h3>
            <p class="text-secondary small mb-0">Organizá dónde se encuentran los materiales.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('ubicaciones.create') }}">+ Nueva ubicación</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Fotografía</th>
                    <th>Ubicación</th>
                    <th>Lugar</th>
                    <th>Descripción</th>
                    <th class="text-nowrap">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        <td>
                            @if ($row->photo_path)
                                <img src="{{ asset('storage/' . $row->photo_path) }}" alt="Foto de {{ $row->name }}"
                                     class="rounded-3 border" style="width: 74px; height: 58px; object-fit: cover;">
                            @else
                                <span class="text-secondary small">Sin foto</span>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $row->name }}</td>
                        <td>{{ $row->place ?: '—' }}</td>
                        <td>{{ $row->description ?: '—' }}</td>
                        <td>
                            <div class="d-flex flex-wrap gap-2">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('ubicaciones.edit', $row) }}">Editar</a>
                                <form method="POST" action="{{ route('ubicaciones.destroy', $row) }}"
                                      onsubmit="return confirm('¿Eliminar esta ubicación?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-5">Todavía no hay ubicaciones registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $rows->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
