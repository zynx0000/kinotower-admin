@extends('layouts.admin')
@section('title','Страны')
@section('content')
<div class="page-head"><div><div class="eyebrow">Справочники</div><h1 class="heading">Страны</h1><p class="subheading">Страны производства в каталоге Kinotower.</p></div><a class="btn" href="{{ route('admin.countries.create') }}">＋ Добавить страну</a></div>
<div class="table-wrap"><table><thead><tr><th>Страна</th><th>Фильмов</th><th>Действия</th></tr></thead><tbody>@forelse($countries as $country)<tr><td><strong>{{ $country->name }}</strong></td><td><span class="badge">{{ $country->films_count }}</span></td><td><div class="actions"><a class="btn secondary small" href="{{ route('admin.countries.edit',$country) }}">Изменить</a><form method="post" action="{{ route('admin.countries.destroy',$country) }}" onsubmit="return confirm('Удалить страну?')">@csrf @method('DELETE')<button class="btn danger small" type="submit">Удалить</button></form></div></td></tr>@empty<tr><td colspan="3" class="muted">Стран пока нет. Добавьте первую запись.</td></tr>@endforelse</tbody></table></div><div class="pagination">{{ $countries->links() }}</div>
@endsection
