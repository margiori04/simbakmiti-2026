<?php

class M_error extends CI_Model
{
  public function batch_insert($data)
  {
    if (!empty($data)) {
      $this->db->insert_batch('tbl_error', $data);
    }
  }
  public function cek_error($where)
  {
    return $this->db->get_where('tbl_error', $where);
  }
  public function get_error()
  {
    $tanggal = date("Y-m-d");
    $query = $this->db->query("SELECT * FROM vw_error where `date`='$tanggal' ORDER BY `vw_error`.`bulan` ASC");
    return $query->result();
  }
  public function add_error($data)
  {
    $this->db->insert("tbl_error", $data);
  }
  public function count_error()
  {
    $tanggal = date("Y-m-d");
    $query = $this->db->query("SELECT id_error FROM tbl_error where `date`='$tanggal'");
    return $query->num_rows();
  }
  public function hapus_error($where)
  {
    $this->db->where($where);
    $this->db->delete("tbl_error");
  }
}
