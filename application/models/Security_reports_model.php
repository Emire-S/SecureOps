
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Security_reports_model extends CI_Model
{
    private $table = 'security_reports';

    // Bütün raporları listele
    public function get_all_reports()
    {
        $this->db->order_by('date', 'DESC');

        return $this->db->get($this->table)->result();
    }

    // ID ile tek rapor getir
    public function get_report($id)
    {
        return $this->db
                    ->where('id', $id)
                    ->get($this->table)
                    ->row();
    }

    // Yeni rapor ekle
    public function insert_report($data)
    {
        return $this->db->insert($this->table, $data);
    }

    // Rapor durumunu güncelle
    public function update_status($id, $status)
    {
        return $this->db
                    ->where('id', $id)
                    ->update($this->table, array(
                        'status' => $status
                    ));
    }
    public function update_report($id, $data)
{
    return $this->db
                ->where('id', $id)
                ->update($this->table, $data);
}
}
