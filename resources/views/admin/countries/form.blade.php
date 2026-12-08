@extends('layouts.admin')
@section('title',$country->exists?'Изменить страну':'Новая страна')
@section('content')
<div class="page-head"><div><div class="eyebrow">Справочники / Страны</div><h1 class="heading">{{ $country->exists?'Изменить страну':'Новая страна' }}</h1><p class="subheading">Укажите название страны.</p></div><a class="btn secondary" href="{{ route('admin.countries.index') }}">← К списку</a></div>
<form class="form-card" method="post" action="{{ $country->exists?route('admin.countries.update',$country):route('admin.countries.store') }}">@csrf @if($country->exists)@method('PUT')@endif<div class="form-grid"><div class="field full"><label for="name">Название</label><input class="input" id="name" name="name" maxlength="50" value="{{ old('name',$country->name) }}" required>@error('name')<span class="muted">{{ $message }}</span>@enderror</div></div><div class="actions" style="margin-top:20px"><button class="btn">Сохранить</button><a class="btn secondary" href="{{ route('admin.countries.index') }}">Отмена</a></div></form>
@endsection
