<?php
/**
 * menu Model
 * Author: Adriene Carre Amigable
 * Date Created : 5/10/2020
 * Version: 0.0.1
 */
 class DeliveryModel extends CI_Model{

    public function addDelivery($payload){
        return $this->db->set($payload)->get_compiled_insert('delivery');
    }

    
   
 }
?>