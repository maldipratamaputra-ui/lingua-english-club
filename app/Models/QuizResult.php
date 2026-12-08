<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizResult extends Model
{
    const UPDATED_AT = null;
    protected $fillable = ['user_id','quiz_id','score','correct_count','total_questions','completed_at'];
    protected function casts(): array { return ['completed_at' => 'datetime']; }
    public function user() { return $this->belongsTo(User::class); }
    public function quiz() { return $this->belongsTo(Quiz::class); }
}
