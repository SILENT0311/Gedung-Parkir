<?php 
namespace App\Models;

use CodeIgniter\Model;

class Tgedung extends Model
{
    protected $table = 'Gedung';
    protected $primaryKey = "id_gedung";
    protected $useAutoIncrement = false;
    protected $allowedFields = ['id_gedung', 'id_pemilik', 'lokasi', 'tanggal_masuk', 'biaya'];
    
    public function getgedung($id_gedung = false)
    {
        if ($id_gedung == false) {
            return $this->findAll();
        }
        return $this->where(['id_gedung' => $id_gedung])->first();
    }
}
?>