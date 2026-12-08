@extends('layouts.app')
@section('title','Feedback Guru | LINGUA')
@section('heading','Feedback dari Guru')
@section('content')<div class="page-intro"><p>Catatan dan masukan dari guru untuk membantu perkembangan belajarmu.</p></div><div class="stack-list">@forelse($feedbacks as $feedback)<article class="panel feedback-card"><div class="feedback-meta"><b>{{ $feedback->teacher->name }}</b><small>{{ $feedback->created_at->format('d M Y, H:i') }}</small></div><p>{{ $feedback->message }}</p></article>@empty<div class="empty-state">Belum ada feedback dari guru.</div>@endforelse</div>@endsection
