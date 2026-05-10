<?php

namespace App\Models;

use CodeIgniter\Model;

class Tpemilik extends Model
{
  protected $table = 'pemilik';
  protected $primaryKey = "id_pemilik";

  protected $useAutoIncrement = false;
  protected $allowedFields = ['id_pemilik', 'pemilik', 'motor', 'warna', 'plat'];

  public function getObjek($id_pemilik = false)
  {
    if ($id_pemilik == false) {
      return $this->findAll();
    }
    return $this->where(['id_pemilik' => $id_pemilik])->first();
  }
  public function laprelasi()
  {
    $query = $this->db->table('pemilik')
      ->join('gedung', 'pemilik.id_pemilik=gedung.id_pemilik')
      ->get();

    return $query;
  }
}
