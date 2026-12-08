@extends('layouts.app')
@section('title','Nilai Saya | LINGUA')
@section('heading','Hasil Quiz')
@section('content')<section class="panel"><div class="section-head compact"><div><span class="eyebrow">YOUR RESULTS</span><h2>Riwayat nilai</h2></div></div><div class="table-wrap"><table><thead><tr><th>Quiz</th><th>Nilai</th><th>Jawaban benar</th><th>Tanggal</th></tr></thead><tbody>@forelse($results as $result)<tr><td><b>{{ $result->quiz->title }}</b></td><td><span class="score-pill">{{ $result->score }}</span></td><td>{{ $result->correct_count }}/{{ $result->total_questions }}</td><td>{{ $result->completed_at->format('d M Y, H:i') }}</td></tr>@empty<tr><td colspan="4" class="empty-cell">Belum ada quiz yang dikerjakan.</td></tr>@endforelse</tbody></table></div></section>@endsection
