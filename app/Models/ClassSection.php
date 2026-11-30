<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
class ClassSection extends Model
{
    protected $fillable = ['name', 'grade_level', 'school_year', 'adviser_id'];
    public function enrollments(): HasMany { return $this->hasMany(Enrollment::class); }
    public function students(): BelongsToMany { return $this->belongsToMany(Student::class, 'enrollments')->withPivot('school_year')->withTimestamps(); }
    public function teachingAssignments(): HasMany { return $this->hasMany(TeachingAssignment::class); }
}
