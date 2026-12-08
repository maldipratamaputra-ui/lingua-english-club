<?php

namespace App\Http\Middleware;

use App\Models\Activity;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
class TrackStudentActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        if ($request->user()?->role === 'siswa' && $request->isMethod('GET')) {
            Activity::create([
                'user_id' => $request->user()->id,
                'action' => 'Membuka halaman',
                'page' => '/'.$request->path(),
                'created_at' => now(),
            ]);
        }
        return $response;
    }
}
