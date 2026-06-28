<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Venue extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'venue';

    protected $fillable = [
        'nama_venue',
        'alamat',
        'kapasitas',
    ];

    public function events(): HasMany
    {
        return $this->hasMany(Event::class, 'venue_id');
    }

    /**
     * Cascade soft-delete / restore to related events
     */
    protected static function booted()
    {
        static::deleting(function ($venue) {
            if (method_exists($venue, 'isForceDeleting') && $venue->isForceDeleting()) {
                $venue->events()->withTrashed()->get()->each(function ($event) {
                    $event->forceDelete();
                });
            } else {
                $venue->events()->get()->each(function ($event) {
                    $event->delete();
                });
            }
        });

        static::restoring(function ($venue) {
            $venue->events()->withTrashed()->get()->each(function ($event) {
                $event->restore();
            });
        });
    }
}
