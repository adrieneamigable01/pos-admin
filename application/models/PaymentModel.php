<?php
/**
 * menu Model
 * Author: Adriene Carre Amigable
 * Date Created : 5/10/2020
 * Version: 0.0.1
 */
 class PaymentModel extends CI_Model{

    public function createPayment($payload){
        return $this->db->set($payload)->get_compiled_insert('payments');
    }

    

    public function voidPayment($payload,$where){
        $this->db->where($where);
        return $this->db->set($payload)->get_compiled_update('payments');
    }
   

    public function getPayments($payload){
        $sql = "SELECT payments.paymentid,
                        payments.payment_unique_id,
                        payments.ornumber,
                        payments.amount,
                        payments.date_added,
                        payments.userid, 
                        payments.payment_type,
                        customer_plans.customerid,
                        customer_plans.amount as plan_amount,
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
                        CONCAT(users.firstName,' ',users.lastname) as transact_by,
                        (
                            SELECT CASE WHEN SUM(payments.amount) >= 0 THEN SUM(payments.amount) ELSE 0 END 
                            FROM payments
                            WHERE payments.is_active = 1 AND payments.ornumber = ornum
                        )  as total_payments
                        FROM `payments`
                LEFT JOIN customer_plans ON customer_plans.ornumber  = `payments`.ornumber
                LEFT JOIN customer ON customer.customerid  = `customer_plans`.customerid
                LEFT JOIN users ON users.userid  = `payments`.userid
                LEFT JOIN stores ON stores.storeid  = `users`.storeid
                WHERE `payments`.is_active = 1";
        

        if(isset($payload['paymentid'])){
            $paymentid  = !empty($payload['paymentid']) ? $payload['paymentid']: "";
            if($paymentid  != ""){
                $sql .= " AND `payments`.paymentid  = '{$paymentid}'";
            }
        }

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
            if($storeid != "All" && $storeid != ""){
                $sql .= " AND `transaction`.storeid = {$storeid}";
            }
        }

        if(isset($payload['status'])){
            $status = !empty($payload['status']) ? $payload['status']: "All";
            if($status != "All" || $status != ""){
                $sql .= " AND `customer_plans`.status = {$status}";
            }
        }


        return  $this->db->query($sql)->result();
    }

    
   
 }
?>