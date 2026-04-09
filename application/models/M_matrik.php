<?php

class M_matrik extends CI_Model
{
    // Get matrik
    public function get_matrik($kd_mitra, $bulan)
    {
      $query = $this->db->query("SELECT * FROM vw_matriks where kd_mitra = '$kd_mitra' AND bulan = '$bulan' order by kd_mitra ASC" );
      return $query->result();
    }

    // Get matrik
    public function get_petugas($bulan)
    {
      $query = $this->db->query("SELECT kd_mitra,nm_mitra FROM vw_matriks where bulan = '$bulan' group by nm_mitra order by kd_mitra ASC");
      return $query->result();
    }

    public function count_matrik($kd_mitra, $bulan)
    {
      $query = $this->db->query("SELECT * FROM vw_matriks where kd_mitra = '$kd_mitra' AND bulan = '$bulan' order by kd_mitra ASC");
      return $query->num_rows();
    }
    
    // Input matrik
    function input_matrik($data){
      $this->db->insert("vw_matriks",$data);
    }

    // Delete matrik
    function hapus_matrik($where){
      $this->db->where($where);
      $this->db->delete("vw_matriks");
    }

    // Get 4 Edit matrik
    function edit_data($where){		
      return $this->db->get_where("vw_matriks",$where);
    }

    // Update matrik
    function update_data($where,$data){
      $this->db->where($where);
      $this->db->update("vw_matriks",$data);
    }	

    // Get Bank
    public function get_bank()
    {
      $query = $this->db->query("SELECT * FROM vw_bank");
      return $query->result();
    }
}