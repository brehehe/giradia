<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Social extends Model
{
    //
    protected $guarded = ['id'];

    public static function search($query)
    {
        return empty($query) ? static::query()
            : static::where('link', 'like', '%' . $query . '%')
            ->orWhere('sosial_media', 'like', '%' . $query . '%');
    }
}
