<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Kategori;

class MasterItem extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'kode',
        'nama',
        'harga_beli',
        'laba',
        'supplier',
        'jenis',
        'kategori',
        'foto'
    ];
    public function kategoris()
    {
        return $this->belongsToMany(
            Kategori::class,
            'kategori_master_data',
            'master_data_id',
            'kategori_id'
        );
    }
}
