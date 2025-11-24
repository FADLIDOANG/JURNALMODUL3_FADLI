<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = (object) [
            'nama' => 'Fadli Alamsyah',
            'nim' => '102042430017',
            'email' => 'fadli@example.com',
            'jurusan' => 'Sistem Informasi',
            'fakultas' => 'Rekayasa Industri',
            'foto' => 'images/b0facced7bbb3422678ff4c2a01ffe5e.jpg'
        ];

        return view('profil', ['mahasiswa' => $mahasiswa]);
    }
}
