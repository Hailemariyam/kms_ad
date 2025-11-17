<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appeal extends Model
{
    use HasFactory;

    protected $fillable = [
        'tracking_code',
        'employee_code',
        'employee_name',
        'employee_email',
        'current_department',
        'current_position',
        'appeal_title',
        'appeal_description',
        'status',
        'admin_response',
        'reviewed_by',
        'reviewed_at'
    ];

    protected $casts = [
        'reviewed_at' => 'datetime'
    ];

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_code', 'employee_code');
    }

    // Accessor for formatted status
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'በመጠባበቅ ላይ',
            'approved' => 'ጸድቋል',
            'rejected' => 'ውድቅ ሆኗል',
            default => $this->status
        };
    }
}
