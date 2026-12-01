<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class B2bSavBatch extends Model
{
    protected $table = 'b2b_sav_batches';

    protected $fillable = [
        'intervention_name',
        'validation_name',
        'file_name',
        'file_path',
        'lignes',
        'total',
    ];

    protected function casts(): array
    {
        return [
            'lignes' => 'integer',
            'total'  => 'float',
        ];
    }

    public function fileExists(): bool
    {
        return $this->file_path && Storage::disk('local')->exists($this->file_path);
    }
}