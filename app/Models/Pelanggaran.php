<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggaran extends Model
{
    protected $fillable = ['siswa_id', 'jenis_pelanggaran_id', 'nama_pelanggaran', 'poin', 'tanggal', 'keterangan'];

    protected $casts = ['tanggal' => 'date'];

    public function getLabelPelanggaranAttribute(): string
    {
        return $this->nama_pelanggaran ?: ($this->jenisPelanggaran?->nama ?? '-');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function jenisPelanggaran()
    {
        return $this->belongsTo(JenisPelanggaran::class);
    }
}