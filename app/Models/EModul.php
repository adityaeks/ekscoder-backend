<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class EModul extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'category',
        'file_path',
        'file_size',
        'total_pages',
        'cover_image',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'total_pages' => 'integer',
        'file_size' => 'integer',
    ];

    /**
     * Get the full URL to the PDF file.
     */
    public function getPdfUrlAttribute()
    {
        if (!$this->file_path) return null;
        if (str_starts_with($this->file_path, 'http')) {
            return $this->file_path;
        }
        return asset('storage/' . ltrim($this->file_path, '/'));
    }

    /**
     * Get public share URL pointing to main frontend domain (e.g. ekscoder.com/modul/{slug}).
     */
    public function getPublicShareUrlAttribute(): string
    {
        $frontend = rtrim(config('app.frontend_url', env('FRONTEND_URL', 'https://ekscoder.com')), '/');
        return "{$frontend}/modul/{$this->slug}";
    }

    /**
     * Get internal portal URL for previewing the public route.
     */
    public function getPublicInternalUrlAttribute(): string
    {
        return route('public.e-modul.show', $this->slug);
    }

    /**
     * Format file size for human readability.
     */
    public function getFormattedSizeAttribute()
    {
        $bytes = $this->file_size;
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } elseif ($bytes > 1) {
            return $bytes . ' bytes';
        } elseif ($bytes == 1) {
            return '1 byte';
        } else {
            return '0 bytes';
        }
    }

    /**
     * Check if this e-modul has complete pre-rendered page cache.
     */
    public function hasCache(): bool
    {
        $manifestPath = "emoduls/cache/{$this->id}/manifest.json";
        if (!Storage::disk('public')->exists($manifestPath)) {
            return false;
        }
        $manifest = json_decode(Storage::disk('public')->get($manifestPath), true);
        return !empty($manifest['is_complete']);
    }

    /**
     * Get the chat logs for the e-modul.
     */
    public function chatLogs(): HasMany
    {
        return $this->hasMany(EModulChatLog::class, 'e_modul_id')->latest();
    }

    /**
     * Get the web/iframe embeds for the e-modul.
     */
    public function embeds(): HasMany
    {
        return $this->hasMany(EModulEmbed::class, 'e_modul_id')->orderBy('page_number')->orderBy('id');
    }

    /**
     * Get the cache manifest array if exists.
     */
    public function getCacheManifest(): ?array
    {
        $manifestPath = "emoduls/cache/{$this->id}/manifest.json";
        if (!Storage::disk('public')->exists($manifestPath)) {
            return null;
        }
        return json_decode(Storage::disk('public')->get($manifestPath), true);
    }
}
