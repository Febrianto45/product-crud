<?php

namespace App\Models;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Jenssegers\Mongodb\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

        /**
     * Koneksi database yang digunakan oleh model.
     *
     * @var string
     */
    protected $connection = 'mongodb';

    /**
     * Nama collection yang digunakan oleh model.
     *
     * @var string
     */
    protected $collection = 'categories';

    protected $fillable = ['name', 'description'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
