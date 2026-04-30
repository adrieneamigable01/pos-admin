<?php
/**
 * menu Model
 * Author: Adriene Carre Amigable
 * Date Created : 5/10/2020
 * Version: 0.0.1
 */
 class SuppliersModel extends CI_Model{
    /**
     * This will authenticate the user
     * @param array payload 
    */
    public function getSuppliers($payload){
        $this->db->select('suppliers.*');
        $this->db->from('suppliers');
        $this->db->where($payload);
        $query = $this->db->get();
        return $query->result();
    }
    public function addSuppliers($payload){
        $res = $this->db->insert('suppliers',$payload);
        if($res){
            return $this->db->insert_id();
        }else{
            return 0;
        }
    }
    public function updateSuppliers($payload,$where){
        $this->db->where($where);
        return $this->db->update('suppliers',$payload);
    }
 }
?>