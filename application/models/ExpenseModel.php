<?php
/**
 * menu Model
 * Author: Adriene Carre Amigable
 * Date Created : 5/10/2020
 * Version: 0.0.1
 */
 class ExpenseModel extends CI_Model{

    public function addExpenses($payload){
        return $this->db->set($payload)->get_compiled_insert('expenses');
    }

    public function updateExpense($payload,$where){
        $this->db->where($where);
        return $this->db->set($payload)->get_compiled_update('expenses');
    }

    public function getExpenses(){
       
        $sql = "SELECT expenses.expense_id,
                        expenses.userId,
                        expenses.ornumber,
                        expenses.expense_amount,
                        expenses.expense_date,
                        expenses.expense_category_id,
                        expenses.userid,
                        expenses.storeid,
                        expenses.description,
                        expenses.isActive,
                        expense_categories.expense_categories,
                        CONCAT(users.firstName,' ',users.lastname) as name,
                        stores.storeName,
                        stores.address as store_address,
                        stores.email,
                        stores.telephone,
                        stores.contact
                        FROM `expenses`
                LEFT JOIN expense_categories ON expense_categories.expense_category_id  = `expenses`.expense_category_id
                LEFT JOIN stores ON stores.storeid  = `expenses`.storeid
                LEFT JOIN users ON users.userid  = `expenses`.userid
                WHERE `users`.isActive = 1";
        

     

        if(isset($payload['storeid'])){
            $storeid = !empty($payload['storeid']) ? $payload['storeid']: "All";
            if($storeid != "All"){
                $sql .= " AND `expenses`.storeid = {$storeid}";
            }
        }


        return  $this->db->query($sql)->result();
    }
   
    public function getExpenseCategory($payload = array()){
        $this->db->select('expense_categories.*');
        $this->db->from('expense_categories');
        if(!empty($payload)){
            $this->db->where($payload);
        }
        $query = $this->db->get();
        return $query->result();
    }
   
 }
?>