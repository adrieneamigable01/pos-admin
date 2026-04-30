<?php
/**
 * Discounts Model
 * Author: Adriene Carre Amigable
 * Date Created : 6/12/2020
 * Version: 0.0.1
 */
 class DiscountsModel extends CI_Model{
    /**
     * This will authenticate the user
     * @param array payload 
    */
    public function getDiscounts(){
        $sql = "SELECT * FROM `discounts`
                WHERE `discounts`.isActive = 1";

        return  $this->db->query($sql)->result();
    }
 }
?>