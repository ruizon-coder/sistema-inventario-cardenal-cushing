@extends('layouts.college')

@section('title', 'Nuevo reporte')

@section('content')
<style>
    .report-page { width:100%; min-width:0; max-width:1200px; margin:0 auto; padding:clamp(12px,2vw,28px); box-sizing:border-box; }
    .report-page * { box-sizing:border-box; }
    .report-heading { margin:0 0 20px; }
    .report-eyebrow { color:#657895; font-size:13px; margin-bottom:5px; }
    .report-heading h1 { color:#102c58; font-size:clamp(25px,3vw,34px); font-weight:750; margin:0; }
    .report-card { background:#fff; border:1px solid #dce6f5; border-radius:20px; padding:clamp(16px,2.5vw,30px); box-shadow:0 12px 32px rgba(23,60,120,.055); min-width:0; }
    .report-card h2 { color:#202b3a; font-size:clamp(19px,2vw,24px); margin:0 0 22px; font-weight:700; }
    .report-field { min-width:0; margin-bottom:20px; }
    .report-field label { display:block; color:#344a6c; font-weight:700; font-size:14px; margin-bottom:9px; }
    .report-control { display:block; width:100%; max-width:100%; min-width:0; border:1px solid #cedcf0; background:#fff; color:#273343; border-radius:11px; padding:13px 14px; font:inherit; font-size:15px; }
    .report-control:focus { outline:2px solid #b5ccff; border-color:#2862e9; }
    .report-images { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:14px; margin:3px 0 24px; }
    .report-image-card { min-width:0; padding:14px; border:1px solid #dce6f5; border-radius:15px; background:#f7faff; }
    .report-image-title { font-size:14px; font-weight:750; color:#18427f; margin-bottom:10px; }
    .report-image-frame { height:clamp(160px,23vw,250px); border-radius:11px; background:#edf2f9; display:flex; align-items:center; justify-content:center; overflow:hidden; }
    .report-image-frame img { display:block; width:100%; height:100%; object-fit:contain; }
    .report-image-empty { text-align:center; color:#71829c; padding:12px; font-size:13px; }
    .report-image-caption { margin-top:9px; color:#536b90; font-size:13px; overflow-wrap:anywhere; }
    .report-fields-row { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; }
    .report-error { margin-top:7px; color:#b42318; font-size:13px; }
    .report-alert { border-radius:12px; background:#fff2f0; color:#922c25; padding:12px 15px; margin-bottom:18px; }
    .report-actions { display:flex; flex-wrap:wrap; align-items:center; gap:10px; }
    .report-btn { display:inline-flex; align-items:center; justify-content:center; text-align:center; padding:12px 17px; border-radius:11px; text-decoration:none; font-size:14px; font-weight:700; border:1px solid transparent; cursor:pointer; }
    .report-btn-primary { background:#1955e9; color:white; }
    .report-btn-primary:hover { background:#1246c7; color:white; }
    .report-btn-secondary { background:white; color:#516077; border-color:#ccd5e2; }
    .report-help { color:#718096; font-size:12px; margin-top:6px; }
    @media (max-width:640px) { .report-page { padding:12px; } .report-images { grid-template-columns:repeat(2,minmax(0,1fr)); gap:9px; } .report-image-card { padding:9px; } .report-image-frame { height:170px; } .report-fields-row { grid-template-columns:1fr; gap:0; } .report-actions { flex-direction:column; align-items:stretch; } .report-btn { width:100%; } }
    @media (max-width:350px) { .report-images { grid-template-columns:1fr; } .report-image-frame { height:190px; } }
</style>

<div class="report-page">
    <header class="report-heading">
        <div class="report-eyebrow">Colegio Cardenal Cushing</div>
        <h1>Nuevo reporte</h1>
    </header>

    <section class="report-card">
        <h2>Registrar alta o baja</h2>

        @if ($errors->any())
            <div class="report-alert" role="alert">Revisá los campos marcados e intentá nuevamente.</div>
        @endif

        <form action="{{ route('reportes.store') }}" method="POST">
            @csrf

            <div class="report-field">
                <label for="inventory_item_id">Ítem del inventario</label>
                <select class="report-control" id="inventory_item_id" name="inventory_item_id" required>
                    <option value="">Seleccioná un ítem</option>
                    @foreach ($items as $item)
                        <option value="{{ $item->id }}" @selected(old('inventory_item_id', request('inventory_item_id')) == $item->id)>
                            {{ $item->name }} — {{ $item->location?->name ?? 'Sin ubicación' }} ({{ $item->quantity }} disponibles)
                        </option>
                    @endforeach
                </select>
                @error('inventory_item_id') <div class="report-error">{{ $message }}</div> @enderror
            </div>

            <div class="report-images" aria-live="polite">
                <div class="report-image-card">
                    <div class="report-image-title">Ubicación</div>
                    <div class="report-image-frame">
                        <img id="location-photo" src="" alt="Fotografía de la ubicación" hidden>
                        <div id="location-empty" class="report-image-empty">Seleccioná un ítem para ver su ubicación.</div>
                    </div>
                    <div class="report-image-caption" id="location-caption">Sin ubicación seleccionada</div>
                </div>
                <div class="report-image-card">
                    <div class="report-image-title">Ítem</div>
                    <div class="report-image-frame">
                        <img id="item-photo" src="" alt="Fotografía del ítem" hidden>
                        <div id="item-empty" class="report-image-empty">Seleccioná un ítem para ver su fotografía.</div>
                    </div>
                    <div class="report-image-caption" id="item-caption">Sin ítem seleccionado</div>
                </div>
            </div>

            <div class="report-fields-row">
                <div class="report-field">
                    <label for="type">Tipo de movimiento</label>
                    <select class="report-control" id="type" name="type" required>
                        <option value="alta" @selected(old('type') === 'alta')>Alta (agregar)</option>
                        <option value="baja" @selected(old('type', 'baja') === 'baja')>Baja (descontar)</option>
                    </select>
                    @error('type') <div class="report-error">{{ $message }}</div> @enderror
                </div>
                <div class="report-field">
                    <label for="quantity">Cantidad</label>
                    <input class="report-control" type="number" id="quantity" name="quantity" min="1" max="1000000" step="1" value="{{ old('quantity', 1) }}" required>
                    @error('quantity') <div class="report-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="report-field">
                <label for="reason">Motivo y detalles del movimiento</label>
                <textarea class="report-control" id="reason" name="reason" rows="5" minlength="5" maxlength="3000" required placeholder="Ej.: Sillas deterioradas que ya no pueden utilizarse.">{{ old('reason') }}</textarea>
                @error('reason') <div class="report-error">{{ $message }}</div> @enderror
            </div>

            <div class="report-actions">
                <button type="submit" class="report-btn report-btn-primary">Guardar reporte y actualizar inventario</button>
                <a class="report-btn report-btn-secondary" href="{{ route('reportes.index') }}">Cancelar</a>
            </div>
        </form>
    </section>
</div>

@php
    $photoItems = $items->map(function ($item) {
        $location = $item->location;

        return [
            'id' => (string) $item->id,
            'name' => $item->name,
            'photo' => $item->photo_path ? \Illuminate\Support\Facades\Storage::disk('public')->url($item->photo_path) : null,
            'locationName' => $location?->name ?? 'Sin ubicación',
            'locationPlace' => $location?->place ?? '',
            'locationPhoto' => $location?->photo_path ? \Illuminate\Support\Facades\Storage::disk('public')->url($location->photo_path) : null,
        ];
    })->values()->all();
@endphp

<script>
(function () {
    'use strict';
    const items = {{ \Illuminate\Support\Js::from($photoItems) }};

    const select = document.getElementById('inventory_item_id');
    const byId = Object.fromEntries(items.map(item => [item.id, item]));

    function setPhoto(prefix, url, caption, missing) {
        const image = document.getElementById(prefix + '-photo');
        const empty = document.getElementById(prefix + '-empty');
        document.getElementById(prefix + '-caption').textContent = caption;
        image.hidden = true;
        image.removeAttribute('src');
        empty.textContent = missing;
        empty.hidden = false;
        if (!url) return;
        image.onload = function () { image.hidden = false; empty.hidden = true; };
        image.onerror = function () { image.hidden = true; empty.hidden = false; empty.textContent = 'No se pudo cargar la fotografía.'; };
        image.src = url;
    }

    function update() {
        const item = byId[select.value];
        if (!item) {
            setPhoto('location', null, 'Sin ubicación seleccionada', 'Seleccioná un ítem para ver su ubicación.');
            setPhoto('item', null, 'Sin ítem seleccionado', 'Seleccioná un ítem para ver su fotografía.');
            return;
        }
        const locationCaption = [item.locationName, item.locationPlace].filter(Boolean).join(' · ');
        setPhoto('location', item.locationPhoto, locationCaption, 'Esta ubicación no tiene fotografía.');
        setPhoto('item', item.photo, item.name, 'Este ítem no tiene fotografía.');
    }
    select.addEventListener('change', update);
    update();
})();
</script>
@endsection
