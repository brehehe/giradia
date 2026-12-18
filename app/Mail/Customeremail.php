<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class Customeremail extends Mailable
{
    use Queueable, SerializesModels;
    protected $nama_lengkap, $email, $nama_panggilan, $nama_paket, $inv, $alamat, $tanggal, $harga, $provinsi, $kota, $kecamatan, $kelurahan, $no_telp, $email1;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($nama_lengkap, $email, $nama_panggilan, $nama_paket, $inv, $alamat, $tanggal, $harga, $provinsi, $kota, $kecamatan, $kelurahan, $no_telp, $email1)
    {
        //
        $this->nama_lengkap             = $nama_lengkap;
        $this->email                    = $email;
        $this->nama_panggilan           = $nama_panggilan;
        $this->nama_paket               = $nama_paket;
        $this->inv                      = $inv;
        $this->alamat                   = $alamat;
        $this->tanggal                  = $tanggal;
        $this->harga                    = $harga;
        $this->provinsi                 = $provinsi;
        $this->kota                     = $kota;
        $this->kecamatan                = $kecamatan;
        $this->kelurahan                = $kelurahan;
        $this->no_telp                  = $no_telp;
        $this->email1                   = $email1;
    }


    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from($this->email)->subject('Giradia')->view('emails.Customer')->with(
            [
                'nama_lengkap'          => $this->nama_lengkap,
                'invoice'               => $this->inv,
                'nama_panggilan'        => $this->nama_panggilan,
                'alamat'                => $this->alamat,
                'nama_paket'            => $this->nama_paket,
                'tanggal'               => $this->tanggal,
                'harga'                 => $this->harga,
                'provinsi'              => $this->provinsi,
                'kota'                  => $this->kota,
                'kecamatan'             => $this->kecamatan,
                'kelurahan'             => $this->kelurahan,
                'no_telp'               => $this->no_telp,
                'email1'                => $this->email1,
            ]
        );
    }
}
