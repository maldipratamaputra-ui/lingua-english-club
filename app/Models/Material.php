<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $fillable = ['title','category','level','summary','content','created_by'];
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
}
