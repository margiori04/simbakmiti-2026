<?php
class M_bank extends CI_Model{
 
    function get_bank($bank){
        $this->db->like('nm_bank', $bank);
        $this->db->order_by('sandi_bank', 'ASC');
        $this->db->limit(10);
        return $this->db->get('tbl_bank')->result();
    }
 
}