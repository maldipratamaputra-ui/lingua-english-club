<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Question;
use App\Models\QuizResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuizController extends Controller
{
    public function index()
    {
        $quizzes = Quiz::where('is_published',true)->withCount('questions')->latest()->get();
        $results = QuizResult::where('user_id',auth()->id())->get()->keyBy('quiz_id');
        return view('quizzes.index', compact('quizzes','results'));
    }
    public function show(Quiz $quiz)
    {
        abort_unless($quiz->is_published,404);
        $existing = QuizResult::where('user_id',auth()->id())->where('quiz_id',$quiz->id)->first();
        if ($existing) return redirect()->route('student.results')->with('success','Kamu sudah mengerjakan quiz ini.');
        $quiz->load('questions');
        return view('quizzes.show', compact('quiz'));
    }
    public function submit(Request $request, Quiz $quiz)
    {
        abort_unless($quiz->is_published,404);
        abort_if(QuizResult::where('user_id',auth()->id())->where('quiz_id',$quiz->id)->exists(), 403, 'Quiz ini sudah pernah dikerjakan.');
        $quiz->load('questions');
        abort_if($quiz->questions->isEmpty(), 422, 'Quiz belum memiliki soal.');
        $data = $request->validate(['answers'=>'required|array','answers.*'=>'required|in:A,B,C,D']);
        $correct = 0;
        foreach ($quiz->questions as $question) {
            if (($data['answers'][$question->id] ?? null) === $question->correct_answer) $correct++;
        }
        $total = $quiz->questions->count();
        $score = (int) round(($correct / $total) * 100);
        $result = DB::transaction(fn () => QuizResult::create([
            'user_id'=>auth()->id(),'quiz_id'=>$quiz->id,'score'=>$score,
            'correct_count'=>$correct,'total_questions'=>$total,'completed_at'=>now(),
        ]));
        return redirect()->route('student.results')->with('success',"Quiz selesai! Nilai kamu {$score} ({$correct}/{$total} benar).");
    }
    public function manage()
    {
        $quizzes = Quiz::withCount('questions')->latest()->get();
        return view('teacher.quizzes', compact('quizzes'));
    }
    public function store(Request $request)
    {
        $data = $request->validate(['title'=>'required|string|max:180','description'=>'nullable|string|max:1000','duration'=>'required|integer|min:1|max:240','is_published'=>'nullable|boolean']);
        $data['created_by'] = $request->user()->id;
        $data['is_published'] = $request->boolean('is_published');
        $quiz = Quiz::create($data);
        return redirect()->route('teacher.quizzes')->with('success','Quiz dibuat. Sekarang tambahkan soal ke quiz tersebut.');
    }
    public function storeQuestion(Request $request, Quiz $quiz)
    {
        $data = $request->validate(['question'=>'required|string|max:2000','option_a'=>'required|string|max:500','option_b'=>'required|string|max:500','option_c'=>'required|string|max:500','option_d'=>'required|string|max:500','correct_answer'=>'required|in:A,B,C,D']);
        $quiz->questions()->create($data);
        return back()->with('success','Soal berhasil ditambahkan.');
    }
    public function destroy(Quiz $quiz) { $quiz->delete(); return back()->with('success','Quiz dan seluruh soalnya berhasil dihapus.'); }
}
