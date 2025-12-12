<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class beasiswa extends Model
{
    use SoftDeletes;

    protected $table = 'beasiswa';
    protected $fillable = ['nama', 'deskripsi'];
    protected $dates = ['deleted_at'];

    public function pendaftarans()
    {
        return $this->hasMany(pendaftaran::class, 'beasiswa_id');
    }
}
