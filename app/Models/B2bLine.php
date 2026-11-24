<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class B2bLine extends Model
{
    protected $fillable = [
        'b2b_batch_id', 'eps', 'code_partenaire', 'ref_partenaire', 'code_postal',
        'departement', 'date_rv', 'etat', 'pto_installed', 'cat_racc', 'long_tir',
        'typologie_rdv', 'code_cloture', 'needs_metrage',
        'vt', 'projet', 't13',
        'installation', 'devis', 'materiel', 'support', 'pose_eqpt',
        'install_unique', 'racc_ko', 'previsite', 'total',
    ];

    protected $casts = [
        'date_rv'       => 'datetime',
        'long_tir'      => 'decimal:2',
        'needs_metrage' => 'boolean',
        'vt'            => 'boolean',
        'projet'        => 'boolean',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(B2bBatch::class, 'b2b_batch_id');
    }
}