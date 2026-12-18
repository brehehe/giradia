<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Coffee extends Model
{
    protected $guarded = ['id'];

    public static function search($query)
    {
        return empty($query) ? static::query()
            : static::where('warung_id', 'like', '%' . $query . '%')
            ->orWhere('nama', 'like', '%' . $query . '%')
            ->orWhere('alamat', 'like', '%' . $query . '%')
            ->orWhere('kelurahan', 'like', '%' . $query . '%')
            ->orWhere('kecamatan', 'like', '%' . $query . '%')
            ->orWhere('kota', 'like', '%' . $query . '%')
            ->orWhere('provinsi', 'like', '%' . $query . '%')
            ->orWhere('no_telp', 'like', '%' . $query . '%')
            ->orWhere('email', 'like', '%' . $query . '%')
            ->orWhere('email', 'like', '%' . $query . '%');
    }
}
