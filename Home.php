<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('home');
    }

    public function layanan($slug)
{
    $data = [];

    if ($slug == 'pemeriksaan') {
        $data = [
            'judul' => 'Pemeriksaan Umum',
            'deskripsi' => 'Layanan pemeriksaan kesehatan umum untuk diagnosis awal pasien.',
        ];
    } elseif ($slug == 'ibu-anak') {
        $data = [
            'judul' => 'Kesehatan Ibu & Anak',
            'deskripsi' => 'Pelayanan kesehatan khusus ibu dan anak dengan pendekatan yang nyaman.',
        ];
    } elseif ($slug == 'konsultasi') {
        $data = [
            'judul' => 'Konsultasi Medis',
            'deskripsi' => 'Konsultasi langsung dengan tenaga medis untuk penanganan yang tepat.',
        ];
    } elseif ($slug == 'dasar') {
        $data = [
            'judul' => 'Pemeriksaan Kesehatan Dasar',
            'deskripsi' => 'Pemeriksaan kondisi dasar seperti tekanan darah, suhu, dan lainnya.',
        ];
    } elseif ($slug == 'imunisasi') {
        $data = [
            'judul' => 'Imunisasi',
            'deskripsi' => 'Pelayanan imunisasi untuk menjaga daya tahan tubuh.',
        ];
    } elseif ($slug == 'hamil') {
        $data = [
            'judul' => 'Pemeriksaan Ibu Hamil',
            'deskripsi' => 'Pemantauan kesehatan ibu dan janin secara berkala.',
        ];
    } else {
        return redirect()->to('/');
    }

    return view('layanan/detail', $data);
}
    
}
