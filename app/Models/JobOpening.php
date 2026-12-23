<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobOpening extends Model
{
    protected $fillable = ['title', 'department', 'vacancy', 'experience', 'status'];

    public function candidates()
    {
        return $this->hasMany(Candidate::class);
    }
}