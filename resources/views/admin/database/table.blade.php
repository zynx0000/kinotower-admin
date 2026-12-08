@extends('layouts.admin')
@section('title', 'Таблица ' . $table)
@section('crumb')<a href="{{ route('admin.database.index') }}">База данных</a>　/　{{ $table }}@endsection
@section('content')
<div class="eyebrow">Таблица базы данных</div>
<div class="page-head"><div><h1 class="heading"><code class="db-code">{{ $table }}</code></h1><p class="subheading">Всего записей: {{ number_format($total, 0, ',', ' ') }} · показано не более 100</p></div><a class="btn secondary" href="{{ route('admin.database.index') }}">← Все таблицы</a></div>
<section class="panel"><div class="table-wrap"><table><thead><tr>@foreach($columns as $column)<th>{{ $column }}</th>@endforeach</tr></thead><tbody>
@forelse($rows as $row)<tr>@foreach($columns as $column)<td>{{ is_null($row->$column) ? '—' : \Illuminate\Support\Str::limit((string) $row->$column, 140) }}</td>@endforeach</tr>@empty<tr><td colspan="{{ count($columns) }}" class="muted">В этой таблице пока нет записей.</td></tr>@endforelse
</tbody></table></div></section>
<style>.db-code{padding:5px 9px;border:1px solid #63313a;border-radius:7px;color:#ff9aa1;background:#24171a;font:700 23px Manrope,sans-serif}.table-wrap{max-height:68vh;overflow:auto}.table-wrap thead{position:sticky;top:0;z-index:1}</style>
@endsection
