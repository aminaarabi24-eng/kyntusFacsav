<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExportRow extends Model
{
    protected $fillable = ['export_batch_id', 'row_number', 'data'];

    protected $casts = ['data' => 'array'];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(ExportBatch::class, 'export_batch_id');
    }
}
