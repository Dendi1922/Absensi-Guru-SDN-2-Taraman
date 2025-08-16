<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Absensi extends Model
{
    use HasFactory;

    protected $table = 'absensi';

    protected $fillable = [
        'user_id',
        'jenis',         // hadir, izin, atau sakit
        'tipe_absen',    // masuk/pulang (jika hadir)
        'alasan',        // alasan jika izin
        'surat_sakit',   // file surat jika sakit
        'tanggal',
        'jam',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getFormattedTanggalAttribute()
    {
        return Carbon::parse($this->tanggal)->format('d-m-Y');
    }

    public function getFormattedJamAttribute()
    {
        return substr($this->jam, 0, 5);
    }
}
