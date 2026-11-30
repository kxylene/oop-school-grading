<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Student extends Model
{
    protected $fillable = ['student_number', 'first_name', 'last_name', 'email', 'grade_level', 'status'];
    public function getFullNameAttribute(): string { return $this->first_name.' '.$this->last_name; }
    public function enrollments(): HasMany { return $this->hasMany(Enrollment::class); }
    public function grades(): HasMany { return $this->hasMany(Grade::class); }
    public function classSections(): BelongsToMany { return $this->belongsToMany(ClassSection::class, 'enrollments')->withPivot('school_year')->withTimestamps(); }
}
