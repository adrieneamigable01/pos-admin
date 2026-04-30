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
            $this->load->model('TransactionModel');
            $this->load->model('PaymentModel');
            $this->load->model('CustomerModel');
            $this->load->library('Otp',NULL,'otp');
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
        private function getPayables($ornumber){
            $payload = array(
                'ornumber' => $ornumber,
            );
            return  $this->CustomerModel->getCustomerPayables($payload);
        }
        public function generatePaymentNumber(){
            return 'PAYMENT'.date("Ymdhis");
        }
        public function createPayment(){   

           
            $transQuery         = array();
            $ornumber           = $this->input->post('ornumber');
            $amount             = $this->input->post('amount');
            $payment_type       = $this->input->post('payment_type');
            $fromPOS            = $this->input->post('fromPOS');
            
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
            }
            else{
                try{
                   
                    // $headers = $this->input->request_headers();
                    // $token = $headers['Authorization'];
                    // if (strpos($token, 'Bearer ') === 0) {
                    //     $token = substr($token, 7);
                    // }
                    // $decoded = decode_jwt($token, $this->config->item('jwt_key'));
                    

                    $token = $this->input->post('token');
                    $decoded = decode_jwt($token, $this->config->item('jwt_key'));

                    $payables = $this->getPayables($ornumber)[0];
                    $balance = floatval($payables->amount) - floatval($payables->total_payments);

                    $paymentuniqueid           = $this->generatePaymentNumber();
                    //set ayload
                    $payload = array(
                        'payments.ornumber'         => $ornumber,
                        'payments.payment_unique_id' => $paymentuniqueid,
                        'payments.amount'           => $amount,
                        'payments.userid'           => $decoded->data->userid,
                        'payments.payment_type'     => $amount < $balance ? 'Partial Payment' : 'Full Payment',
                        'payments.date_added'       => date("Y-m-d H:i:s")
                    );

                   

                    $addCustomerResponse = $this->PaymentModel->createPayment($payload);
                    array_push($transQuery, $addCustomerResponse);

                    if($fromPOS){

                        $data            = $this->input->post('data');

                        $payload = array(
                            'transaction.transaction_type'      => 'Cash-in',
                            'transaction.transaction_category'  => 'Payment',
                            'transaction.data'                  => $data,
                            'transaction.ornumber'              => $paymentuniqueid,
                            'transaction.total_price'           => $amount,
                            'transaction.amount'                => $amount,
                            'transaction.userid'                => $decoded->data->userid,
                            'transaction.storeid'               => $decoded->data->storeid,
                            'transaction.note'                  => 'Payable payment',
                            'transaction.transactionDate'       => date("Y-m-d H:i:s"),
                        );
                        
                        /** 
                            * Call the store model
                            * then call the addStore method
                            * @param array $payload.
                        */
                        $addTransactionResponse = $this->TransactionModel->addTransaction($payload);
                        array_push($transQuery, $addTransactionResponse['sql']);
                    }
                   

                    if($amount >=  $balance){
                        $fullpaymentPayload = array(
                            'status' => 'completed'
                        );
                        $whereFullPlan = array(
                            'ornumber' => $ornumber,
                        );
                        $addCustomerResponse = $this->CustomerModel->updatePlan($fullpaymentPayload,$whereFullPlan);
                        array_push($transQuery, $addCustomerResponse);
                   
                    }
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
        public function voidPayment(){
            $transQuery         = array();
            $paymentid = $this->input->post("paymentid");
            $otp = $this->input->post("otp");
            if(empty($paymentid)){
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   => 'Empty payment id',
                );
            }else if(empty($otp)){
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   => 'Empty OTP cpde',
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
                    
                    
                    $token = $this->input->post('token');
                    $decoded = decode_jwt($token, $this->config->item('jwt_key'));
                    

                    $payload= array(
                        'userid' => $decoded->data->userid,
                        'email' => $decoded->data->email,
                        'otp' => $otp,
                        'action' => 'delete_payment',
                        'foreign_id' => $paymentid
                    );
                    $validOTP = $this->otp->validate_otp($payload);
                  
                    if($validOTP){
                        
                        $payloadDel = array(
                            'is_active' => 0
                        );
                        $where = array(
                            'paymentid' => $paymentid
                        );
                        $delres = $this->PaymentModel->voidPayment($payloadDel,$where);
                        array_push($transQuery, $delres);

                        
                        $payloadDel2 = array(
                            'isActive' => 0
                        );
                        $where = array(
                            'ornumber' => $this->PaymentModel->getPayments(array('paymentid'=>$paymentid))[0]->payment_unique_id
                        );
                        $delres = $this->TransactionModel->updateTransaction($payloadDel2,$where);
                        array_push($transQuery, $delres);

                        $result = array_filter($transQuery);
                        $res = $this->mysqlTQ($result);

                        if($res){
                            $return = array(
                                '_isError' => false,
                                // 'code'     =>http_response_code(),
                                'reason'   => "Successfuly delete.",
                            );
                        }else{
                            $return = array(
                                '_isError' => true,
                                // 'code'     =>http_response_code(),
                                'reason'   => "Error deleting.",
                            );
                        }
                        
                    }else{
                        $return = array(
                            '_isError' => true,
                            // 'code'     =>http_response_code(),
                            'reason'   => "Invalid or expired OTP.",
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
        public function generateVoidPaymentOTP(){
            
            $paymentid = $this->input->post("paymentid");

            if(empty($paymentid)){
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   => "Empty payment id",
                );
            }else{
                // $headers = $this->input->request_headers();
                // $token = $headers['Authorization'];
                // if (strpos($token, 'Bearer ') === 0) {
                //     $token = substr($token, 7);
                // }
                // $decoded = decode_jwt($token, $this->config->item('jwt_key'));

                $token = $this->input->post('token');
                $decoded = decode_jwt($token, $this->config->item('jwt_key'));
                
               
      
                $payload= array(
                    'userid' => $decoded->data->userid,
                    'email' => $decoded->data->email,
                    'name' => $decoded->data->fullName,
                    'action' => 'delete_payment',
                    'foreign_id' => $this->input->post("paymentid")
                );
                $res = $this->otp->generate_otp($payload);
                if($res){
                    $return = array(
                        '_isError' => false,
                        // 'code'     =>http_response_code(),
                        'reason'   => "Please enter OTP",
                    );
                }else{
                    $return = array(
                        '_isError' => true,
                        // 'code'     =>http_response_code(),
                        'reason'   => "Error sending OTP",
                    );
                }
                
            }

            $this->response->output($return); //echo the json encoded data

        }
        public function validateDeletePaymentOTP(){
            $transQuery         = array();
            $paymentid = $this->input->post("paymentid");
            $otp = $this->input->post("otp");
            if(empty($paymentid)){
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   => 'Empty paymentid id',
                );
            }else if(empty($otp)){
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   => 'Empty OTP cpde',
                );
            }else{
                // $headers = $this->input->request_headers();
                // $token = $headers['Authorization'];
                // if (strpos($token, 'Bearer ') === 0) {
                //     $token = substr($token, 7);
                // }
                // $decoded = decode_jwt($token, $this->config->item('jwt_key'));

                $token = $this->input->post('token');
                $decoded = decode_jwt($token, $this->config->item('jwt_key'));
                
                $payload= array(
                    'userid' => $decoded->data->userid,
                    'email' => $decoded->data->email,
                    'otp' => $otp,
                    'action' => 'delete_payment',
                    'foreign_id' => $paymentid
                );
                $validOTP = $this->otp->validate_otp($payload,0);
              
                if($validOTP){
                    $return = array(
                        '_isError' => false,
                        // 'code'     =>http_response_code(),
                        'reason'   => "Success",
                    );
                }else{
                    $return = array(
                        '_isError' => true,
                        // 'code'     =>http_response_code(),
                        'reason'   => "Invalid or expired OTP.",
                    );
                }
                $this->response->output($return); //echo the json encoded data
            }
        }
    }
?>