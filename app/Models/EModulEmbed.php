<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EModulEmbed extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'e_modul_id',
        'page_number',
        'title',
        'embed_code',
        'pos_x',
        'pos_y',
        'width',
        'height',
    ];

    protected $casts = [
        'page_number' => 'integer',
        'pos_x' => 'float',
        'pos_y' => 'float',
        'width' => 'float',
        'height' => 'float',
    ];

    /**
     * Get the e-modul that owns the embed.
     */
    public function modul(): BelongsTo
    {
        return $this->belongsTo(EModul::class, 'e_modul_id');
    }
}
