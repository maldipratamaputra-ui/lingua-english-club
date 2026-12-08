@extends('layouts.app')
@section('title',$material->title.' | LINGUA')
@section('heading','Detail Materi')
@section('content')<a class="back-link" href="{{ route('student.materials') }}">← Kembali ke materi</a><article class="lesson panel"><span class="tag">{{ $material->category }} · {{ $material->level }}</span><h2>{{ $material->title }}</h2><p class="lesson-summary">{{ $material->summary }}</p><div class="lesson-content">{!! nl2br(e($material->content)) !!}</div><div class="lesson-end"><a class="btn primary" href="{{ route('student.quizzes') }}">Latihan dengan quiz →</a></div></article>@endsection
