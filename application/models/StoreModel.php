<?php
/**
 * menu Model
 * Author: Adriene Carre Amigable
 * Date Created : 5/10/2020
 * Version: 0.0.1
 */
 class StoreModel extends CI_Model{
    /**
     * This will authenticate the user
     * @param array payload 
    */
    public function getStores($where){
        $this->db->select('stores.*');
        $this->db->from('stores');
        $this->db->where($where);
        $query = $this->db->get();
        return $query->result();
    }
    public function addStore($payload){
        $res = $this->db->insert('stores',$payload);
        if($res){
            $where = array(
                'stores.storeid'=>$this->db->insert_id(),
            );
            return $this->getStores($where);
        }else{
            return 0;
        }
    }
    public function updateStore($payload,$where){
        $this->db->where($where);
        $res = $this->db->update('stores',$payload);
        if($res){
            return $this->getStores($where);
        }else{
            return 0;
        }
    }
 }
?>