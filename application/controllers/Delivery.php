<?php
   /**
     * @author  Adriene Care Llanos Amigable <adrienecarreamigable01@gmail.com>
     * @version 0.1.0
    */ 

    class Delivery extends MY_Controller{
        /**
            * Class constructor.
            *
        */
        public function __construct() {
			parent::__construct();
            date_default_timezone_set('Asia/Manila');
            $this->load->model('DeliveryModel');
            $this->load->model('CustomerModel');
            $this->load->library('Response',NULL,'response');
        }
        function countSpaces($string) {
            // Count spaces in the string
            return substr_count($string, ' ');
        }
       
        public function addDelvery(){   

           
            $transQuery             = array();
            $deliver_customerid     = $this->input->post('deliver_customerid');
            $delivery_date          = $this->input->post('delivery_date');
            $delivery_note          = $this->input->post('delivery_note');
            $delivery_contact       = $this->input->post('delivery_contact');
            $delivery_address       = $this->input->post('delivery_address');
            $delivery_fee           = $this->input->post('delivery_fee');
            $order                  = $this->input->post('order');
            if(empty($deliver_customerid)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Customer is required',
                );
            }
            else if(empty($delivery_date)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Date is required',
                );
            }else if(empty($delivery_note)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Note is required',
                );
            }else if(empty($delivery_contact)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Contact is required',
                );
            }else if(empty($delivery_address)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Address is required',
                );
            }
            else if(empty($delivery_fee)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Delivery is required',
                );
            }
            else if(empty($order)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Order items is required',
                );
            }
            else{
                try{
                   
                    $this->db->trans_start();
                    
                    $token = $this->input->post('token');
                    $decoded = decode_jwt($token, $this->config->item('jwt_key'));

                    if (!is_int($deliver_customerid)) {
                        $firstname = '';
                        $lastname = '';
                       
                        $lastSpacePos = strrpos($deliver_customerid, ' ');
    
                        if ($lastSpacePos === false) {
                            // No space found, return the original string as the only part
                           $firstname = $deliver_customerid;
                        }else{
                            $firstname = substr($string, 0, $lastSpacePos);
                            $lastname = substr($string, $lastSpacePos + 1);
                      
                        }

                        $payload = array(
                            'deliver_customerid'      => $deliver_customerid,
                            'delivery_date'           => $delivery_date,
                            'delivery_note'           => $delivery_note,
                            'contact_number'          => $delivery_contact,
                            'address'                 => $delivery_address,
                            'storeid'                 => $decoded->data->storeid
                        );

                        $addCustome = $this->CustomerModel->addCustomer();
                        $this->db->query($addCustome);
                        $deliver_customerid = $this->db->insert_id();
                    }

                    $payload = array(
                        'deliver_customerid'      => $deliver_customerid,
                        'delivery_date'           => $delivery_date,
                        'delivery_note'           => $delivery_note,
                        'delivery_contact'        => $delivery_contact,
                        'delivery_address'        => $delivery_address,
                        'delivery_fee'            => $delivery_fee,
                        'order'                   => $order,
                        'storeid'                 => $decoded->data->storeid
                    );
                    $addDeliveryResponse = $this->DeliveryModel->addDelivery($payload);
                    $this->db->query($addDeliveryResponse);

                    if ($this->CI->db->trans_status() === FALSE) {
                        $this->CI->db->trans_rollback();
                        $return = array(
                            '_isError' => true,
                            // 'code'     =>http_response_code(),
                            'reason'   => 'Error adding user',
                        );
                    } else {
                        $this->CI->db->trans_commit();
                        $return = array(
                            '_isError'      => false,
                            // 'code'       =>http_response_code(),
                            'reason'        =>'Successfuly added new user',
                            'data'          => $payload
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
        public function updateUser(){   

           
            $transQuery         = array();
            $userid             = $this->input->post('userId');
            $firstName          = $this->input->post('firstName');
            $middleName         = $this->input->post('middleName');
            $lastName           = $this->input->post('lastName');
            $birthdate          = $this->input->post('birthdate');
            $email              = $this->input->post('email');
            $mobile             = $this->input->post('mobile');
            $userType           = $this->input->post('userType');
            $storeid            = $this->input->post('storeid');
            $role               = $this->input->post('role');
            $dateCreated        = date("Y-m-d");

            
            $username           = $this->generateUsername($firstName.' '.$lastName);
            $hashpassword       = $this->generateHashPassword($lastName, $this->config->item('password_key'));

            if(empty($userid)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'User id is required',
                );
            }
            else if(empty($firstName)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Firstname is required',
                );
            }
            else if(empty($lastName)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Lastname is required',
                );
            }else if(empty($birthdate)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Birthdate is required',
                );
            }else if(empty($userType)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Usertype is required',
                );
            }else if(empty($storeid)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Store is required',
                );
            }else if(empty($role)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Role is required',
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
                        'users.firstName'       => $firstName,
                        'users.middleName'      => $middleName,
                        'users.lastName'        => $lastName,
                        'users.userName'        => $username,
                        'users.password'        => $hashpassword,
                        'users.birthdate'       => $birthdate,
                        'users.email'           => $email,
                        'users.mobile'          => $mobile,
                        'users.userType'        => $userType,
                        'users.dateCreated'     => $dateCreated,
                        'users.storeid'         => $storeid,
                        'users.role'            => $role,
                    );
                    $where = array(
                        'userId' => $userid,
                    );
                    $addUserResponse = $this->UserModel->updateUser($payload,$where);
                    array_push($transQuery, $addUserResponse);
                    $result = array_filter($transQuery);
			        $res = $this->mysqlTQ($result);


                    if($res){
                        $return = array(
                            '_isError'      => false,
                            // 'code'       =>http_response_code(),
                            'reason'        =>'Successfuly update user',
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