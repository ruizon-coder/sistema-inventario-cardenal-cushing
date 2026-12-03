@extends('layouts.college')
@section('title','Usuarios')
@section('content')
<div class="card p-4">
<div class="mb-3">
<a class="btn btn-primary" href="{{route('usuarios.create')}}">+ Nuevo usuario</a>
</div>
<div class="table-responsive">
<table class="table">
<thead>
<tr>
<th>Nombre</th>
<th>CI</th>
<th>Rol</th>
<th>Estado</th>
<th>Acciones</th>
</tr>
</thead>
<tbody>
@forelse($rows as $row)
<tr>
<td>{{$row->name}}</td>
<td>{{$row->ci}}</td>
<td>{{$row->role}}</td>
<td>{{$row->active?'Activo':'Inactivo'}}</td>
<td>
<a class="btn btn-sm btn-outline-primary" href="{{route('usuarios.edit',$row)}}">Editar</a>
<form class="d-inline" method="POST" action="{{route('usuarios.destroy',$row)}}" onsubmit="return confirm('¿Eliminar usuario?')">
@csrf 
@method('DELETE')
<button class="btn btn-sm btn-outline-danger">Eliminar</button>
</form>
</td>
</tr>
@empty<tr>
<td colspan="5">Sin usuarios.</td>
</tr>
@endforelse
</tbody>
</table>
</div>{{$rows->links('pagination::bootstrap-5')}}</div>
@endsection
