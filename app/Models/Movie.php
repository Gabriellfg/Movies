<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'synopsis',
        'year',
        'cover_image',
        'trailer_link',
        'category_id',
        'user_id',
    ];

   
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

  
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }


    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }
}