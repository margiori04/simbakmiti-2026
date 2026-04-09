<?php

class M_pegawai extends CI_Model
{
    // Get pegawai
    public function get_pegawai()
    {
      $query = $this->db->query("SELECT * FROM tbl_pegawai");
      return $query->result();
    }

    public function count_pegawai()
    {
      $query = $this->db->query("SELECT kd_pegawai FROM tbl_pegawai");
      return $query->num_rows();
    }
    
    // Input pegawai
    function input_pegawai($data){
      $this->db->insert("tbl_pegawai",$data);
    }

    // Delete pegawai
    function hapus_pegawai($where){
      $this->db->where($where);
      $this->db->delete("tbl_pegawai");
    }

    // Get 4 Edit pegawai
    function edit_data($where){		
      return $this->db->get_where("tbl_pegawai",$where);
    }

    // Update pegawai
    function update_data($where,$data){
      $this->db->where($where);
      $this->db->update("tbl_pegawai",$data);
    }	

    // Get Bank
    public function get_bank()
    {
      $query = $this->db->query("SELECT * FROM tbl_bank");
      return $query->result();
    }
}