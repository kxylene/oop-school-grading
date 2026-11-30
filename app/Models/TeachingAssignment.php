<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class TeachingAssignment extends Model
{
    protected $fillable = ['class_section_id', 'subject_id', 'teacher_id'];
    public function classSection(): BelongsTo { return $this->belongsTo(ClassSection::class); }
    public function subject(): BelongsTo { return $this->belongsTo(Subject::class); }
    public function teacher(): BelongsTo { return $this->belongsTo(User::class, 'teacher_id'); }
    public function assessments(): HasMany { return $this->hasMany(Assessment::class); }
}
