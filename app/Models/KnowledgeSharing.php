<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KnowledgeSharing extends Model
{
    use HasFactory;

    protected $table = 'knowledge_sharings'; // Keep this as it matches your migration

    protected $fillable = [
        'employee_id',
        'document_title',
        'document_type',
        'link',
        'date_shared',
    ];

    protected $casts = [
        'date_shared' => 'date',
    ];

    /**
     * Get the employee that owns the knowledge sharing record.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
