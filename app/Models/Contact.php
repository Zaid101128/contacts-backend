<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = ['name', 'email','phone'];

    public function image()
    {
        return $this->morphOne(Image::class, 'imageable');
    }
}

