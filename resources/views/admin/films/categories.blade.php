@extends('layouts.admin')
@section('title','Жанры фильма')
@section('content')
<div class="page-head"><div><div class="eyebrow"><a href="{{ route('admin.films.show',$film) }}">{{ $film->name }}</a> / Жанры</div><h1 class="heading">Жанры фильма</h1><p class="subheading">Список жанров, связанных с этим фильмом.</p></div><div class="actions"><a class="btn" href="{{ route('admin.films.categories.create',$film) }}">＋ Добавить жанр</a><a class="btn secondary" href="{{ route('admin.films.show',$film) }}">← К фильму</a></div></div>
<div class="table-wrap"><table><thead><tr><th>Жанр</th><th>Действие</th></tr></thead><tbody>@forelse($film->categories as $category)<tr><td><strong>{{ $category->name }}</strong></td><td><form method="post" action="{{ route('admin.films.categories.destroy',[$film,$category]) }}" onsubmit="return confirm('Убрать жанр у фильма?')">@csrf @method('DELETE')<button class="btn danger small">Убрать</button></form></td></tr>@empty<tr><td colspan="2" class="muted">У фильма ещё нет жанров.</td></tr>@endforelse</tbody></table></div>
@endsection
