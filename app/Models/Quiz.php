<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $fillable = ['title','description','duration','is_published','created_by'];
    protected function casts(): array { return ['is_published' => 'boolean']; }
    public function questions() { return $this->hasMany(Question::class); }
    public function results() { return $this->hasMany(QuizResult::class); }
}
