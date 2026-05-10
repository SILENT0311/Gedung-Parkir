<?php

namespace App\Controllers;

use App\Models\Tgedung;
use App\Models\Tpemilik;

class Parkiran extends BaseController
{
  protected $Objek, $Gedung;
  public function __construct()
  {
    $this->Objek = new Tpemilik();
    $this->Gedung = new Tgedung();
  }
  public function index()
  {
    echo view('Layout/header');
    echo view('parkiran/index');
    echo view('layout/footer');
  }
  public function pemilik()
  {
    $Objek = $this->Objek->findAll();
    $data = [
      'title' => 'Data Objek Wisata',
      'objek' => $Objek
    ];
    echo view('Layout/header', $data);
    echo view('parkiran/pemilik');
    echo view('Layout/footer');
  }
  public function tambahpemilik()
  {
    $data = [
      'title' => 'Formulir Tambah Data Mahasiswa',
      'validation' => \Config\Services::validation()
    ];
    echo view('Layout/header', $data);
    echo view('parkiran/tambahpemilik');
    echo view('Layout/footer');
  }
  public function simpanpemilik()
  {
    if (!$this->validate([
      'id_pemilik' => [
        'rules' => 'required|is_unique[pemilik.id_pemilik]',
        'errors' => [
          'required' => 'Id Pemilik Harus diisi',
          'is_unique' => '{field} Id Pemilik Sudah Terdaftar'
        ]
      ],
      'pemilik' => [
        'rules' => 'required[pemilik.pemilik]',
        'errors' => [
          'required' => 'Nama Pemilik Harus diisi',
        ]
      ],
      'motor' => [
        'rules' => 'required[pemilik.motor]',
        'errors' => [
          'required' => 'Motor Pemilik Harus diisi',
        ]
      ],
      'warna' => [
        'rules' => 'required[pemilik.warna]',
        'errors' => [
          'required' => 'Warna Harus diisi'
        ],
      ],
      'plat' => [
        'rules' => 'required[pemilik.plat]',
        'errors' => [
          'required' => 'Plat Motor Harus diisi'
        ],
      ]
    ])) {
      $validation = \Config\Services::validation();
      return redirect()->to('/Parkiran/tambahpemilik')->withInput()->with('validation', $validation);
    }
    $this->Objek->save([
      'id_pemilik' => $this->request->getVar('id_pemilik'),
      'pemilik' => $this->request->getVar('pemilik'),
      'motor' => $this->request->getVar('motor'),
      'warna' => $this->request->getVar('warna'),
      'plat' => $this->request->getVar('plat')
    ]);
    session()->setFlashdata('pesan', 'Data Pemilik Motor Berhasil Di Tambah');
    return redirect()->to('/Parkiran/pemilik');
  }
  public function detail($id_pemilik)
  {
    $Objek = $this->Objek->getobjek($id_pemilik);
    $data['title'] = 'Informasi Lanjutan' . $id_pemilik;
    $data2['objek'] = $Objek;
    echo view('Layout/header', $data);
    echo view('parkiran/detailpemilik', $data2);
    echo view('Layout/footer');
  }
  public function hapus($id_pemilik)
  {
    $this->Objek->delete($id_pemilik);
    session()->setFlashdata('hapus', 'Data Telah Di Hapus');
    return redirect()->to('/Parkiran/pemilik');
  }
  public function edit($id_pemilik)
  {
    $Objek = $this->Objek->getobjek($id_pemilik);
    $data = [
      'title' => 'Edit Data Mahasiswa ' . $Objek['id_pemilik'],
      'objek' => $Objek,
    ];
    echo view('Layout/header', $data);
    echo view('parkiran/editpemilik');
    echo view('Layout/footer');
  }
  public function editpemilik($id_pemilik)
  {
    $this->Objek->save([
      'id_pemilik' => $this->request->getVar('id_pemilik'),
      'pemilik' => $this->request->getVar('pemilik'),
      'motor' => $this->request->getVar('motor'),
      'warna' => $this->request->getVar('warna'),
      'plat' => $this->request->getVar('plat')
    ]);
    session()->setFlashdata('pesan', 'Data Pemilik Sudah Di Edit');
    return redirect()->to('/Parkiran/pemilik');
  }
  public function gedung()
  {
    $Objek = $this->Objek->laprelasi()->getResult();
    $data = [
      'title' => 'Tampil Data Lokasi Pemarkiran',
      'objek' => $Objek,
    ];
    echo view('Layout/header', $data);
    echo view('parkiran/gedung');
    echo view('Layout/footer');
  }
  public function tambahdata()
  {
    $data = [
      'title' => 'Formulir Tambah Data yang Markir',
      'validation' => \Config\Services::validation()
    ];
    echo view('Layout/header', $data);
    echo view('parkiran/tambahdata');
    echo view('Layout/footer');
  }
  public function savetambahdata()
  {
    if (!$this->validate([
      'id_gedung' => [
        'rules' => 'required|is_unique[gedung.id_gedung]',
        'errors' => [
          'required' => 'Id Gedung Harus diisi',
          'is_unique' => '{field} Id Gedung Sudah Terdaftar'
        ]
      ],
      'id_pemilik' => [
        'rules' => 'required[gedung.id_pemilik]',
        'errors' => [
          'required' => 'Id Pemilik Harus diisi',
        ]
      ],
      'lokasi' => [
        'rules' => 'required[gedung.lokasi]',
        'errors' => [
          'required' => 'Lokasi Harus diisi',
        ]
      ],
      'tanggal_masuk' => [
        'rules' => 'required[gedung.tanggal_masuk]',
        'errors' => [
          'required' => 'Tanggal Masuk Harus diisi',
        ]
      ],
      'biaya' => [
        'rules' => 'required[gedung.biaya]',
        'errors' => [
          'required' => 'Biaya Harus diisi',
        ]
      ],
    ])) {
      $validation = \Config\Services::validation();
      return redirect()->to('/Parkiran/tambahdata')->withInput()->with('validation', $validation);
    }
    $this->Gedung->save([
      'id_gedung' => $this->request->getVar('id_gedung'),
      'id_pemilik' => $this->request->getVar('id_pemilik'),
      'lokasi' => $this->request->getVar('lokasi'),
      'tanggal_masuk' => $this->request->getVar('tanggal_masuk'),
      'biaya' => $this->request->getVar('biaya')
    ]);
    session()->setFlashdata('pesan', 'Data Markir Baru Telah di Tambah');
    return redirect()->to('/Parkiran/gedung');
  }
  public function detaildata($id_gedung)
  {
    $Gedung = $this->Gedung->getgedung($id_gedung);
    $data['title'] = 'Detail Data yang Markir' . $id_gedung;
    $data2['gedung'] = $Gedung;
    echo view('Layout/header', $data);
    echo view('parkiran/detaildata', $data2);
    echo view('Layout/footer');
  }
  public function hapusdata($id_gedung)
  {
    $this->Gedung->delete($id_gedung);
    session()->setFlashdata('hapus', 'Anda Telah Menghapus Data yang Markir');
    return redirect()->to('/Parkiran/Gedung');
  }
  public function editdata($id_gedung)
  {
    $Gedung = $this->Gedung->getgedung($id_gedung);
    $data = [
      'title' => 'Edit Data Mahasiswa Baru ' . $Gedung['id_gedung'],
      'gedung' => $Gedung,
    ];
    echo view('Layout/header', $data);
    echo view('parkiran/editdatamarkir');
    echo view('Layout/footer');
  }
  public function editdatamarkir($id_gedung)
  {
    $this->Gedung->save([
      'id_gedung' => $this->request->getVar('id_gedung'),
      'id_pemilik' => $this->request->getVar('id_pemilik'),
      'lokasi' => $this->request->getVar('lokasi'),
      'tanggal_masuk' => $this->request->getVar('tanggal_masuk'),
      'biaya' => $this->request->getVar('biaya')
    ]);
    session()->setFlashdata('pesan', 'Data yang Markir Telah Diganti');
    return redirect()->to('/Parkiran/gedung');
  }
}
