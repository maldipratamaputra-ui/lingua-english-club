<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Feedback;
use App\Models\QuizResult;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function results() { $results = QuizResult::with('quiz')->where('user_id',auth()->id())->latest('completed_at')->get(); return view('student.results',compact('results')); }
    public function feedback() { $feedbacks = Feedback::with('teacher')->where('student_id',auth()->id())->latest()->get(); return view('student.feedback',compact('feedbacks')); }
    public function achievements()
    {
        $stats = QuizResult::where('user_id',auth()->id())->selectRaw('COUNT(*) as total, COALESCE(AVG(score),0) as average, COALESCE(MAX(score),0) as highest')->first();
        $rank = QuizResult::select('user_id')->groupBy('user_id')->havingRaw('AVG(score) > ?', [$stats->average])->get()->count() + 1;
        $topStudents = UserHelper::leaderboard();
        return view('student.achievements',compact('stats','rank','topStudents'));
    }
    public function announcements() { $announcements = Announcement::latest()->get(); return view('announcements.index',compact('announcements')); }
}

class UserHelper
{
    public static function leaderboard()
    {
        return \App\Models\User::where('role','siswa')->withCount('activities')->withAvg('quizResults','score')->withCount('quizResults')->orderByDesc('activities_count')->orderByDesc('quiz_results_avg_score')->take(10)->get();
    }
}
