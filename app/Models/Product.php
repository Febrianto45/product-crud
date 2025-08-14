<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Jenssegers\Mongodb\Eloquent\Model;
use App\Models\Category;

class Product extends Model
{
    use HasFactory;

    protected $connection = 'mongodb';

    // Tambahkan jika nama collection berbeda dari nama model
    protected $collection = 'products';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'price',
        'description',
        'category_id' // tambahkan jika ingin mass assign category_id
    ];

    /**
     * Get the category that owns the product.
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', '_id');
        // Parameter kedua adalah foreign key di model Product
        // Parameter ketiga adalah primary key di model Category
        // Untuk MongoDB biasanya '_id' sebagai primary key
    }
}
