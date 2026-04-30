<?php
   /**
     * @author  Adriene Care Llanos Amigable <adrienecarreamigable01@gmail.com>
     * @version 0.1.0
    */ 

    class Payment extends MY_Controller{
        /**
            * Class constructor.
            *
        */
        public function __construct() {
			parent::__construct();
            date_default_timezone_set('Asia/Manila');
            $this->load->model('PaymentModel');
            $this->load->library('Response',NULL,'response');
        }
        public function mysqlTQ($arrQuery){
            $arrayIds = array();
            if (!empty($arrQuery)) {
                $this->db->trans_start();
                foreach ($arrQuery as $value) {
                    $this->db->query($value);
                    $last_id = $this->db->insert_id();
                    array_push($arrayIds,$last_id);
                }
                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                } else {
                    $this->db->trans_commit();
                   
                    return $arrayIds;
                }
            }
        }
        /**
            * Get all active suppliers
            * 
            *
            * @return array Returns the _isError define if the request is error or not.
            * reason indicated the system message 
            * data where the data object has 
        */
  
        public function getPayments(){
            /**
             * @var string post data $key
             * @var string session data $accessKey
            */

            
            try{
                $ornumber  = $this->input->get("ornumber");
                $status  = $this->input->get("status");
                
                //set payload
                $payload = array(
                    'ornumber' => $ornumber,
                    'status' => $status,
                );
                /** 
                    * Call the supploer model
                    * then call the getSuppliers method
                    * @param array $payload.
                */
                $request = $this->PaymentModel->getPayments($payload);
                $return = array(
                    '_isError'      => false,
                    // 'code'       =>http_response_code(),
                    'reason'        =>'Success',
                    'data'          => $request,
                );
            }catch (Exception $e) {
                //set server error
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   => $e->getMessage(),
                );
            }
            $this->response->output($return); //return the json encoded data
        }
        public function createPayment(){   

           
            $transQuery         = array();
            $ornumber           = $this->input->post('ornumber');
            $amount             = $this->input->post('amount');
            $payment_type       = $this->input->post('payment_type');
            
            if(empty($ornumber)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'OR is required',
                );
            }
            else if(empty($amount)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Amount is required',
                );
            }else if(empty($payment_type)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Payment type is required',
                );
            }
            else{
                try{
                   
                    $headers = $this->input->request_headers();
                    $token = $headers['Authorization'];
                    if (strpos($token, 'Bearer ') === 0) {
                        $token = substr($token, 7);
                    }
                    $decoded = decode_jwt($token, $this->config->item('jwt_key'));
                    
                    //set ayload
                    $payload = array(
                        'payments.ornumber'         => $ornumber,
                        'payments.amount'           => $amount,
                        'payments.userid'           => $decoded->data->userid,
                        'payments.payment_type'     => $payment_type,
                        'payments.date_added'       => date("Y-m-d H:i:s")
                    );
                    $addCustomerResponse = $this->PaymentModel->createPayment($payload);
                    array_push($transQuery, $addCustomerResponse);
                    $result = array_filter($transQuery);
			        $res = $this->mysqlTQ($result);


                    if($res){
                        $return = array(
                            '_isError'      => false,
                            // 'code'       =>http_response_code(),
                            'reason'        =>'Successfuly added new payment',
                            'data'          => $payload
                        );
                    }else{
                        $return = array(
                            '_isError' => true,
                            // 'code'     =>http_response_code(),
                            'reason'   => 'Error adding payment',
                        );
                    }
                    
                }catch (Exception $e) {
                    //return the server error
                    $return = array(
                        '_isError' => true,
                        // 'code'     =>http_response_code(),
                        'reason'   => $e->getMessage(),
                    );
                }
                
            }
            $this->response->output($return); //echo the json encoded data
        }
        public function updateCustomer(){   

           
            $transQuery         = array();
            $customerid          = $this->input->post('customerid');
            $firstname          = $this->input->post('firstname');
            $middlename         = $this->input->post('middlename');
            $lastname           = $this->input->post('lastname');
            $address            = $this->input->post('address');
            $email              = $this->input->post('email');
            $contact_number     = $this->input->post('contact_number');
            $dateCreated        = date("Y-m-d");

            
            if(empty($customerid)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Customer # is required',
                );
            }
            else if(empty($firstname)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Firstname is required',
                );
            }
            else if(empty($lastname)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Lastname is required',
                );
            }else if(empty($address)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Address is required',
                );
            }else if(empty($contact_number)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Contact number is required',
                );
            }
            else{
                try{
                   
                    $headers = $this->input->request_headers();
                    $token = $headers['Authorization'];
                    if (strpos($token, 'Bearer ') === 0) {
                        $token = substr($token, 7);
                    }
                    $decoded = decode_jwt($token, $this->config->item('jwt_key'));
                    
                    //set ayload
                    $payload = array(
                        'customer.firstName'       => $firstname,
                        'customer.middleName'      => $middlename,
                        'customer.lastName'        => $lastname,
                        'customer.address'         => $address,
                        'customer.email'           => $email,
                        'customer.contact_number'  => $contact_number,
                        'customer.date_added'      => $dateCreated,
                        'customer.storeid'         => $decoded->data->storeid,
                    );
                    $where = array(
                        'customerid' => $customerid,
                    );
                    $editCustomerResponse = $this->CustomerModel->updateCustomer($payload,$where);
                    array_push($transQuery, $editCustomerResponse);
                    $result = array_filter($transQuery);
			        $res = $this->mysqlTQ($result);


                    if($res){
                        $return = array(
                            '_isError'      => false,
                            // 'code'       =>http_response_code(),
                            'reason'        =>'Successfuly update customer',
                            'data'          => $payload
                        );
                    }else{
                        $return = array(
                            '_isError' => true,
                            // 'code'     =>http_response_code(),
                            'reason'   => 'Error updating user',
                        );
                    }
                    
                }catch (Exception $e) {
                    //return the server error
                    $return = array(
                        '_isError' => true,
                        // 'code'     =>http_response_code(),
                        'reason'   => $e->getMessage(),
                    );
                }
                
            }
            $this->response->output($return); //echo the json encoded data
        }
    }
?>