<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\MasterItem;

class Kategori extends Model
{
    use HasFactory;
    protected $fillable = ['nama', 'kode'];
    public function masterItems()
    {
        return $this->belongsToMany(
            MasterItem::class,
            'kategori_master_data',
            'kategori_id',
            'master_data_id'
        );
    }
}
