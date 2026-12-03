@extends('layouts.college')

@section('title', 'Inventario')

@section('content')
<div class="card p-4">
    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
        @if (auth()->user()->isMaster())
            <a class="btn btn-primary" href="{{ route('inventario.create') }}">+ Nuevo ítem</a>
        @endif

        <form method="GET" action="{{ route('inventario.index') }}" class="d-flex gap-2 flex-grow-1" style="max-width: 520px;">
            <input type="search" name="q" value="{{ $search }}" class="form-control"
                   placeholder="Buscar por ítem, descripción o ubicación (ej. silla)">
            <button class="btn btn-outline-primary" type="submit">Buscar</button>
            @if ($search !== '')
                <a class="btn btn-outline-secondary" href="{{ route('inventario.index') }}">Limpiar</a>
            @endif
        </form>

        <div class="d-flex gap-2 ms-auto">
            <a class="btn btn-success"
               href="{{ route('inventario.export.excel', $search !== '' ? ['q' => $search] : []) }}">Exportar Excel</a>
            <a class="btn btn-danger"
               href="{{ route('inventario.export.pdf', $search !== '' ? ['q' => $search] : []) }}">Exportar PDF</a>
        </div>
    </div>

    @if ($search !== '')
        <p class="text-muted small mb-2">
            {{ $rows->total() }} resultado(s) para «{{ $search }}». Las exportaciones incluirán solo estos ítems.
        </p>
    @endif

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Ítem</th>
                    <th>Descripción</th>
                    <th>Ubicación</th>
                    <th>Cantidad</th>
                    @if (auth()->user()->isMaster()) <th>Acciones</th> @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        <td>
                            @if ($row->photo_path)
                                <img src="{{ asset('storage/' . $row->photo_path) }}"
                                     alt="{{ $row->name }}" class="rounded-3 border"
                                     style="width: 68px; height: 58px; object-fit: cover;">
                            @else
                                <span class="text-muted small">Sin foto</span>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $row->name }}</td>
                        <td>{{ $row->description }}</td>
                        <td>{{ $row->location?->name ?? 'Sin ubicación' }}{{ $row->location?->place ? ' — ' . $row->location->place : '' }}</td>
                        <td><span class="badge text-bg-primary">{{ $row->quantity }}</span></td>
                        @if (auth()->user()->isMaster())
                            <td>
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('inventario.edit', $row) }}">Editar</a>
                                <form class="d-inline" method="POST"
                                      action="{{ route('inventario.destroy', $row) }}"
                                      onsubmit="return confirm('¿Eliminar ítem?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="{{ auth()->user()->isMaster() ? 6 : 5 }}">{{ $search !== '' ? 'No se encontraron ítems para «' . $search . '».' : 'No hay ítems registrados.' }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $rows->links('pagination::bootstrap-5') }}
</div>
@endsection
