<?php
   /**
     * @author  Adriene Care Llanos Amigable <adrienecarreamigable01@gmail.com>
     * @version 0.1.0
    */ 

    class Customer extends MY_Controller{
        /**
            * Class constructor.
            *
        */
        public function __construct() {
			parent::__construct();
            date_default_timezone_set('Asia/Manila');
            $this->load->model('CustomerModel');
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
        public function getCustomer(){
            /**
             * @var string post data $key
             * @var string session data $accessKey
            */

            
            try{
                $storeid  = $this->input->get("storeid");
                $customerid  = $this->input->get("customerid");
                
                //set payload
                $payload = array(
                    'storeid' => $storeid,
                    'customerid' => $customerid
                );
                /** 
                    * Call the supploer model
                    * then call the getSuppliers method
                    * @param array $payload.
                */
                $request = $this->CustomerModel->getCustomer($payload);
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
        public function getCustomerPayables(){
            /**
             * @var string post data $key
             * @var string session data $accessKey
            */

            
            try{
                $storeid  = $this->input->get("storeid");
                $customerid  = $this->input->get("customerid");
                $ornumber  = $this->input->get("ornumber");
                $status  = $this->input->get("status");
                
                
                //set payload
                $payload = array(
                    'storeid' => $storeid,
                    'customerid' => $customerid,
                    'ornumber' => $ornumber,
                    'status' => $status,
                );
                /** 
                    * Call the supploer model
                    * then call the getSuppliers method
                    * @param array $payload.
                */
                $request = $this->CustomerModel->getCustomerPayables($payload);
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
        public function createCustomer(){   

           
            $transQuery         = array();
            $firstname          = $this->input->post('firstname');
            $middlename         = $this->input->post('middlename');
            $lastname           = $this->input->post('lastname');
            $address            = $this->input->post('address');
            $email              = $this->input->post('email');
            $contact_number     = $this->input->post('contact_number');
            $storeid     = $this->input->post('storeid');
            $dateCreated        = date("Y-m-d");

            
            if(empty($firstname)){ //check the data is not empty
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
            else if(empty($storeid)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'storeid is required',
                );
            }
            else{
                try{
                   
                    // $headers = $this->input->request_headers();
                    // $token = $headers['Authorization'];
                    // if (strpos($token, 'Bearer ') === 0) {
                    //     $token = substr($token, 7);
                    // }
                    // $decoded = decode_jwt($token, $this->config->item('jwt_key'));
                    
                    //set ayload
                    $payload = array(
                        'customer.firstName'       => $firstname,
                        'customer.middleName'      => $middlename,
                        'customer.lastName'        => $lastname,
                        'customer.address'         => $address,
                        'customer.email'           => $email,
                        'customer.contact_number'  => $contact_number,
                        'customer.date_added'      => $dateCreated,
                        'customer.storeid'         => $storeid,
                    );
                    $addCustomerResponse = $this->CustomerModel->addCustomer($payload);
                    array_push($transQuery, $addCustomerResponse);
                    $result = array_filter($transQuery);
			        $res = $this->mysqlTQ($result);


                    if($res){
                        $return = array(
                            '_isError'      => false,
                            // 'code'       =>http_response_code(),
                            'reason'        =>'Successfuly added new customer',
                            'data'          => $payload
                        );
                    }else{
                        $return = array(
                            '_isError' => true,
                            // 'code'     =>http_response_code(),
                            'reason'   => 'Error adding user',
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
            $storeid     = $this->input->post('storeid');
            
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
            else if(empty($storeid)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Store id number is required',
                );
            }
            else{
                try{
                   
                    // $headers = $this->input->request_headers();
                    // $token = $headers['Authorization'];
                    // if (strpos($token, 'Bearer ') === 0) {
                    //     $token = substr($token, 7);
                    // }
                    // $decoded = decode_jwt($token, $this->config->item('jwt_key'));
                    
                    //set ayload
                    $payload = array(
                        'customer.firstName'       => $firstname,
                        'customer.middleName'      => $middlename,
                        'customer.lastName'        => $lastname,
                        'customer.address'         => $address,
                        'customer.email'           => $email,
                        'customer.contact_number'  => $contact_number,
                        'customer.date_added'      => $dateCreated,
                        'customer.storeid'         => $storeid,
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
        public function updatePayablesDue(){   

           
            $transQuery         = array();
            $ornumber          = $this->input->post('ornumber');
            $due_date          = $this->input->post('due_date');

            
            if(empty($ornumber)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'OR # is required',
                );
            }
            else if(empty($due_date)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Due date is required',
                );
            }
            else{
                try{
                   
                    // $headers = $this->input->request_headers();
                    // $token = $headers['Authorization'];
                    // if (strpos($token, 'Bearer ') === 0) {
                    //     $token = substr($token, 7);
                    // }
                    // $decoded = decode_jwt($token, $this->config->item('jwt_key'));
                    
                    //set ayload
                    $payload = array(
                        'customer_plans.due_date'      => $due_date,
                    );
                    $where = array(
                        'ornumber' => $ornumber,
                    );
                    $editCustomerPayables = $this->CustomerModel->updatePayablesDue($payload,$where);
                    array_push($transQuery, $editCustomerPayables);
                    $result = array_filter($transQuery);
			        $res = $this->mysqlTQ($result);


                    if($res){
                        $return = array(
                            '_isError'      => false,
                            // 'code'       =>http_response_code(),
                            'reason'        =>'Successfuly update payables',
                            'data'          => $payload
                        );
                    }else{
                        $return = array(
                            '_isError' => true,
                            // 'code'     =>http_response_code(),
                            'reason'   => 'Error updating payables',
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