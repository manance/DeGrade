<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    /** @use HasFactory<\Database\Factories\StudentFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'school_id',
        'group_id'
    ];

    public function grades(): HasMany{
        return $this->hasMany(Grade::class);
    }
    public function school(): BelongsTo{
        return $this->belongsTo(School::class);
    }
    public function group(): BelongsTo{
        return $this->belongsTo(Group::class);
    }
    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }
}
