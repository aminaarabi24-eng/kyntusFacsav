<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Facture extends Model
{
    protected $fillable = [
        'mode',
        'file_name',
        'file_path',
        'file_size',
        'rows_count',
        'total_kyntus',
        'total_tisseo',
        'source_file',
        'sav_file',
        'third_file',
        'username',
    ];

    protected $casts = [
        'file_size'    => 'integer',
        'rows_count'   => 'integer',
        'total_kyntus' => 'decimal:2',
        'total_tisseo' => 'decimal:2',
    ];

    /**
     * Le fichier archivé existe-t-il encore sur le disque ?
     */
    public function fileExists(): bool
    {
        return !empty($this->file_path)
            && Storage::disk('local')->exists($this->file_path);
    }

    /**
     * Libellé du type de facture (kyntus | tisseo | both).
     */
    public function getModeLabelAttribute(): string
    {
        return match ($this->mode) {
            'kyntus' => 'Kyntus',
            'tisseo' => 'Tisseo',
            'both'   => 'ZIP (Kyntus + Tisseo)',
            default  => ucfirst((string) $this->mode),
        };
    }

    /**
     * Taille lisible (Ko / Mo).
     */
    public function getSizeLabelAttribute(): string
    {
        $size = (int) $this->file_size;

        return $size < 1048576
            ? number_format($size / 1024, 0, ',', ' ') . ' Ko'
            : number_format($size / 1048576, 1, ',', ' ') . ' Mo';
    }
}