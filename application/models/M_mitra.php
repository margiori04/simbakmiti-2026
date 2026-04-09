<?php

class M_mitra extends CI_Model
{
    // Get Mitra
    public function get_mitra()
    {
      $this->db->cache_on();
      $query = $this->db->query("SELECT * FROM tbl_mitra");
      return $query->result();
    }

    public function count_mitra()
    {
      $query = $this->db->query("SELECT kd_mitra FROM tbl_mitra");
      return $query->num_rows();
    }
    
    // Input Mitra
    function input_mitra($data){
      $this->db->insert("tbl_mitra",$data);
    }

    // Delete Mitra
    function hapus_mitra($where){
      $this->db->where($where);
      $this->db->delete("tbl_mitra");
    }

    // Get 4 Edit Mitra
    function edit_data($where){		
      return $this->db->get_where("tbl_mitra",$where);
    }

    // Update Mitra
    function update_data($where,$data){
      $this->db->where($where);
      $this->db->update("tbl_mitra",$data);
    }	

    // Get Bank
    public function get_bank()
    {
      $query = $this->db->query("SELECT * FROM tbl_bank");
      return $query->result();
    }
}