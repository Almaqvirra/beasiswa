<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class pendaftaran extends Model
{
    use SoftDeletes;

    protected $table = '_pendaftaran';

    protected $fillable = [
        'user_id',
        'beasiswa_id',
        'nama_lengkap',
        'email',
        'no_hp',
        'alamat',
        'tanggal_lahir',
        'jenis_kelamin',
        'sekolah_asal',
        'nilai_rata_rata',
        'prestasi',
        'alasan',
        'foto',
        'status'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'nilai_rata_rata' => 'decimal:2'
    ];

    protected $dates = ['deleted_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function beasiswa()
    {
        return $this->belongsTo(beasiswa::class, 'beasiswa_id');
    }
}
