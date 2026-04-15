<?php
namespace App\Controllers;
use App\Models\PesertaModel;

class Peserta extends BaseController {
    public function index() {
        $model = new PesertaModel();
        $db = \Config\Database::connect();

        $data = [
            'peserta'   => $model->orderBy('id', 'DESC')->findAll(), // Ambil semua data peserta
            'provinsi'  => $db->table('provinsi')->orderBy('nama', 'ASC')->get()->getResultArray(),
            'data_edit' => null
        ];

        // Jika ada klik 'Edit', ambil data spesifik
        if ($id = $this->request->getGet('edit')) {
            $data['data_edit'] = $model->find($id);
        }

        return view('pendaftaran_view', $data);
    }

    public function simpan() {
        $model = new PesertaModel();
        $id = $this->request->getPost('id');
        $hobi = $this->request->getPost('hobi');

        $user_data = [
            'nama'      => $this->request->getPost('nama'),
            'tempat'    => $this->request->getPost('tempat'),
            'tanggal'   => $this->request->getPost('tanggal'),
            'agama'     => $this->request->getPost('agama'),
            'alamat'    => $this->request->getPost('alamat'),
            'provinsi'  => $this->request->getPost('provinsi'),
            'kabupaten' => $this->request->getPost('kabkota'),
            'telp'      => $this->request->getPost('telp'),
            'jk'        => $this->request->getPost('jk'),
            'hobi'      => $hobi ? implode(", ", $hobi) : ""
        ];

        if ($id) {
            $model->update($id, $user_data);
            return redirect()->to('/peserta')->with('message', 'Data diupdate!');
        } else {
            $model->insert($user_data);
            return redirect()->to('/peserta')->with('message', 'Data disimpan!');
        }
    }


   public function hapus($id)
{
    $model = new PesertaModel();
    $model->delete($id);

    return redirect()->to(base_url('peserta'));
}

public function getKabupaten($id_provinsi)
{
    $db = \Config\Database::connect();
    // Ganti 'kabkota' dengan nama tabel kabupatenmu jika berbeda
    $data = $db->table('kabupaten') 
               ->where('id_prov', $id_provinsi) 
               ->orderBy('nama', 'ASC')
               ->get()
               ->getResultArray();

    return $this->response->setJSON($data);
}
    
}
