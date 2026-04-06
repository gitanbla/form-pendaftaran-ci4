<?php

namespace App\Controllers;

use App\Models\SiswaModel;
use App\Models\ProvinsiModel;
use App\Models\KabkotaModel;

class Siswa extends BaseController
{
    public function index()
    {
        $siswaModel = new SiswaModel();
        $provinsiModel = new ProvinsiModel();

        $id_edit = $this->request->getGet('edit');
        $data_edit = null;
        $hobi_edit = [];
        $edit_mode = false;

        if ($id_edit) {
            $edit_mode = true;
            $data_edit = $siswaModel->find($id_edit);
            if (!empty($data_edit['hobi'])) {
                $hobi_edit = explode(", ", $data_edit['hobi']);
            }
        }

        $data = [
            'tampil_siswa' => $siswaModel->getSiswaLengkap(), // Panggil fungsi JOIN dari model
            'provinsi'     => $provinsiModel->orderBy('nama_provinsi', 'ASC')->findAll(),
            'edit_mode'    => $edit_mode,
            'data_edit'    => $data_edit,
            'hobi_edit'    => $hobi_edit
        ];

        return view('siswa_view', $data);
    }

    public function save()
    {
        $siswaModel = new SiswaModel();

        $id = $this->request->getPost('id');
        
        $hobi = $this->request->getPost('hobi');
        $hobi_string = ($hobi) ? implode(", ", $hobi) : "";

        $data = [
            'nama'         => $this->request->getPost('nama'),
            'tempatlahir'  => $this->request->getPost('tempatlahir'),
            'tanggallahir' => $this->request->getPost('tanggallahir'),
            'agama'        => $this->request->getPost('agama'),
            'alamat'       => $this->request->getPost('alamat'),
            'provinsi'     => $this->request->getPost('provinsi'),
            'kabkota'      => $this->request->getPost('kabkota'),
            'telepon'      => $this->request->getPost('telepon'),
            'jk'           => $this->request->getPost('jk'),
            'hobi'         => $hobi_string
        ];

        if (empty($id)) {
            $siswaModel->insert($data);
        } else {
            $siswaModel->update($id, $data);
        }

        return redirect()->to('/'); 
    }

    public function delete($id)
    {
        $siswaModel = new SiswaModel();
        $siswaModel->delete($id); // Hapus data tanpa query SQL manual!
        
        return redirect()->to('/');
    }

    public function getKabkota()
    {
        $kabkotaModel = new KabkotaModel();
        $id_provinsi = $this->request->getPost('id_provinsi');
        
        $data_kabkota = $kabkotaModel->where('id_provinsi', $id_provinsi)->orderBy('nama_kabkota', 'ASC')->findAll();
        
        $html = '<option value="">Pilih Kab/Kota</option>';
        foreach ($data_kabkota as $kab) {
            $html .= '<option value="'.$kab['id'].'">'.$kab['nama_kabkota'].'</option>';
        }
        
        return $html;
    }
}