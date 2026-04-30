<?php
   /**
     * @author  Adriene Care Llanos Amigable <adrienecarreamigable01@gmail.com>
     * @version 0.1.0
    */ 

    class Supplier extends MY_Controller{
        /**
            * Class constructor.
            *
        */
        public function __construct() {
			parent::__construct();
            date_default_timezone_set('Asia/Manila');
            $this->load->model('SuppliersModel');
            $this->load->library('Response',NULL,'response');
        }
        /**
            * Get all active suppliers
            * 
            *
            * @return array Returns the _isError define if the request is error or not.
            * reason indicated the system message 
            * data where the data object has 
        */
        public function getSuppliers(){
            /**
             * @var string post data $key
             * @var string session data $accessKey
            */

            $key             = $this->input->get('accessKey');
            $accessKey       = $this->session->userdata('accessKey');

            try{
                //set payload
                $payload = array(
                    'suppliers.isActive' => 1
                );
                /** 
                    * Call the supploer model
                    * then call the getSuppliers method
                    * @param array $payload.
                */
                $request = $this->SuppliersModel->getSuppliers($payload);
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
        /**
            * Add new supplier
            * 
            *
            * @return array Returns the _isError define if the request is error or not.
            * reason indicated the system message 
            * data where the data object has 
        */
        public function addSuppliers(){
            /**
             * @var string post data $key
             * @var string session data $accessKey
             * @var string post data $companyName
             * @var string post data $companyLogo
             * @var string post data $supplierAddress
             * @var string post data $supplierContact
             * @var string post data $description
            */

            $key             = $this->input->post('accessKey');
            $companyName     = $this->input->post('companyName');
            $companyLogo     = $this->input->post('companyLogo');
            $supplierAddress = $this->input->post('supplierAddress');
            $supplierContact = $this->input->post('supplierContact');
            $description     = $this->input->post('description');
            $accessKey       = $this->session->userdata('accessKey');

            if(empty($companyName)){ //check if the company name is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Company Name',
                );
            }else{
                try{
                    //set payload
                    $payload = array(
                        'suppliers.companyName'     => $companyName,
                        'suppliers.companyLogo'     => $companyLogo,
                        'suppliers.supplierAddress' => $supplierAddress,
                        'suppliers.supplierContact' => $supplierContact,
                        'suppliers.description'     => $description,
                    );
                    /** 
                        * Call the menu model
                        * then call the updateMenu method
                        * @param array $payload.
                    */
                    $request = $this->SuppliersModel->addSuppliers($payload);
                    if($request > 0 &&  $request!= null){
                        $return = array(
                            '_isError'      => false,
                            // 'code'       =>http_response_code(),
                            'reason'        =>'Successfuly add new supplier '.$companyName,
                            'data'          => array(
                                'supplierId'     => $request,
                                'companyName'     => $companyName,
                                'companyLogo'     => $companyLogo,
                                'supplierAddress' => $supplierAddress,
                                'supplierContact' => $supplierContact,
                                'description'     => $description,
                                'dateCreated'     => date("Y-m-d H:i:s"),
                            ),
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
        /**
            * Update a supplier
            * 
            *
            * @return array Returns the _isError define if the request is error or not.
            * reason indicated the system message 
            * data where the data object has 
        */
        public function updateSuppliers(){

            /**
             * @var string post data $key
             * @var string session data $accessKey
             * @var string post data $supplierId
             * @var string post data $companyName
             * @var string post data $companyLogo
             * @var string post data $supplierAddress
             * @var string post data $supplierContact
             * @var string post data $description
            */
            
            $key             = $this->input->post('accessKey');
            $supplierId      = $this->input->post('supplierId');
            $companyName     = $this->input->post('companyName');
            $companyLogo     = $this->input->post('companyLogo');
            $supplierAddress = $this->input->post('supplierAddress');
            $supplierContact = $this->input->post('supplierContact');
            $description     = $this->input->post('description');
            $accessKey       = $this->session->userdata('accessKey');

            if(empty($companyName)){ //check company name is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Company Name',
                );
            }else{
                try{
                    //set payload
                    $payload = array(
                        'suppliers.companyName'     => $companyName,
                        'suppliers.companyLogo'     => $companyLogo,
                        'suppliers.supplierAddress' => $supplierAddress,
                        'suppliers.supplierContact' => $supplierContact,
                        'suppliers.description'     => $description,
                    );
                    //set where payload
                    $where = array(
                        'suppliers.supplierId' => $supplierId
                    );
                    /** 
                        * Call the supplier model
                        * then call the updateSuppliers method
                        * @param array $payload.
                        * @param array $where.
                    */
                    $request = $this->SuppliersModel->updateSuppliers($payload,$where);
                    if($request){
                        $return = array(
                            '_isError'      => false,
                            // 'code'       =>http_response_code(),
                            'reason'        =>'Successfuly update supplier '.$companyName,
                            'data'          => array(
                                'supplierId'      => $supplierId,
                                'companyName'     => $companyName,
                                'companyLogo'     => $companyLogo,
                                'supplierAddress' => $supplierAddress,
                                'supplierContact' => $supplierContact,
                                'description'     => $description,
                            ),
                        );
                    }else{
                        $return = array(
                            '_isError' => true,
                            // 'code'     =>http_response_code(),
                            'reason'   => 'Error',
                        );
                    }
                    
                }catch (Exception $e) {
                    //set the server error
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