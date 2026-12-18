<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Features extends Model
{
    //
    protected $guarded = ['id'];

    public static function search($query)
    {
        return empty($query) ? static::query()
        : static::where('title', 'like', '%'.$query.'%');
    }
}
