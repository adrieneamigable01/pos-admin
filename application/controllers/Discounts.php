<?php
    /**
     * Discounts Controller
     * Author: Adriene Carre Amigable
     * Date Created : 6/12/2020
     * Version: 0.0.1
     */
    class Discounts extends CI_Controller{
        public function __construct() {
			parent::__construct();
            date_default_timezone_set('Asia/Manila');
            $this->load->model("DiscountsModel");
            $this->load->library('Response',NULL,'response');
        }
        /** 
         * Display
         * This function is only for display
        */
        // public function index(){

        //     $data['extra_scripts'] = array(
        //         base_url().'assets/js/pos.js',
        //     );

        //     $data['title'] = 'Point of Sale';
        //     $this->load->view('header/dashboard_header',$data);
        //     // $this->load->view('sidebar/dashboard_sidebar');
        //     $this->load->view('topbar/dashboard_topbar');
        //     $this->load->view('pos_content/pos');
        //     $this->load->view('footer/dashboard_footer');
        // }
        public function getDiscounts(){
            $key             = $this->input->get('accessKey');
            $accessKey       = $this->session->userdata('accessKey');

            // if(5 != 5){  //check if the key is not empty or match the accesskey of the server
            try{
                /** 
                    * Call the supploer model
                    * then call the getSuppliers method
                    * @param array $payload.
                */
                $request = $this->DiscountsModel->getDiscounts();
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

            $this->response->output($return);
        }
    }
?>