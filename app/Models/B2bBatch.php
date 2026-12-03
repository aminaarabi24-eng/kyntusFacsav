<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class B2bBatch extends Model
{
    protected $fillable = [
        'tecno_name', 'cloture_name', 'metrage_name', 'nb_lines', 'status',
        'projet_name', 't13_name', 'total_facture', 'societe',
    ];

    public function lines(): HasMany
    {
        return $this->hasMany(B2bLine::class);
    }

    public function hasFacture(): bool
    {
        return $this->status === 'facture';
    }
}