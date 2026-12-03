@extends('layouts.college')

@section('title', 'Reportes de inventario')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('reportes.create') }}" class="btn btn-primary">+ Nuevo reporte</a>
</div>
<div class="card p-3 table-responsive">
    <div class="table-responsive">
<table class="table table-hover align-middle">
        <thead>
            <tr><th>Fecha</th><th>Ítem</th><th>Tipo</th><th>Cantidad</th><th>Usuario</th><th></th></tr>
        </thead>
        <tbody>
            @forelse ($reports as $report)
                <tr>
                    <td>{{ $report->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $report->item_name }}</td>
                    <td><span class="badge {{ $report->type === 'alta' ? 'text-bg-success' : 'text-bg-danger' }}">{{ strtoupper($report->type) }}</span></td>
                    <td>{{ $report->quantity }}</td>
                    <td>{{ $report->user?->name ?? 'Usuario no disponible' }}</td>
                    <td><a href="{{ route('reportes.show', $report) }}" class="btn btn-sm btn-outline-primary">Ver reporte</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Todavía no hay reportes.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
    {{ $reports->links('pagination::bootstrap-5') }}
</div>
@endsection
