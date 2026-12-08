@extends('layouts.app')
@section('title','Materi | LINGUA')
@section('heading','Materi Bahasa Inggris')
@section('content')<div class="page-intro"><p>Pelajari materi kelas XI dan tingkatkan kemampuan Bahasa Inggrismu.</p></div><div class="cards-grid">@forelse($materials as $material)<a class="content-card material-card" href="{{ route('student.materials.show',$material) }}"><span class="tag">{{ $material->category }}</span><h3>{{ $material->title }}</h3><p>{{ $material->summary }}</p><div class="card-bottom"><small>{{ $material->level }}</small><b>Buka materi →</b></div></a>@empty<div class="empty-state">Belum ada materi.</div>@endforelse</div>@endsection
