<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $table = 'categories';
    protected $fillable = [
        'name',
        'description',
        'slug',
    ];

    static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            $slug = Str::slug($category->name);
            $count = Category::where('slug', 'LIKE', "{$slug}%")->count();

            if($count > 0) {
                $slug .= '-' . ($count + 1);
            }
            $category->slug = $slug;

        });
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
