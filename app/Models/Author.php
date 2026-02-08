<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    protected $filleable = [
        'name',
        'username',
        'avatar',
        'bio'
    ];

    public function news() {
        return $this->hasMany(News::class);
    }
}
