<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Assessment extends Model
{
    protected $fillable = ['teaching_assignment_id', 'title', 'type', 'component', 'quarter', 'max_score', 'weight', 'assessed_at', 'status', 'created_by'];
    protected function casts(): array { return ['assessed_at' => 'date', 'max_score' => 'decimal:2', 'weight' => 'decimal:2', 'quarter' => 'integer']; }
    public function teachingAssignment(): BelongsTo { return $this->belongsTo(TeachingAssignment::class); }
    public function grades(): HasMany { return $this->hasMany(Grade::class); }
}
