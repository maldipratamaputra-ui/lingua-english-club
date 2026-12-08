<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Announcement;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\QuizResult;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->role === 'guru') {
            $stats = [
                'students' => User::where('role','siswa')->count(),
                'materials' => Material::count(),
                'quizzes' => Quiz::count(),
                'results' => QuizResult::count(),
            ];
            $latestResults = QuizResult::with(['user','quiz'])->latest('completed_at')->take(6)->get();
            $topStudents = $this->leaderboard();
            return view('teacher.dashboard', compact('stats','latestResults','topStudents'));
        }
        $materials = Material::latest()->take(4)->get();
        $quizzes = Quiz::where('is_published',true)->withCount('questions')->latest()->get();
        $completedIds = QuizResult::where('user_id',$user->id)->pluck('quiz_id')->all();
        $pendingQuizzes = $quizzes->whereNotIn('id',$completedIds)->take(4);
        $resultStats = QuizResult::where('user_id',$user->id)->selectRaw('COUNT(*) as total, COALESCE(AVG(score),0) as average')->first();
        $announcements = Announcement::latest()->take(3)->get();
        return view('student.dashboard', compact('materials','pendingQuizzes','resultStats','announcements'));
    }

    private function leaderboard()
    {
        return User::where('role','siswa')
            ->withCount('activities')
            ->withAvg('quizResults', 'score')
            ->withCount('quizResults')
            ->orderByDesc('activities_count')
            ->orderByDesc('quiz_results_avg_score')
            ->take(10)->get();
    }
}
