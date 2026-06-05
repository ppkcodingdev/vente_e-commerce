<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    public function categories()
    {

        return $this->belongsToMany(\App\Models\Category::class);
    }


    protected $fillable = [
        'name',
        'slug',
        'description',
        'moreDescription',
        'additionalInfos',
        'stock',
        'soldePrice',
        'regularPrice',
        'imageUrls',
        'brand',
        'isAvailable',
        'isBestSeller',
        'isNewArrival',
        'isFeatured',
        'isSpecialOffer'
    ];

    protected $casts = [
        'isAvailable' => 'boolean',
        'isBestSeller' => 'boolean',
        'isNewArrival' => 'boolean',
        'isFeatured' => 'boolean',
        'isSpecialOffer' => 'boolean',
        'imageUrls' => 'array',
    ];
    public function getFirstImageAttribute()
    {
        if (empty($this->imageUrls) || !is_array($this->imageUrls)) {
            return asset('images/default.png');
        }

        $image = $this->imageUrls[0] ?? null;

        if (!$image) {
            return asset('images/default.png');
        }

        return str_starts_with($image, 'http')
            ? $image
            : asset('storage/' . $image);
    }

	public function tags()
	{
		
		return $this->belongsToMany(\App\Models\Tag::class);
	
	}

}