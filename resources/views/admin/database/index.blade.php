@extends('layouts.admin')
@section('title', 'База данных')
@section('crumb', 'Структура базы данных')
@section('content')
<div class="eyebrow">Структура проекта</div>
<h1 class="heading">База данных</h1>
<p class="subheading">MySQL · база <strong>{{ $database }}</strong> · {{ $tables->count() }} основных таблиц приложения</p>

<div class="db-legend">
    <span><i class="db-dot"></i> Справочники</span>
    <span><i class="db-dot red"></i> Основные данные</span>
    <span><i class="db-dot gold"></i> Связующая таблица</span>
</div>

<section class="db-map" aria-label="Схема связей таблиц">
    <article class="db-node reference"><div class="db-node-title"><span>genders</span><b>СПРАВОЧНИК</b></div><p>Пол пользователя</p><small>id · name</small></article>
    <div class="db-edge"><span>1 → N</span></div>
    <article class="db-node"><div class="db-node-title"><span>users</span><b>АККАУНТЫ</b></div><p>Пользователи кинотеатра</p><small>gender_id → genders.id</small></article>
    <div class="db-edge"><span>1 → N</span></div>
    <article class="db-node"><div class="db-node-title"><span>reviews</span><b>ОТЗЫВЫ</b></div><p>Комментарии и модерация</p><small>film_id · user_id</small></article>
    <article class="db-node reference"><div class="db-node-title"><span>countries</span><b>СПРАВОЧНИК</b></div><p>Страны производства</p><small>id · name</small></article>
    <div class="db-edge"><span>1 → N</span></div>
    <article class="db-node"><div class="db-node-title"><span>films</span><b>КАТАЛОГ</b></div><p>Фильмы онлайн-кинотеатра</p><small>country_id → countries.id</small></article>
    <div class="db-edge"><span>1 → N</span></div>
    <article class="db-node"><div class="db-node-title"><span>ratings</span><b>ОЦЕНКИ</b></div><p>Оценки фильмов зрителями</p><small>film_id · user_id</small></article>
    <article class="db-node reference"><div class="db-node-title"><span>categories</span><b>ЖАНРЫ</b></div><p>Жанры с возможностью вложенности</p><small>parent_id → categories.id</small></article>
    <div class="db-edge"><span>1 → N</span></div>
    <article class="db-node join"><div class="db-node-title"><span>category_films</span><b>СВЯЗЬ M:N</b></div><p>Соединяет фильмы и жанры</p><small>film_id · category_id</small></article>
    <div class="db-edge"><span>N ← 1</span></div>
    <article class="db-node"><div class="db-node-title"><span>films</span><b>КАТАЛОГ</b></div><p>Один фильм может иметь жанры</p><small>id</small></article>
    <article class="db-node reference"><div class="db-node-title"><span>admins</span><b>ДОСТУП</b></div><p>Вход в панель управления</p><small>email · password</small></article>
</section>

<section class="panel db-list-panel">
    <div class="page-head"><div><h2 class="panel-title">Таблицы и реальные записи</h2><p class="panel-note">Нажми на имя таблицы, чтобы открыть её в админке.</p></div></div>
    <div class="table-wrap"><table><thead><tr><th>Таблица</th><th>Назначение</th><th>Связи</th><th>Столбцы</th><th>Записей</th><th></th></tr></thead><tbody>
    @foreach($tables as $table)
    <tr><td><code class="db-code">{{ $table['name'] }}</code></td><td>{{ $table['description'] }}</td><td class="muted">{{ $table['relations'] }}</td><td><span class="badge">{{ count($table['columns']) }} полей</span></td><td><strong>{{ number_format($table['count'], 0, ',', ' ') }}</strong></td><td><a class="btn small secondary" href="{{ route('admin.database.table', $table['name']) }}">Открыть →</a></td></tr>
    @endforeach
    </tbody></table></div>
</section>

<style>
.db-legend{display:flex;gap:20px;flex-wrap:wrap;margin:24px 0 14px;color:var(--muted);font-size:12px}.db-legend span{display:flex;align-items:center;gap:7px}.db-dot{width:9px;height:9px;border-radius:50%;background:#8e3946;box-shadow:0 0 12px #f0445255}.db-dot.red{background:#f04452}.db-dot.gold{background:#e5b76c}.db-map{display:grid;grid-template-columns:minmax(150px,1fr) 58px minmax(150px,1fr) 58px minmax(150px,1fr);gap:13px;align-items:center;padding:20px;border:1px solid #38282b;border-radius:15px;background:radial-gradient(ellipse at 50% 0%,#38191e88,transparent 60%),#151213;box-shadow:var(--shadow);overflow:auto}.db-node{min-width:150px;padding:15px;border:1px solid #63313a;border-radius:12px;background:linear-gradient(145deg,#26191c,#171314);box-shadow:0 10px 24px #0005,inset 0 1px #ffffff0b;transition:.2s}.db-node:hover{transform:translateY(-3px);border-color:#e14b5b;box-shadow:0 14px 26px #0008,0 0 20px #e14b5b22}.db-node.reference{border-color:#51404a}.db-node.join{border-color:#806239;background:linear-gradient(145deg,#2a2118,#171513)}.db-node-title{display:flex;justify-content:space-between;gap:7px;align-items:center}.db-node-title span{font:700 15px Manrope,sans-serif;color:#ff7781}.reference .db-node-title span{color:#d9c6ff}.join .db-node-title span{color:#f0c77e}.db-node-title b{font-size:8px;letter-spacing:.7px;color:#a99a9c}.db-node p{font-size:12px;margin:11px 0 8px;color:#e2d9da}.db-node small{font:10px ui-monospace,monospace;color:#ae9fa1}.db-edge{min-width:48px;text-align:center;color:#ff8a93;font-size:10px;white-space:nowrap}.db-edge:before{content:'';display:block;height:1px;background:linear-gradient(90deg,#72404a,#ef5c69,#72404a);margin:0 0 6px}.db-edge span{display:inline-block;padding:3px 6px;border:1px solid #57323a;border-radius:20px;background:#211719}.db-list-panel{margin-top:20px}.db-code{padding:4px 7px;border:1px solid #533039;border-radius:6px;color:#ff9aa1;background:#24171a;font-size:12px}.db-list-panel table{min-width:940px}
</style>
@endsection
