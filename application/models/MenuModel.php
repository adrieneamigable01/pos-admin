<?php
/**
 * menu Model
 * Author: Adriene Carre Amigable
 * Date Created : 5/10/2020
 * Version: 0.0.1
 */
 class MenuModel extends CI_Model{
    /**
     * This will authenticate the user
     * @param array payload 
    */
    public function getMenu($payload){
        $this->db->select('menu.*,menu_type.menuType');
        $this->db->from('menu');
        $this->db->join('menu_type', 'menu_type.menuTypeId = menu.menuTypeId','left');
        $this->db->where($payload);
        $query = $this->db->get();
        return $query->result();
    }
    public function getMenuType(){
        $this->db->select('menu_type.*');
        $this->db->from('menu_type');
        $query = $this->db->get();
        return $query->result();
    }
    public function addMenu($payload){
        $res = $this->db->insert('menu',$payload);
        if($res){
            return $this->db->insert_id();
        }else{
            return 0;
        }
    }
    public function updateMenu($payload,$where){
        $this->db->where($where);
        return $this->db->update('menu',$payload);
    }
    public function addMenuType($payload){
        $res = $this->db->insert('menu_type',$payload);
        if($res){
            return $this->db->insert_id();
        }else{
            return 0;
        }
    }
    public function updateMenuType($payload,$where){
        $this->db->where($where);
        return $this->db->update('menu_type',$payload);
    }
 }
?>