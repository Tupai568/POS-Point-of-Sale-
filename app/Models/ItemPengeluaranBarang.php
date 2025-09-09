<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemPengeluaranBarang extends Model
{
    /** @use HasFactory<\Database\Factories\ItemPengeluaranBarangFactory> */
    use HasFactory;
    protected $guarded = ['id'];
}
