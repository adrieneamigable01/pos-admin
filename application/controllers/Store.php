<?php
    /**
     * @author  Adriene Care Llanos Amigable <adrienecarreamigable01@gmail.com>
     * @version 0.1.0
    */ 
    class Store extends MY_Controller{
        /**
         * Class constructor.
         *
        */
        public function __construct() {
			parent::__construct();
            date_default_timezone_set('Asia/Manila');
            $this->load->model('StoreModel');
            $this->load->library('Response',NULL,'response');
        }
        /**
            * Get the Stores
            * 
            *
            * @return array Returns the _isError define if the request is error or not.
            * reason indicated the system message 
            * data where the data object has 
        */

        public function getStores(){
            /**
             * @var string post data $key
             * @var string session data $accessKey
            */
            $key             = $this->input->get('accessKey');
            $accessKey       = $this->session->userdata('accessKey');

            try{
                //set the where payload
                $where = array(
                    'stores.isActive'=>1
                );
                /** 
                    * Call the store model
                    * then call the getStores method
                    * @param array $where.
                */
                $request = $this->StoreModel->getStores($where);

                $return = array(
                    '_isError'      => false,
                    // 'code'       =>http_response_code(),
                    'reason'        =>'Success',
                    'data'          => $request,
                );
            }catch (Exception $e) {
                //set the server error
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   => $e->getMessage(),
                );
            }
            $this->response->output($return); //return the json encoded data
        }
        /**
            * Add new store
            * 
            *
            * @return array Returns the _isError define if the request is error or not.
            * reason indicated the system message 
            * data where the data object has 
        */

        public function addStore(){
            /**
             * @var string post data $key
             * @var string session data $accessKey
             * @var string post data $storeName
             * @var string post data $contact
             * @var string post data $address
             * @var string post data $email
             * @var string post data $description
            */
            $key             = $this->input->post('accessKey');
            $storeName       = $this->input->post('storeName');
            $contact         = $this->input->post('contact');
            $address         = $this->input->post('address');
            $email           = $this->input->post('email');
            $description     = $this->input->post('description');
            $accessKey       = $this->session->userdata('accessKey');

            if(empty($storeName)){ //check the storename is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Storename',
                );
            }
            else if(empty($contact)){ //check if contact is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Store Contact',
                );
            }
            else{
                try{
                    //set ayload
                    $payload = array(
                        'stores.storeName'    => $storeName,
                        'stores.contact'      => $contact,
                        'stores.address'      => $address,
                        'stores.email'        => $email,
                        'stores.description'  => $description,
                    );
                    /** 
                        * Call the store model
                        * then call the addStore method
                        * @param array $payload.
                    */
                    $request = $this->StoreModel->addStore($payload);
                    if($request > 0 &&  $request!= null){
                        $return = array(
                            '_isError'      => false,
                            // 'code'       =>http_response_code(),
                            'reason'        =>'Successfuly added new store '.$storeName,
                            'data'          => $request
                        );
                    }else{
                        $return = array(
                            '_isError' => true,
                            // 'code'     =>http_response_code(),
                            'reason'   => 'Error',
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
        /**
            * Update a store data
            * 
            *
            * @return array Returns the _isError define if the request is error or not.
            * reason indicated the system message 
            * data where the data object has 
        */

        public function updateStore(){
             /**
             * @var string post data $key
             * @var string session data $accessKey
             * @var string post data $storeid
             * @var string post data $storeName
             * @var string post data $contact
             * @var string post data $address
             * @var string post data $email
             * @var string post data $description
            */
            $storeid         = $this->input->post('storeid');
            $key             = $this->input->post('accessKey');
            $storeName       = $this->input->post('storeName');
            $contact         = $this->input->post('contact');
            $address         = $this->input->post('address');
            $email           = $this->input->post('email');
            $description     = $this->input->post('description');
            $accessKey       = $this->session->userdata('accessKey');

            if(empty($storeName)){ //check store name is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Storename',
                );
            }
            else if(empty($storeid)){ //check store id is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Storeid',
                );
            }
            else if(empty($contact)){ //check store contact is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Store Contact',
                );
            }
            else{
                try{
                    //set payload
                    $payload = array(
                        'stores.storeName'    => $storeName,
                        'stores.contact'      => $contact,
                        'stores.address'      => $address,
                        'stores.email'        => $email,
                        'stores.description'  => $description,
                    );
                    //set where payload
                    $where = array(
                        'stores.storeid' => $storeid
                    );
                    /** 
                        * Call the store model
                        * then call the updateStore method
                        * @param array $payload.
                        * @param array $where.
                    */
                    $request = $this->StoreModel->updateStore($payload,$where);
                    if($request > 0 &&  $request!= null){
                        $return = array(
                            '_isError'      => false,
                            // 'code'       =>http_response_code(),
                            'reason'        =>'Successfuly update store '.$storeName,
                            'data'          => $request
                        );
                    }else{
                       
                        $return = array(
                            '_isError' => true,
                            // 'code'     =>http_response_code(),
                            'reason'   => 'Error',
                        );
                    }
                    
                }catch (Exception $e) {
                     //set server error
                    $return = array(
                        '_isError' => true,
                        // 'code'     =>http_response_code(),
                        'reason'   => $e->getMessage(),
                    );
                }
                
            }
            $this->response->output($return); //return the json encoded data
        }
    }
?>