<?php
    /**
     * @author  Adriene Care Llanos Amigable <adrienecarreamigable01@gmail.com>
     * @version 0.1.0
    */

    class Inventory extends MY_Controller{
        /**
         * Class constructor.
         *
         */
        public function __construct() {
			parent::__construct();
            date_default_timezone_set('Asia/Manila');
            $this->load->model('InventoryModel');
            $this->load->library('Response',NULL,'response');
        }
        /**
            * Get the inventory of data
            *
            *
            * @return array Returns the _isError define if the request is error or not.
            * reason indicated the system message 
            * data where the data object has 
        */
        public function getInventory(){

            /**
             * @var string post data $key
             * @var string session data $accessKey
            */

            $key             = $this->input->get('accessKey');
            $storeid         = $this->input->get('storeid');
            $accessKey       = $this->session->userdata('accessKey');
            
            //check if the key is empty or not equal to the session accessKey
            try{
                //set the where data
                $where = array(
                    's.isActive'=> 1
                );

                if(!empty($storeid)){
                    $where['s.storeid'] = $storeid;
                }
                /**
                 * Call the get inventory model
                 *
                 * @param array $where.
                */
                $request = $this->InventoryModel->getInventory($where);
                //return a message
                $return = array(
                    '_isError'      => false,
                    // 'code'       =>http_response_code(),
                    'reason'        =>'Success',
                    'data'          => $request,
                    'where'          => $where,
                );
            }catch (Exception $e) {
                //return a catch error
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   => $e->getMessage(),
                );
            }
            $this->response->output($return); //return a json encoded data object
        }
        /**
            * Get the inventory item of data
            *
            *
            * @return array Returns the _isError define if the request is error or not.
            * reason indicated the system message 
            * data where the data object has 
        */
        public function getInventoryItems(){
            /**
             * @var string post data $key
             * @var string post data $productId
             * @var string session data $accessKey
            */
            $key             = $this->input->post('accesskey');
            $productId       = $this->input->post('productId');
            $accessKey       = $this->session->userdata('accessKey');

            //check if the key is not empty or equal to the accesskey of the server
            if(empty($key) || $key != $accessKey){
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty key or accessKey is not valid',
                );
            }elseif(empty($productId)){ //check if the product id is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Product ID',
                );
            }else{
                try{
                    /** 
                        * Call the inventory model
                        * then call the getInventoryItems methid
                        * @param int $productId id of the product.
                    */
                    
                    $request = $this->InventoryModel->getInventoryItems($productId);

                    $return = array(
                        '_isError'      => false,
                        // 'code'       =>http_response_code(),
                        'reason'        =>'Success',
                        'data'          => $request,
                    );
                }catch (Exception $e) {
                    $return = array(
                        '_isError' => true,
                        // 'code'     =>http_response_code(),
                        'reason'   => $e->getMessage(),
                    );
                }
                
            }
            $this->response->output($return); //return json encoded data
        }
    }
?>