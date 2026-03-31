<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Book extends Model
{
    protected $table = 'books';
    protected $fillable = [
        'title',
        'author_id',
        'category_id',
        'slug',
        'is_active',
    ];

    public function author(){
        return $this->belongsTo(Author::class);
    }

    public function category(){
        return $this->belongsTo(Category::class);
    }

    static function boot(){
        parent::boot();

        static::creating(function ($book){
            $slug = Str::slug($book->title);
            $count = Book::where('slug', 'LIKE', "{$slug}%")->count();

            if($count > 0) {
                $slug .= '-' . ($count + 1);
            }
            $book->slug = $slug;
        });
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
