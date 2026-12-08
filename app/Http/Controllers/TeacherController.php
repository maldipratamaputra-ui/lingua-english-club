<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Announcement;
use App\Models\Feedback;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\QuizResult;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TeacherController extends Controller
{
    public function results() { $results = QuizResult::with(['user','quiz'])->latest('completed_at')->get(); return view('teacher.results',compact('results')); }
    public function progress()
    {
        $students = User::where('role','siswa')->withCount('activities')->withMax('activities','created_at')->withAvg('quizResults','score')->withCount('quizResults')->orderByDesc('activities_count')->get();
        $topStudents = $students->take(10);
        return view('teacher.progress',compact('students','topStudents'));
    }
    public function feedbackIndex() { $students = User::where('role','siswa')->orderBy('name')->get(); $feedbacks = Feedback::with(['student','teacher'])->latest()->get(); return view('teacher.feedback',compact('students','feedbacks')); }
    public function feedbackStore(Request $request)
    {
        $data = $request->validate(['student_id'=>'required|exists:users,id','message'=>'required|string|max:2000']);
        abort_unless(User::where('id',$data['student_id'])->where('role','siswa')->exists(),422);
        Feedback::create(['student_id'=>$data['student_id'],'teacher_id'=>$request->user()->id,'message'=>$data['message']]);
        return back()->with('success','Feedback berhasil dikirim ke siswa.');
    }
    public function announcementsStore(Request $request)
    {
        $data = $request->validate(['title'=>'required|string|max:180','body'=>'required|string|max:5000']);
        Announcement::create([...$data,'created_by'=>$request->user()->id]);
        return back()->with('success','Pengumuman berhasil diterbitkan.');
    }
    public function admin()
    {
        $stats = ['students'=>User::where('role','siswa')->count(),'materials'=>Material::count(),'quizzes'=>Quiz::count(),'announcements'=>Announcement::count(),'results'=>QuizResult::count()];
        return view('teacher.admin',compact('stats'));
    }
}
