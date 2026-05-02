<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parfum extends Model
{
    protected $table = 'parfume';
    protected $fillable = ['nama', 'harga', 'deskripsi', 'gambar', 'category_id'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
