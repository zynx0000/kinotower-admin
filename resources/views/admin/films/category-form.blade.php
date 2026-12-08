@extends('layouts.admin')
@section('title','Добавить жанр фильму')
@section('content')
<div class="page-head"><div><div class="eyebrow">{{ $film->name }} / Жанры</div><h1 class="heading">Добавить жанр</h1><p class="subheading">Выберите жанр для этого фильма.</p></div><a class="btn secondary" href="{{ route('admin.films.categories.index',$film) }}">← К жанрам</a></div>
<form class="form-card" method="post" action="{{ route('admin.films.categories.store',$film) }}">@csrf<div class="field"><label for="category_id">Жанр</label><select class="input" name="category_id" id="category_id" required><option value="">Выберите жанр</option>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select>@error('category_id')<span class="muted">{{ $message }}</span>@enderror</div><div class="actions" style="margin-top:20px"><button class="btn" @disabled($categories->isEmpty())>Привязать жанр</button></div></form>
@endsection
