<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HelpdeskPelaporan extends Model
{
    //
    use SoftDeletes;
    protected $table = 'helpdesk_pelaporan';
    //
    protected $fillable = [
        'kode_tiket',
        'staff_id',
        'judul',
        'deskripsi',
        'kategori',
        'lokasi',
        'prioritas',
        'status',
        'lampiran',
        'teknisi_id',
        'tgl_mulai_kerja',
        'tgl_selesai',
        'catatan_teknisi',
    ];
}
