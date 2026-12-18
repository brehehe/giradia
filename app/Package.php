<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $guarded = ['id'];

    public static function search($query)
    {
        return empty($query) ? static::query()
        : static::where('nama_paket', 'like', '%'.$query.'%')
        ->orWhere('harga', 'like', '%'.$query.'%')
        ->orWhere('detail', 'like', '%'.$query.'%');
    }

    public function detail()
    {
    	return $this->hasMany('App\Detail');
    }

    public function category()
    {
        return $this->belongsTo('App\Category');
    }

    public static function boot() {
        parent::boot();

        static::deleting(function($delete) {
            $delete->detail()->delete();
        });
    }
}
