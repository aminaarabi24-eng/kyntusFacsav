<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExportBatch extends Model
{
    protected $fillable = [
        'type', 'societe', 'original_filename', 'stored_path', 'row_count',
        'total', 'total_brut', 'imported_by',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'total_brut' => 'decimal:2',
    ];

    public function rows(): HasMany
    {
        return $this->hasMany(ExportRow::class, 'export_batch_id');
    }
}