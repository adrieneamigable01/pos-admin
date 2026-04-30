<?php
    /**
     * @author  Adriene Care Llanos Amigable <adrienecarreamigable01@gmail.com>
     * @version 0.1.0
    */
    class Menu extends MY_Controller{
        /**
         * Class constructor.
         *
        */
        public function __construct() {
			parent::__construct();
            date_default_timezone_set('Asia/Manila');
            $this->load->model('MenuModel');
            $this->load->library('Response',NULL,'response');
            $this->load->helper('jwt');
        }
        /**
            * Get the menu list
            *
            *
            * @return array Returns the _isError define if the request is error or not.
            * reason indicated the system message 
            * data where the data object has 
        */
        public function getMenu(){
            /**
             * @var string post data $key
             * @var string session data $accessKey
             * @var string post data $menuTypeId
            */
            $key        = $this->input->post('accessKey');
            $menuTypeId   = $this->input->post('menuTypeId');
            $accessKey  = $this->session->userdata('accessKey');
            //check if the menu type id is not empty
            if(empty($menuTypeId)){
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty menu',
                );
            }else{
                try{
                    //set the where param
                    $where = array(
                        'menu.menuTypeId' => $menuTypeId,
                    );
                    /** 
                        * Call the menu model
                        * then call the getMenu method
                        * @param array $where.
                    */
                    $request = $this->MenuModel->getMenu($where);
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
            $this->response->output($return); //echo the json encoded data
        }
        /**
            * Upload
            * 
            *
            * @return bool Returns the _isError define if the request is error or not.
            * reason indicated the system message 
            * data where the data object has 
        */
        public function resize($source, $width, $height)
        {
            $config['image_library'] 	= 'gd2';
            $config['source_image'] 	= $source;
            $config['create_thumb'] 	= FALSE;
            $config['maintain_ratio'] 	= TRUE;
            $config['width']         	= $width;
            $config['height']       	= $height;
            $config['new_image']  		= $source;

            $this->image_lib->initialize($config);
            $this->image_lib->resize();
            echo $this->image_lib->display_errors();
            $this->image_lib->clear();
        }
        public function upload($input = "userfile", $filename = "", $path = "uploads/", $width = 256, $height = 256)
        {
            $config = array(
                'upload_path'     => $path,
                'allowed_types'   => "gif|jpg|png|jpeg",
                'overwrite'       => TRUE,
                'max_size'        => "10000KB",
            );

            if (!empty($filename)) {
                $config['file_name'] = $filename;
            }

            $this->upload->initialize($config);
            $this->upload->do_upload($input);
            echo $this->upload->display_errors();
            $this->resize($path . $filename, $width, $height);
            return true;
        }
        /**
            * Add new menu
            * 
            *
            * @return array Returns the _isError define if the request is error or not.
            * reason indicated the system message 
            * data where the data object has 
        */
        public function addMenu(){
            /**
             * @var string post data $key
             * @var string session data $accessKey
             * @var string post data $menuTypeId
             * @var string post data $menuName
             * @var string post data $price
            */
            $key        = $this->input->post('accessKey');
            $menuTypeId = $this->input->post('menuTypeId');
            $menuName   = $this->input->post('menuName');
            $price      = $this->input->post('price');
            $accessKey  = $this->session->userdata('accessKey');

            //check if the menu type id is not empty
            if(empty($menuTypeId)){
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty menu type',
                );
            }
            else if(empty($menuName)){ //check if the menu name is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty menu name',
                );
            }else if(empty($price)){ //check if the price is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty price',
                );
            }else{
                try{    

                  
                    //set the payload 
                    $payload = array(
                        'menuTypeId' => $this->input->post('menuTypeId'),
                        'menuName' => $this->input->post('menuName'),
                        'price' => $this->input->post('price'),
                    );
                    /** 
                        * Call the menu model
                        * then call the addMenu method
                        * @param array $payload.
                    */

                    if (!empty($_FILES['menu-image']['name'])) {
                        $image = md5(mt_rand());
                        $ext = pathinfo($_FILES['menu-image']['name'], PATHINFO_EXTENSION);
                        $image = $image.'.'.$ext;
                        $payload['image'] = $image;
                        $request = $this->MenuModel->addMenu($payload);
                        // $path = 'uploads/'.$borrower_id.'/';
                        $menuID = $this->db->insert_id();
                        $path = $_SERVER['DOCUMENT_ROOT'] . '/sales_api/uploads/menu/' . $menuID . '/';
               
                        if (!file_exists($path)) {
                            mkdir($path, 0777, true);
                        }
                        $this->upload('menu-image', $image, $path, 323);
                    }else{
                        $request = $this->MenuModel->addMenu($payload);
                    }
                    

                    if($request > 0 || $request != null){
                        $return = array(
                            '_isError'      => false,
                            // 'code'       =>http_response_code(),
                            'reason'        =>'Successfuly add new menu '.$menuName,
                            'data'          => array(
                                'menuId' => $request,
                                'menuTypeId' => $this->input->post('menuTypeId'),
                                'menuName' => $this->input->post('menuName'),
                                'price' => $this->input->post('price'),
                            ),
                        );
                    } else{
                        $return = array(
                            '_isError' => true,
                            // 'code'     =>http_response_code(),
                            'reason'   => 'Error adding data',
                        );
                    }                  
                }catch (Exception $e) {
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
            * Update a menu
            * 
            *
            * @return array Returns the _isError define if the request is error or not.
            * reason indicated the system message 
            * data where the data object has 
        */
        public function updateMenu(){
            /**
             * @var string post data $key
             * @var string session data $accessKey
             * @var string post data $menuTypeId
             * @var string post data $menuName
             * @var string post data $price
             * @var string post data $menuId
            */
            $key        = $this->input->post('accessKey');
            $menuId     = $this->input->post('menuId');
            $menuTypeId = $this->input->post('menuTypeId');
            $menuName   = $this->input->post('menuName');
            $price      = $this->input->post('price');
            $accessKey  = $this->session->userdata('accessKey');

           
            if(empty($menuTypeId)){ //checl if the menu type id is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty menu type',
                );
            }
            else if(empty($menuName)){ //check if the menu name is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty menu name',
                );
            }else if(empty($price)){ //check if the price is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty price',
                );
            }else{
                try{
                    //set the payload
                    $payload = array(
                        'menuTypeId' => $this->input->post('menuTypeId'),
                        'menuName' => $this->input->post('menuName'),
                        'price' => $this->input->post('price'),
                    );
                    //set the where payload
                    $where = array(
                        'menuId' => $menuId,
                    );
                    /** 
                        * Call the menu model
                        * then call the updateMenu method
                        * @param array $payload.
                        * @param array $where.
                    */

                    if (!empty($_FILES['menu-image']['name'])) {
                        $image = md5(mt_rand());
                        $ext = pathinfo($_FILES['menu-image']['name'], PATHINFO_EXTENSION);
                        $image = $image.'.'.$ext;
                        $payload['image'] = $image;
                        $request = $this->MenuModel->updateMenu($payload,$where);
                        // $path = 'uploads/'.$borrower_id.'/';
                        $path = $_SERVER['DOCUMENT_ROOT'] . '/sales_api/uploads/menu/' . $menuId . '/';
               
                        if (!file_exists($path)) {
                            mkdir($path, 0777, true);
                        }
                        $this->upload('menu-image', $image, $path, 323);
                    }else{
                        $request = $this->MenuModel->updateMenu($payload,$where);
                    }
        

                    $return = array(
                        '_isError'      => false,
                        // 'code'       =>http_response_code(),
                        'reason'        =>'Successfuly update menu '.$menuName,
                        'data'          => array(
                            'menuId' => $menuId,
                            'menuTypeId' => $this->input->post('menuTypeId'),
                            'menuName' => $this->input->post('menuName'),
                            'price' => $this->input->post('price'),
                        ),
                    );
                    
                }catch (Exception $e) {
                    //set the catch error from the server
                    $return = array(
                        '_isError' => true,
                        // 'code'     =>http_response_code(),
                        'reason'   => $e->getMessage(),
                    );
                }
                
            }
            $this->response->output($return); //reurn the json encoded ata
        }
        /**
            * Get all menu type that is active
            * 
            *
            * @return array Returns the _isError define if the request is error or not.
            * reason indicated the system message 
            * data where the data object has 
        */
        public function getMenuType(){
            /**
             * @var string post data $key
             * @var string session data $accessKey
            */
            $key        = $this->input->get('accessKey');
            $accessKey  = $this->session->userdata('accessKey');

            try{
                /** 
                    * Call the menu model
                    * then call the getMenuType method
                */
                $request = $this->MenuModel->getMenuType();

                $return = array(
                    '_isError'      => false,
                    // 'code'       =>http_response_code(),
                    'reason'        =>'Successfuly',
                    'data'          => $request,
                );
                
            }catch (Exception $e) {
                //set the server eror
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   => $e->getMessage(),
                );
            }
            $this->response->output($return); //return the json encoded data
        }
        /**
            * Add new menu type
            * 
            *
            * @return array Returns the _isError define if the request is error or not.
            * reason indicated the system message 
            * data where the data object has 
        */
        public function addMenuType(){
            /**
             * @var string post data $key
             * @var string session data $menuType
             * @var string post data $menuTypeId
            */
            $key        = $this->input->post('accessKey');
            $menuType   = $this->input->post('menuType');
            $accessKey  = $this->session->userdata('accessKey');

           
            if(empty($menuType)){ //check if the menu type is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty menu name',
                );
            }else{
                try{
                    //set the payload
                    $payload = array(
                        'menuType' => $this->input->post('menuType'),
                    );
                    /** 
                        * Call the menu model
                        * then call the addMenuType method
                        * @param array $payload.
                    */
                    $request = $this->MenuModel->addMenuType($payload);

                    if($request > 0 && $request != null){
                        $return = array(
                            '_isError'      => false,
                            // 'code'       =>http_response_code(),
                            'reason'        =>'Successfuly add new menu type '.$menuType,
                            'data'          => array(
                                'menuTypeId'   => $request,
                                'menuType'      => $this->input->post('menuType'),
                                'dateCreated'   => date('Y-m-d H:i:s'),
                            ),
                        );
                    } else{
                        $return = array(
                            '_isError' => true,
                            // 'code'     =>http_response_code(),
                            'reason'   => 'Error adding data',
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
        /**
            * Update a menu type
            * 
            *
            * @return array Returns the _isError define if the request is error or not.
            * reason indicated the system message 
            * data where the data object has 
        */
        public function updateMenuType(){
            /**
             * @var string post data $key
             * @var string session data $accessKey
             * @var string post data $menuTypeId
             * @var string post data $menuType
            */

            $key        = $this->input->post('accessKey');
            $menuTypeId  = $this->input->post('menuTypeId');
            $menuType   = $this->input->post('menuType');
            $accessKey  = $this->session->userdata('accessKey');

           
            if(empty($menuType)){ //check if the menu type is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty menu name',
                );
            }else if(empty($menuTypeId)){ //check if the menu type id is not empty

                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty id',
                );

            }else{

                try{
                    //set the where payload
                    $where = array(
                        'menuTypeId'=> $menuTypeId,
                    );
                    //set the data payload
                    $payload = array(
                        'menuType' => $this->input->post('menuType'),
                    );
                    
                    /** 
                        * Call the menu model
                        * then call the updateMenuType method
                        * @param array $payload.
                        * @param array $where.
                    */
                    $request = $this->MenuModel->updateMenuType($payload,$where);

                    if($request > 0 && $request != null){
                        $return = array(
                            '_isError'      => false,
                            // 'code'       =>http_response_code(),
                            'reason'        =>'Successfuly update menu type to '.$menuType,
                            'data'          => array(
                                'menuTypeId'   => $menuTypeId,
                                'menuType'      => $this->input->post('menuType'),
                            ),
                        );
                    } else{
                        $return = array(
                            '_isError' => true,
                            // 'code'     =>http_response_code(),
                            'reason'   => 'Error update data',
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
            $this->response->output($return); //return the json encode data
        }
    }
?>