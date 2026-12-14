<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Grade extends Model
{
    /** @use HasFactory<\Database\Factories\GradeFactory> */
    use HasFactory;

    protected $fillable = [
        'student_id',
        'subject_id',
        'grade',
        'teacher_id',
    ];

    /** Atļautās vērtības: 1–10 un "n" (kavējums). */
    public static function values(): array
    {
        return [...array_map('strval', range(1, 10)), 'n'];
    }

    public function isAbsence(): bool
    {
        return $this->grade === 'n';
    }

    /** Vidējā atzīme (kavējumi netiek ņemti vērā). */
    public static function average(iterable $grades): ?float
    {
        $numbers = collect($grades)
            ->reject(fn (self $g) => $g->isAbsence())
            ->map(fn (self $g) => (int) $g->grade);

        return $numbers->isEmpty() ? null : round($numbers->avg(), 2);
    }

    public static function absences(iterable $grades): int
    {
        return collect($grades)->filter(fn (self $g) => $g->isAbsence())->count();
    }

    public function student(): BelongsTo{
        return $this->belongsTo(Student::class);
    }
    public function subject(): BelongsTo{
        return $this->belongsTo(Subject::class);
    }
    public function teacher(): BelongsTo{
        return $this->belongsTo(Teacher::class);
    }
}
