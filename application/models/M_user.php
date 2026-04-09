<?php

class M_user extends CI_Model
{
    public function cek_user($where){
        return $this->db->get_where('tbl_user',$where);
    }
    public function get_user(){
        $query = $this->db->query("SELECT * FROM tbl_user");
      return $query->result();
    }
    function add_user($data){
        $this->db->insert("tbl_user",$data);
      }
      function update_user($where,$data){
        $this->db->where($where);
        $this->db->update("tbl_user",$data);
      }	
}