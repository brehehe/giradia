<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    //
    protected $guarded = ['id'];

    public function filter()
    {
        return $this->belongsTo('App\Filter');
    }

    public static function search($query)
    {
        return empty($query) ? static::query()
            : static::where('nama_kegiatan', 'like', '%' . $query . '%')
            ->orWhere('ktp', 'like', '%' . $query . '%');
    }
}
