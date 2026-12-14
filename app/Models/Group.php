<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Group extends Model
{
    /** @use HasFactory<\Database\Factories\GroupFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'school_id',
    ];
    
    public function school(): BelongsTo{
        return $this->belongsTo(School::class);
    }
    public function students(): HasMany{
        return $this->hasMany(Student::class);
    }
}
