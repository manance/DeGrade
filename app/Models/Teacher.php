<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Teacher extends Model
{
    /** @use HasFactory<\Database\Factories\TeacherFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'school_id',
    ];
    
    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }
    public function school(): BelongsTo{
        return $this->belongsTo(School::class);
    }
    public function groups(): BelongsTo{
        return $this->belongsTo(Group::class);
    }
    public function grades(): HasMany{
        return $this->hasMany(Grade::class);
    }
}
