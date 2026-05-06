<?php

namespace App\Controllers;

use App\Models\PasienModel;
use App\Controllers\BaseController;

class Pasien extends BaseController
{
    private function cekLogin()
    {
        if (!session()->get('login')) {
            return redirect()->to(site_url('login'));
        }

        return null;
    }

    public function index()
    {
        $cek = $this->cekLogin();
        if ($cek) {
            return $cek;
        }

        $model = new PasienModel();
        $keyword = $this->request->getGet('keyword');

        if ($keyword) {
            $data['pasien'] = $model
                ->like('nama', $keyword)
                ->orLike('nik', $keyword)
                ->findAll();
        } else {
            $data['pasien'] = $model->findAll();
        }

        $data['keyword'] = $keyword;

        return view('pasien/index', $data);
    }

    public function tambah()
    {
        $cek = $this->cekLogin();
        if ($cek) {
            return $cek;
        }

        return view('pasien/tambah');
    }

    public function simpan()
    {
        $cek = $this->cekLogin();
        if ($cek) {
            return $cek;
        }

        if (!$this->validate([
            'nama' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama wajib diisi'
                ]
            ],
            'nik' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'NIK wajib diisi'
                ]
            ],
        ])) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $model = new PasienModel();

        $model->save([
            'nama' => $this->request->getPost('nama'),
            'nik' => $this->request->getPost('nik'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'alamat' => $this->request->getPost('alamat'),
            'no_hp' => $this->request->getPost('no_hp'),
        ]);

        return redirect()->to(site_url('pasien'))
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $cek = $this->cekLogin();
        if ($cek) {
            return $cek;
        }

        $model = new PasienModel();
        $data['pasien'] = $model->find($id);

        return view('pasien/edit', $data);
    }

    public function update($id)
    {
        $cek = $this->cekLogin();
        if ($cek) {
            return $cek;
        }

        $model = new PasienModel();

        $model->update($id, [
            'nama' => $this->request->getPost('nama'),
            'nik' => $this->request->getPost('nik'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'alamat' => $this->request->getPost('alamat'),
            'no_hp' => $this->request->getPost('no_hp'),
        ]);

        return redirect()->to(site_url('pasien'))
            ->with('success', 'Data berhasil diupdate');
    }

    public function hapus($id)
    {
        $cek = $this->cekLogin();
        if ($cek) {
            return $cek;
        }

        $model = new PasienModel();
        $model->delete($id);

        return redirect()->to(site_url('pasien'))
            ->with('success', 'Data berhasil dihapus');
    }
}