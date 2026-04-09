<?php

class M_kegstat extends CI_Model
{
  public function batch_insert($data)
  {
    if (!empty($data)) {
      $this->db->insert_batch('tbl_kegstat', $data);
    }
  }
  // Get all kegstat
  public function get_kegstat()
  {
    return $this->db->get('tbl_kegstat')->result();
  }

  // Get harga by kd_kegstat
  public function get_harga($where)
  {
    // $where harus array, misal: ['kd_kegstat' => $kd_kegstat]
    return $this->db->get_where('tbl_kegstat', $where);
  }

  // Get kegiatan by jenis_survei and jenis_kegstat
  public function get_kegiatan($jenis_survei, $jenis_kegstat)
  {
    return $this->db->get_where('tbl_kegstat', [
      'jenis_survei' => $jenis_survei,
      'jenis_kegstat' => $jenis_kegstat
    ]);
  }

  // Input kegstat
  public function input_kegstat($data)
  {
    return $this->db->insert('tbl_kegstat', $data);
  }

  // Delete kegstat
  public function hapus_kegstat($where)
  {
    return $this->db->delete('tbl_kegstat', $where);
  }

  // Update kegstat
  public function update_data($where, $data)
  {
    return $this->db->update('tbl_kegstat', $data, $where);
  }

  // Get all bank
  public function get_bank()
  {
    return $this->db->get('tbl_bank')->result();
  }
}
