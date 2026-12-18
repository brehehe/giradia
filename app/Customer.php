<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    //
    protected $guarded = ['id'];

    public function package()
    {
        return $this->belongsTo('App\Package');
    }

    public static function search($query)
    {
        return empty($query) ? static::query()
            : static::where('no_pelanggan', 'like', '%' . $query . '%')
            ->orWhere('ktp', 'like', '%' . $query . '%')
            ->orWhere('nama_lengkap', 'like', '%' . $query . '%')
            ->orWhere('nama_panggilan', 'like', '%' . $query . '%')
            ->orWhere('alamat_lengkap', 'like', '%' . $query . '%')
            ->orWhere('kelurahan', 'like', '%' . $query . '%')
            ->orWhere('kecamatan', 'like', '%' . $query . '%')
            ->orWhere('kota', 'like', '%' . $query . '%')
            ->orWhere('provinsi', 'like', '%' . $query . '%')
            ->orWhere('no_telp', 'like', '%' . $query . '%')
            ->orWhere('email', 'like', '%' . $query . '%');
    }
}
