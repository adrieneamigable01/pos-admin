<?php
/**
 * menu Model
 * Author: Adriene Carre Amigable
 * Date Created : 5/10/2020
 * Version: 0.0.1
 */
 class CustomerModel extends CI_Model{

    public function addCustomer($payload){
        return $this->db->set($payload)->get_compiled_insert('customer');
    }

    public function updateCustomer($payload,$where){
        $this->db->where($where);
        return $this->db->set($payload)->get_compiled_update('customer');
    }

    public function updatePayablesDue($payload,$where){
        $this->db->where($where);
        return $this->db->set($payload)->get_compiled_update('customer_plans');
    }
    
    public function updatePlan($payload,$where){
        $this->db->where($where);
        return $this->db->set($payload)->get_compiled_update('customer_plans');
    }
   
    public function getCustomer($payload){
        $sql = "SELECT customer.customerid,
                        customer.firstname,
                        customer.lastname,
                        CONCAT(customer.firstname,' ',customer.lastname) as name,
                        customer.address,
                        customer.email,
                        customer.contact_number,
                        customer.date_added,
                        customer.storeid,
                        stores.storeName,
                        stores.address as store_address,
                        stores.email as storeEmail,
                        stores.telephone as storeTelephone,
                        stores.contact as storeMobile
                        FROM `customer`
                LEFT JOIN stores ON stores.storeid  = `customer`.storeid
                WHERE `customer`.isActive = 1";
        

        if(isset($payload['customerid'])){
            $customerid = !empty($payload['customerid']) ? $payload['customerid']: "All";
            if($customerid != "All"){
                $sql .= " AND `customer`.customerid = {$customerid}";
            }
        }


        if(isset($payload['storeid'])){
            $storeid = !empty($payload['storeid']) ? $payload['storeid']: "All";
            if($storeid != "All"){
                $sql .= " AND `customer`.storeid = {$storeid}";
            }
        }


        return  $this->db->query($sql)->result();
    }

    public function getCustomerPayables($payload){
        $sql = "SELECT customer_plans.customerid,
                        customer_plans.amount,
                        customer_plans.date_added,
                        customer_plans.status,
                        customer_plans.ornumber, 
                        customer_plans.ornumber  as ornum,
                        customer_plans.due_date,
                        CONCAT(customer.firstname,' ',customer.lastname) as customer,
                        customer.address,
                        customer.email,
                        customer.contact_number,
                        customer.date_added,
                        customer.storeid,
                        stores.storeName,
                        stores.address as store_address,
                        stores.email as storeEmail,
                        stores.telephone as storeTelephone,
                        stores.contact as storeMobile,
                        transaction.transactionDate,
                        transaction.data,
                        transaction.discount_items,
                        transaction.userid,
                        transaction.note,
                        transaction.isActive,
                        CONCAT(users.firstName,' ',users.lastname) as transact_by,
                        (
                            SELECT CASE WHEN SUM(payments.amount) >= 0 THEN SUM(payments.amount) ELSE 0 END 
                            FROM payments
                            WHERE payments.is_active = 1 AND payments.ornumber = ornum
                        )  as total_payments
                        FROM `customer_plans`
                LEFT JOIN transaction ON transaction.ornumber  = `customer_plans`.ornumber
                LEFT JOIN customer ON customer.customerid  = `customer_plans`.customerid
                LEFT JOIN users ON users.userid  = `transaction`.userid
                LEFT JOIN stores ON stores.storeid  = `transaction`.storeid
                WHERE `customer_plans`.isActive = 1 AND transaction.isActive = 1";
        

        if(isset($payload['ornumber'])){
            $ornumber = !empty($payload['ornumber']) ? $payload['ornumber']: "";
            if($ornumber != ""){
                $sql .= " AND `customer_plans`.ornumber = '{$ornumber}'";
            }
        }


        if(isset($payload['customerid'])){
            $customerid = !empty($payload['customerid']) ? $payload['customerid']: "";
            if($customerid != ""){
                $sql .= " AND `customer_plans`.customerid = '{$customerid}'";
            }
        }

        if(isset($payload['storeid'])){
            $storeid = !empty($payload['storeid']) ? $payload['storeid']: "All";
            if($storeid != "All"){
                $sql .= " AND `transaction`.storeid = {$storeid}";
            }
        }

        if(isset($payload['status'])){
            $status = !empty($payload['status']) ? $payload['status']: "All";
            if($status != "All"){
                $sql .= " AND `customer_plans`.status = '{$status}'";
            }
        }



        return  $this->db->query($sql)->result();
    }

    
   
 }
?>