<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Grade extends Model
{
    protected $fillable = ['assessment_id', 'student_id', 'score', 'remarks', 'entered_by'];
    public function assessment(): BelongsTo { return $this->belongsTo(Assessment::class); }
    public function student(): BelongsTo { return $this->belongsTo(Student::class); }
}
