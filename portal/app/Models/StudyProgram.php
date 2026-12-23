<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'level', 'description'])]
class StudyProgram extends Model
{
    public function researchers(): HasMany
    {
        return $this->hasMany(Researcher::class);
    }
}
