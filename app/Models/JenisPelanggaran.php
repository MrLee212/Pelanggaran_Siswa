<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisPelanggaran extends Model
{
    protected $fillable = ['nama', 'poin'];

    public function pelanggarans()
    {
        return $this->hasMany(Pelanggaran::class);
    }
}