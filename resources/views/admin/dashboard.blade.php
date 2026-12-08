@extends('layouts.admin')
@section('title', 'Обзор')
@section('content')
<div class="eyebrow">Воскресенье, {{ now()->format('d.m.Y') }}</div>
<h1 class="heading">Добро пожаловать, {{ $admin->name }} 👋</h1>
<p class="subheading">Вот что происходит в вашем онлайн-кинотеатре.</p>
<div class="stats">
    @foreach($stats as $stat)
    <article class="stat"><div class="stat-head"><span>{{ $stat['label'] }}</span><span class="stat-icon">{{ $stat['icon'] }}</span></div><div class="stat-value">{{ number_format($stat['value'], 0, ',', ' ') }}</div></article>
    @endforeach
</div>
<section class="panel"><h2 class="panel-title">Быстрый доступ</h2><p class="panel-note">Основные разделы панели управления</p><div class="quick-grid"><a class="quick" href="{{ route('admin.films.index') }}"><strong>Каталог фильмов</strong><span>Управление фильмами и карточками</span></a><a class="quick" href="{{ route('admin.categories.index') }}"><strong>Жанры</strong><span>Жанры и структура каталога</span></a><a class="quick" href="{{ route('admin.reviews.index') }}"><strong>Модерация отзывов</strong><span>Проверка комментариев зрителей</span></a></div></section>
@endsection
