<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class AuditLog extends Model
{
    protected $fillable = ['user_id', 'action', 'record_type', 'record_id', 'details'];
    protected function casts(): array { return ['details' => 'array']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
