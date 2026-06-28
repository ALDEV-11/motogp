<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'event';

    protected $fillable = [
        'venue_id',
        'nama_event',
        'tanggal',
        'deskripsi',
        'gambar',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class, 'venue_id');
    }

    public function tikets(): HasMany
    {
        return $this->hasMany(Tiket::class, 'event_id');
    }

    /**
     * Cascade soft-delete / restore to related tikets
     */
    protected static function booted()
    {
        static::deleting(function ($event) {
            // If force deleting, force delete related tikets, otherwise soft delete them
            if (method_exists($event, 'isForceDeleting') && $event->isForceDeleting()) {
                $event->tikets()->withTrashed()->get()->each(function ($tiket) {
                    $tiket->forceDelete();
                });
            } else {
                $event->tikets()->get()->each(function ($tiket) {
                    $tiket->delete();
                });
            }
        });

        static::restoring(function ($event) {
            // Restore related tikets that were soft-deleted
            $event->tikets()->withTrashed()->get()->each(function ($tiket) {
                $tiket->restore();
            });
        });
    }
}
