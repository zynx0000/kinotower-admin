@extends('layouts.admin')
@section('title','Жанры')
@section('content')
<div class="page-head"><div><div class="eyebrow">Справочники</div><h1 class="heading">Жанры</h1><p class="subheading">Жанры и категории каталога фильмов.</p></div><a class="btn" href="{{ route('admin.categories.create') }}">＋ Добавить жанр</a></div>
<div class="table-wrap"><table><thead><tr><th>Название</th><th>Родительский жанр</th><th>Фильмов</th><th>Действия</th></tr></thead><tbody>@forelse($categories as $category)<tr><td><strong>{{ $category->name }}</strong></td><td>{{ $category->parent?->name ?? '—' }}</td><td><span class="badge">{{ $category->films_count }}</span></td><td><div class="actions"><a class="btn secondary small" href="{{ route('admin.categories.edit',$category) }}">Изменить</a><form method="post" action="{{ route('admin.categories.destroy',$category) }}" onsubmit="return confirm('Удалить жанр?')">@csrf @method('DELETE')<button class="btn danger small">Удалить</button></form></div></td></tr>@empty<tr><td colspan="4" class="muted">Жанров пока нет.</td></tr>@endforelse</tbody></table></div><div class="pagination">{{ $categories->links() }}</div>
@endsection
