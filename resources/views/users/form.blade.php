@extends('layouts.college')
@section('title',$row->exists?'Editar usuario':'Nuevo usuario')
@section('content')
<div class="card p-4">
<form method="POST" action="{{$row->exists?route('usuarios.update',$row):route('usuarios.store')}}">
@csrf 
@if($row->exists)
@method('PUT')
@endif
<label class="form-label">Nombre completo</label>
<input name="name" class="form-control mb-3" required value="{{old('name',$row->name)}}">
<label class="form-label">Carnet de identidad</label>
<input name="ci" class="form-control mb-3" required value="{{old('ci',$row->ci)}}">
<label class="form-label">Rol</label>
<select name="role" class="form-select mb-3">
<option value="usuario" @selected(old('role',$row->role)==='usuario')>Usuario</option>
<option value="master" @selected(old('role',$row->role)==='master')>Master</option>
</select>
<label class="form-label">Estado</label>
<select name="active" class="form-select mb-3">
<option value="1" @selected(old('active',$row->active??true)==1)>Activo</option>
<option value="0" @selected(old('active',$row->active??true)==0)>Inactivo</option>
</select>
<label class="form-label">Contraseña {{$row->exists?'(dejar vacía para mantener)':''}}</label>
<input type="password" name="password" class="form-control mb-3" {{$row->exists?'':'required'}} minlength="4">
<label class="form-label">Confirmar contraseña</label>
<input type="password" name="password_confirmation" class="form-control mb-3" {{$row->exists?'':'required'}}>
<button class="btn btn-primary">Guardar</button>
<a class="btn btn-light" href="{{route('usuarios.index')}}">Cancelar</a>
</form>
</div>
@endsection
