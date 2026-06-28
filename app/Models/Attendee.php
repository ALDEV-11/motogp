<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Attendee extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'attendee';

    protected $fillable = [
        'order_detail_id',
        'kode_tiket',
        'barcode_image',
        'status_checkin',
        'waktu_checkin',
    ];

    protected function casts(): array
    {
        return [
            'waktu_checkin' => 'datetime',
        ];
    }

    public function orderDetail(): BelongsTo
    {
        return $this->belongsTo(OrderDetail::class, 'order_detail_id');
    }
}
