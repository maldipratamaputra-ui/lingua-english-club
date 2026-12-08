@extends('layouts.app')
@section('title','Pengumuman | LINGUA')
@section('heading','Pengumuman')
@section('content')<div class="stack-list">@forelse($announcements as $announcement)<article class="panel announcement-card"><small class="eyebrow">{{ $announcement->created_at->format('d F Y') }}</small><h2>{{ $announcement->title }}</h2><p>{{ $announcement->body }}</p></article>@empty<div class="empty-state">Belum ada pengumuman.</div>@endforelse</div>@endsection
