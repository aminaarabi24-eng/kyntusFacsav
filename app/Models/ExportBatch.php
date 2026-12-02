<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExportBatch extends Model
{
    protected $fillable = [
        'societe',
        'type',
        'original_filename',
        'stored_path',
        'row_count',
        'total',
        'total_brut',
        'materiel',
        'cq',
        'mt_facture',
        'period_totals',
        'imported_by',
    ];

    protected $casts = [
        'row_count' => 'integer',
        'total' => 'decimal:2',
        'total_brut' => 'decimal:2',
        'materiel' => 'decimal:2',
        'cq' => 'decimal:2',
        'mt_facture' => 'decimal:2',
        'period_totals' => 'array',
    ];

    public function rows(): HasMany
    {
        return $this->hasMany(
            ExportRow::class,
            'export_batch_id'
        );
    }
}
