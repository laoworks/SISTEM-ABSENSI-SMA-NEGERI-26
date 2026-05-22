<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absensi extends Model
{
    protected $table = 'absensi';

    protected $fillable = [
        'user_id',
        'tanggal',
        'waktu_masuk',
        'waktu_pulang',
        'foto_masuk',
        'foto_pulang',
        'status_masuk',
        'status_pulang',
        'ip_address',
        'user_agent'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'waktu_masuk' => 'datetime',
        'waktu_pulang' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Accessor untuk format waktu pulang yang aman
    public function getWaktuPulangFormattedAttribute()
    {
        if ($this->waktu_pulang) {
            return $this->waktu_pulang->format('H:i:s');
        }
        return '-';
    }

    // Accessor untuk format waktu masuk
    public function getWaktuMasukFormattedAttribute()
    {
        if ($this->waktu_masuk) {
            return $this->waktu_masuk->format('H:i:s');
        }
        return '-';
    }
}
