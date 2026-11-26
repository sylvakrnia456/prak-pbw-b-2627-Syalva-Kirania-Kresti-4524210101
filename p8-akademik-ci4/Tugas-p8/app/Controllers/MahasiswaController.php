<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class MahasiswaController extends BaseController
{
    protected $mahasiswaModel;

    public function __construct()
    {
        $this->mahasiswaModel = new MahasiswaModel();
    }

    // Menampilkan seluruh data mahasiswa
    public function index()
    {
        $data['mahasiswa'] = $this->mahasiswaModel->findAll();

        return view('mahasiswa/index', $data);
    }

    // Menampilkan form tambah mahasiswa
    public function create()
    {
        return view('mahasiswa/create');
    }

    // Menyimpan data mahasiswa baru
    public function store()
    {
        $rules = [
            'nim' => 'required|max_length[15]|is_unique[mahasiswa.nim]',
            'nama' => 'required|max_length[100]',
            'email' => 'required|valid_email|max_length[120]|is_unique[mahasiswa.email]',
            'prodi' => 'required|max_length[80]',
            'angkatan' => 'required|numeric',
            'ipk' => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[4]',
            'status' => 'required|in_list[Aktif,Nonaktif]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->mahasiswaModel->insert([
            'nim' => $this->request->getPost('nim'),
            'nama' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'prodi' => $this->request->getPost('prodi'),
            'angkatan' => $this->request->getPost('angkatan'),
            'ipk' => $this->request->getPost('ipk'),
            'status' => $this->request->getPost('status'),
        ]);

        return redirect()->to('/mahasiswa')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    // Menampilkan form edit mahasiswa
    public function edit($id)
    {
        $data['mahasiswa'] = $this->mahasiswaModel->find($id);

        if (!$data['mahasiswa']) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('mahasiswa/edit', $data);
    }

    // Memperbarui data mahasiswa
    public function update($id)
    {
        $mahasiswa = $this->mahasiswaModel->find($id);

        if (!$mahasiswa) {
            throw PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'nim' => "required|max_length[15]|is_unique[mahasiswa.nim,id,{$id}]",
            'nama' => 'required|max_length[100]',
            'email' => "required|valid_email|max_length[120]|is_unique[mahasiswa.email,id,{$id}]",
            'prodi' => 'required|max_length[80]',
            'angkatan' => 'required|numeric',
            'ipk' => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[4]',
            'status' => 'required|in_list[Aktif,Nonaktif]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->mahasiswaModel->update($id, [
            'nim' => $this->request->getPost('nim'),
            'nama' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'prodi' => $this->request->getPost('prodi'),
            'angkatan' => $this->request->getPost('angkatan'),
            'ipk' => $this->request->getPost('ipk'),
            'status' => $this->request->getPost('status'),
        ]);

        return redirect()->to('/mahasiswa')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    // Menghapus data mahasiswa
    public function delete($id)
    {
        $mahasiswa = $this->mahasiswaModel->find($id);

        if (!$mahasiswa) {
            throw PageNotFoundException::forPageNotFound();
        }

        $this->mahasiswaModel->delete($id);

        return redirect()->to('/mahasiswa')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
