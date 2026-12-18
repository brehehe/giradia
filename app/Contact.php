<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    //
    protected $guarded = ['id'];

    public static function search($query)
    {
        return empty($query) ? static::query()
            : static::where('nama_bagian', 'like', '%' . $query . '%')
            ->orWhere('no_hp', 'like', '%' . $query . '%');
    }
}
