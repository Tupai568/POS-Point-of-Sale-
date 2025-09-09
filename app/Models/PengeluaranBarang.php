<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengeluaranBarang extends Model
{
    /** @use HasFactory<\Database\Factories\PengeluaranBarangFactory> */
    use HasFactory;
    protected $guarded = ['id'];

    public static function nomoPengeluaran()
    {
        $max = self::max('id');
        $prefix = 'TRX-';
        $date = date('dmy');
        $nomor = $prefix . $date . str_pad($max + 1, 4, '0', STR_PAD_LEFT);
        return $nomor;
    }

    public function items()
    {
        return $this->hasMany(ItemPengeluaranBarang::class, 'nomor_pengeluaran', 'nomor_pengeluaran');
    }
}
