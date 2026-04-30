<?php
    /**
     * @author  Adriene Care Llanos Amigable <adrienecarreamigable01@gmail.com>
     * @version 0.1.0
    */ 

    class Product extends MY_Controller{
        /**
         * Class constructor.
         *
        */
        public function __construct() {
			parent::__construct();
            date_default_timezone_set('Asia/Manila');
            $this->load->model('ProductModel');
            $this->load->library('Uuid',NULL,'uuid');
            $this->load->library('Response',NULL,'response');
        }
        /**
            * Get All Products
            * 
            *
            * @return array Returns the _isError define if the request is error or not.
            * reason indicated the system message 
            * data where the data object has 
        */
        public function getProducts(){
            /**
             * @var string post data $key
             * @var string session data $accessKey
            */
            

            try{
                //set the payload dat
                $payload = array(
                    'products.isActive' => 1
                );
                /** 
                    * Call the product model
                    * then call the getProducts method
                    * @param array $payload.
                */
                $productid           = $this->input->get('productid');
                $productTypeId       = $this->input->get('productTypeId');
                $where = array();
                if(!empty($productid)){
                    $where['productid'] = $productid;
                }
                if(!empty($productTypeId)){
                    $where['products.productTypeId'] = $productTypeId;
                }

           

                

                $request = $this->ProductModel->getProducts($payload,$where);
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
        public function getMixProducts(){
            /**
             * @var string post data $key
             * @var string session data $accessKey
            */
            

            try{
                //set the payload dat
                $payload = array(
                    'mix_products.isActive' => 1
                );
                /** 
                    * Call the product model
                    * then call the getProducts method
                    * @param array $payload.
                */
                $mixproductid            = $this->input->get('v');
                $productid           = $this->input->get('productid');
                $productTypeId       = $this->input->get('productTypeId');
                $where = array();
                
                if(!empty($productTypeId)){
                    $where['mix_products.productTypeId'] = $productTypeId;
                }
                if(!empty($mixproductid )){
                    $where['mix_products.mixproductid '] = $mixproductid ;
                }

           

                

                $request = $this->ProductModel->getMixProducts($payload,$where);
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
            * Get All Product Type
            * 
            *
            * @return array Returns the _isError define if the request is error or not.
            * reason indicated the system message 
            * data where the data object has 
        */
        public function getProductType(){
            /**
             * @var string post data $key
             * @var string session data $accessKey
            */
            $key             = $this->input->get('accessKey');
            $accessKey       = $this->session->userdata('accessKey');

            try{
                /** 
                    * Call the product model
                    * then call the getProductType method
                */
                $request = $this->ProductModel->getProductType();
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
            $this->response->output($return); //retrn the json encoded data
        }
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
            * Add new product
            * 
            *
            * @return array Returns the _isError define if the request is error or not.
            * reason indicated the system message 
            * data where the data object has 
        */
        public function addProduct(){
            /**
             * @var string post data $store
             * @var string post data $product
             * @var string post data $supllier
             * @var string post data $price
             * @var string post data $discount
             * @var string post data $quantity
             * @var string post data $label
             * @var string post data $description
             * @var string post data $expirationDate
             * @var string post data $barCode
            */
            $product_name    = $this->input->post('product_name');
            $productTypeId   = $this->input->post('productTypeId');
            $restock_quantity   = $this->input->post('restock_quantity');
            $productCode   = $this->input->post('productCode');
            $length = $this->input->post("length");
            $width  = $this->input->post("width");
            $thickness  = $this->input->post("thickness");
            $mix_components_ids  = $this->input->post("mix_components_ids");
            
            
           

            if(empty($product_name)){ //check if store is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Product Name',
                );
            }
            else if(empty($productTypeId)){ //check if product is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Product Type',
                );
            }
            else if(empty($restock_quantity)){ //check if product is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty restock quantity',
                );
            }
            
            else{
                try{
                    $this->db->trans_start();
                    $productId = 0;
                    // 
                    //set the payload
                    $payload = array(
                        'products.product_name'        => $product_name,
                        'products.productTypeId'       => $productTypeId,
                        'products.restock_quantity'     => $restock_quantity,
                        'products.productCode'          => $productCode,
                        
                    );

                    if(!empty($mix_components_ids)){
                        $payload['mix_components_ids'] = $mix_components_ids;
                    }
                    /** 
                        * Call the product model
                        * then call the addProduct method
                        * @param array $payload.
                    */
                    $addProductQuery = $this->ProductModel->addProduct($payload);
                    $this->db->query($addProductQuery);
                    $productId = $this->db->insert_id();


                    if(!empty($length) && !empty($width) && !empty($thickness) && $productId != 0){
                      
                        $dimension_payload = array(
                            'productid'     => $productId,
                            'length'        => $length,
                            'width'         => $width,
                            'thickness'     => $thickness,
                        );
                        $addProductDimensionSql = $this->ProductModel->addProductDimension($dimension_payload);
                        $this->db->query($addProductDimensionSql);

                    }



                    if ($this->db->trans_status() === FALSE) {
                        $this->db->trans_rollback();

                        $return = array(
                            '_isError' => true,
                            // 'code'     =>http_response_code(),
                            'reason'   => 'Error',
                        );
                        
                    } else {
                        $this->db->trans_commit();

                        if (!empty($_FILES['product-image']['name'])) {

                            $image = md5(mt_rand());
                            $ext = pathinfo($_FILES['product-image']['name'], PATHINFO_EXTENSION);
                            $image = $image . '.' . $ext;

                            $path = $_SERVER['DOCUMENT_ROOT'] . '/mikkostore_api/uploads/product/' . $productId . '/';

                            if (!file_exists($path)) {
                                mkdir($path, 0777, true);
                            }

                            $uploadSuccess = $this->upload('product-image', $image, $path, 323);

                            if ($uploadSuccess) {

                                // ✅ Save relative path (recommended)
                                $imagePath = 'uploads/product/' . $productId . '/' . $image;

                                // ✅ Update product image in DB
                                $this->db->where('productid', $productId);
                                $this->db->update('products', [
                                    'image' => $imagePath
                                ]);
                            }
                        }


                        $return = array(
                            '_isError'      => false,
                            // 'code'       =>http_response_code(),
                            'reason'        =>'Successfuly add new product',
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
            $this->response->output($return); //return the json encoded data
        }
        

        private function getInitials($text) {
            // Remove any leading or trailing whitespace
            $text = trim($text);
        
            // Initialize an empty string to hold the initials
            $initials = '';
        
            // Check if text is not empty
            if (!empty($text)) {
                // Get the first letter of the entire text
                $initials .= strtoupper($text[0]);
        
                // Split the text into words based on whitespace
                $words = explode(' ', $text);
        
                // Loop through each word starting from the second word
                foreach ($words as $word) {
                    // Get the first character of each word and convert it to uppercase
                    if (!empty($word)) {
                        $initials .= strtoupper($word[0]);
                    }
                }
            }
        
            return $initials;
        }
        public function generateRandomProducts(){
            // Initialize a cURL session
            $ch = curl_init();

            // Set the URL for the cURL request
            curl_setopt($ch, CURLOPT_URL, "https://microsoftedge.github.io/Demos/json-dummy-data/512KB.json");

            // Set cURL options
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HEADER, false);

            // Execute the cURL request
            $response = curl_exec($ch);

            // Check for errors
            if (curl_errno($ch)) {
                echo 'cURL Error: ' . curl_error($ch);
            } else {
                // Decode the JSON response
                $data = json_decode($response, true);

                // Check if decoding was successful
                if (json_last_error() === JSON_ERROR_NONE) {
                    foreach ($data as $key => $value) {
                        $payload = array(
                            'products.product_name'        => $value['name'],
                            'products.productTypeId'       => rand(1,4),
                            'products.restock_quantity'    => 10,
                            'products.productCode'    => $this->getInitials($value['name']),
                        );
                        $request = $this->ProductModel->addProduct($payload);
                    }
                } else {
                    echo 'JSON Decode Error: ' . json_last_error_msg();
                }
            }

            // Close the cURL session
            curl_close($ch);
        }
        /**
            * Add new product type
            * 
            *
            * @return array Returns the _isError define if the request is error or not.
            * reason indicated the system message 
            * data where the data object has 
        */
        public function addProductType(){
            /**
             * @var string post data $key
             * @var string session data $accessKey
             * @var string post data $description
             * @var string post data $accessKey
            */
            $key             = $this->input->post('accessKey');
            $productType     = $this->input->post('productType');
            $description     = $this->input->post('description');
            $accessKey       = $this->session->userdata('accessKey');

            if(empty($productType)){ //check if the product type is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Store Name',
                );
            }
            else{
                try{
                    //set the payload
                    $payload = array(
                        'product_type.productType'       => $productType,
                        'product_type.description'       => $description,
                    );
                    /** 
                        * Call the product model
                        * then call the addProductType method
                        * @param array $payload.
                    */
                    $request = $this->ProductModel->addProductType($payload);
                    if($request > 0 &&  $request!= null){
                        $return = array(
                            '_isError'      => false,
                            // 'code'       =>http_response_code(),
                            'reason'        =>'Successfuly add new product type '.$productType,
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
                    //set the serverer error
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
            * Update a prouduct type
            * 
            *
            * @return array Returns the _isError define if the request is error or not.
            * reason indicated the system message 
            * data where the data object has 
        */
        public function updateProductType(){
            /**
             * @var string post data $key
             * @var string session data $accessKey
             * @var string post data $productTypeId
             * @var string post data $productType
             * @var string post data $description
            */
            $key             = $this->input->post('accessKey');
            $productTypeId   = $this->input->post('productTypeId');
            $productType     = $this->input->post('productType');
            $description     = $this->input->post('description');
            $accessKey       = $this->session->userdata('accessKey');

            if(empty($productType)){ //check if the product is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Product Type',
                );
            }
            else if(empty($productTypeId)){ //check if the product type id is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Product Type Id',
                );
            }
            else{
                try{
                    //set the payload
                    $payload = array(
                        'product_type.productType'       => $productType,
                        'product_type.description'       => $description,
                        'product_type.lastDateUpdated'   => date('Y-m-d'),
                    );
                    //set the where payload
                    $where = array(
                        'product_type.productTypeId'       => $productTypeId,
                    );
                    /** 
                        * Call the prpoduct model
                        * then call the updateProductType method
                        * @param array $payload.
                        * @param array $where.
                    */
                    $request = $this->ProductModel->updateProductType($payload,$where);

                    if($request > 0 &&  $request!= null){
                        $return = array(
                            '_isError'      => false,
                            // 'code'       =>http_response_code(),
                            'reason'        =>'Successfuly updated product type '.$productType,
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
            * Update a product
            * 
            *
            * @return array Returns the _isError define if the request is error or not.
            * reason indicated the system message 
            * data where the data object has 
        */
        // public function updateProduct(){
        //     /**
        //      * @var string post data $key
        //      * @var string session data $accessKey
        //      * @var string post data $productId
        //      * @var string post data $store
        //      * @var string post data $product
        //      * @var string post data $supllier
        //      * @var string post data $price
        //      * @var string post data $discount
        //      * @var string post data $quantity
        //      * @var string post data $label
        //      * @var string post data $description
        //      * @var string post data $expirationDate
        //      * @var string post data $barCode
        //     */
        //     $productid     = $this->input->post('productid');
        //     $product_name    = $this->input->post('product_name');
        //     $productTypeId   = $this->input->post('productTypeId');
        //     $restock_quantity   = $this->input->post('restock_quantity');
        //     $productCode   = $this->input->post('productCode');
        //     if(empty($productid)){ //check if store is not empty
        //         $return = array(
        //             '_isError' => true,
        //             // 'code'     =>http_response_code(),
        //             'reason'   =>'Empty Product #',
        //         );
        //     }

        //     else if(empty($product_name)){ //check if store is not empty
        //         $return = array(
        //             '_isError' => true,
        //             // 'code'     =>http_response_code(),
        //             'reason'   =>'Empty Product Name',
        //         );
        //     }
        //     else if(empty($productTypeId)){ //check if product is not empty
        //         $return = array(
        //             '_isError' => true,
        //             // 'code'     =>http_response_code(),
        //             'reason'   =>'Empty Product Type',
        //         );
        //     }
        //     else if(empty($restock_quantity)){ //check if product is not empty
        //         $return = array(
        //             '_isError' => true,
        //             // 'code'     =>http_response_code(),
        //             'reason'   =>'Empty restock quantity',
        //         );
        //     }
            
        //     else{
        //         try{
        //             //set the payload
        //             $payload = array(
        //                 'products.product_name'        => $product_name,
        //                 'products.productTypeId'       => $productTypeId,
        //                 'products.restock_quantity'     => $restock_quantity,
        //                 'products.productCode'          => $productCode,
        //             );
        //             //set the where payload
        //             $where = array(
        //                 'products.productid' => $productid,
        //             );
        //             /** 
        //                 * Call the menu model
        //                 * then call the updateMenu method
        //                 * @param array $payload.
        //                 * @param array $where.
        //             */
                  
        //             if (!empty($_FILES['product-image']['name'])) {
        //                 $image = md5(mt_rand());
        //                 $ext = pathinfo($_FILES['product-image']['name'], PATHINFO_EXTENSION);
        //                 $image = $image.'.'.$ext;
        //                 $payload['image'] = $image;
        //                 $request = $this->ProductModel->updateProduct($payload,$where);
        //                 // $path = 'uploads/'.$borrower_id.'/';
        //                 $path = $_SERVER['DOCUMENT_ROOT'] . '/sales_api/uploads/product/' . $productid . '/';
               
        //                 if (!file_exists($path)) {
        //                     mkdir($path, 0777, true);
        //                 }
        //                 $this->upload('product-image', $image, $path, 323);
        //             }else{
        //                 $request = $this->ProductModel->updateProduct($payload,$where);
        //             }
        //             if($request > 0 &&  $request!= null){
        //                 $return = array(
        //                     '_isError'      => false,
        //                     // 'code'       =>http_response_code(),
        //                     'reason'        =>'Successfuly update product',
        //                     'data'          => $request
        //                 );
        //             }else{
        //                 $return = array(
        //                     '_isError' => true,
        //                     // 'code'     =>http_response_code(),
        //                     'reason'   => 'Error',
        //                 );
        //             }
                    
        //         }catch (Exception $e) {
        //             //set the server error
        //             $return = array(
        //                 '_isError' => true,
        //                 // 'code'     =>http_response_code(),
        //                 'reason'   => $e->getMessage(),
        //             );
        //         }
                
        //     }
        //     $this->response->output($return); //return the json encoded data
        // }
        public function updateProduct(){

            $productid          = $this->input->post('productid');
            $product_name       = $this->input->post('product_name');
            $productTypeId      = $this->input->post('productTypeId');
            $restock_quantity   = $this->input->post('restock_quantity');
            $productCode        = $this->input->post('productCode');

            if(empty($productid)){
                $return = ['_isError' => true, 'reason' => 'Empty Product #'];
            }
            else if(empty($product_name)){
                $return = ['_isError' => true, 'reason' => 'Empty Product Name'];
            }
            else if(empty($productTypeId)){
                $return = ['_isError' => true, 'reason' => 'Empty Product Type'];
            }
            else if(empty($restock_quantity)){
                $return = ['_isError' => true, 'reason' => 'Empty restock quantity'];
            }
            else{
                try{

                    $payload = [
                        'products.product_name'      => $product_name,
                        'products.productTypeId'     => $productTypeId,
                        'products.restock_quantity'  => $restock_quantity,
                        'products.productCode'       => $productCode,
                    ];

                    $where = [
                        'products.productid' => $productid,
                    ];

                    // ✅ HANDLE IMAGE UPLOAD FIRST
                    if (!empty($_FILES['product-image']['name'])) {

                        $image = md5(mt_rand());
                        $ext = pathinfo($_FILES['product-image']['name'], PATHINFO_EXTENSION);
                        $image = $image . '.' . $ext;

                        $path = $_SERVER['DOCUMENT_ROOT'] . '/mikkostore_api/uploads/product/' . $productid . '/';

                        if (!file_exists($path)) {
                            mkdir($path, 0777, true);
                        }

                        $uploadSuccess = $this->upload('product-image', $image, $path, 323);

                        if ($uploadSuccess) {

                            // ✅ Save FULL relative path

                            $payload['products.image'] = $image;

                            // 🔥 OPTIONAL: delete old image
                            $old = $this->db->get_where('products', ['productid' => $productid])->row();
                            if (!empty($old->image)) {
                                $oldPath = $old->image;
                                if (file_exists($oldPath)) {
                                    @unlink($oldPath);
                                }
                            }

                        } else {
                            $return = [
                                '_isError' => true,
                                'reason'   => 'Image upload failed'
                            ];
                            $this->response->output($return);
                            return;
                        }
                    }

                    // ✅ UPDATE PRODUCT
                    $request = $this->ProductModel->updateProduct($payload, $where);

                    if($request > 0){
                        $return = [
                            '_isError' => false,
                            'reason'   => 'Successfully updated product',
                            'data'     => $request
                        ];
                    }else{
                        $return = [
                            '_isError' => true,
                            'reason'   => 'No changes or update failed',
                        ];
                    }

                }catch (Exception $e){
                    $return = [
                        '_isError' => true,
                        'reason'   => $e->getMessage(),
                    ];
                }
            }

            $this->response->output($return);
        }
        /**
            * Get All Used Product Type
            * 
            *
            * @return array Returns the _isError define if the request is error or not.
            * reason indicated the system message 
            * data where the data object has 
        */
        public function getUsedProducts(){
            /**
             * @var string post data $key
             * @var string session data $accessKey
            */
            $key             = $this->input->get('accessKey');
            $accessKey       = $this->session->userdata('accessKey');

            if(0 == 1){ //check if the key is not empty or match the acccess key of the server
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty key or accessKey is not valid',
                );
            }else{
                try{
                    /** 
                        * Call the product model
                        * then call the getProductType method
                    */
                    $request = $this->ProductModel->getUsedProducts();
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
                
            }
            $this->response->output($return); //retrn the json encoded data
        }
        
        public function addMixProduct(){
            /**
             * @var string post data $store
             * @var string post data $product
             * @var string post data $supllier
             * @var string post data $price
             * @var string post data $discount
             * @var string post data $quantity
             * @var string post data $label
             * @var string post data $description
             * @var string post data $expirationDate
             * @var string post data $barCode
            */
            $mix_components         = $this->input->post('mix_components');
            $productid                = $this->input->post('product-to-convert');
            $unit        = $this->input->post('unit');
            $quantity   = $this->input->post('quantity');
            $sellingPrice  = $this->input->post('sellingPrice');
            $details        = $this->input->post('details');
            
            if(empty($mix_components)){ //check if store is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty mix component data',
                );
            }
            else if(empty($productid)){ //check if product is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Product',
                );
            }
            else if(empty($unit)){ //check if supplier is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty unit',
                );
            }
            else if(empty($quantity)){ //check if price is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty quantity',
                );
            }
            else if(empty($sellingPrice)){ //check if price is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Selling Price',
                );
            }
            else if(empty($details)){ //check if price is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty details',
                );
            }
            else{
                try{

                  
                    $transQuery         = array();
                    $unique_id = $this->uuid->generate_unique_id();

                    
                    //set the payload
                    $payload = array(
                        'mix_products.mixproductid '             => $unique_id,
                        'mix_products.productid'                 => $productid,
                        'mix_products.unit'                      => $unit,
                        'mix_products.quantity'                  => $quantity,
                        'mix_products.selling_price'             => $sellingPrice,
                        'mix_products.mix_components'            => $mix_components,
                        'mix_products.details'                   => $details,
                        'mix_products.dateCreated'               => date("Y-m-d H:i:s"),
                    );
                    /** 
                        * Call the product model
                        * then call the addProduct method
                        * @param array $payload.
                    */
                    $addMaterialSql = $this->ProductModel->addMixProduct($payload);
                    array_push($transQuery, $addMaterialSql);


                    $result = array_filter($transQuery);
                    $res = $this->response->mysqlTQ($result);

                    if($res){
                        $return = array(
                            '_isError'      => false,
                            // 'code'       =>http_response_code(),
                            'reason'        =>'Successfuly add new mix product ',
                            'data'          => $res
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
            $this->response->output($return); //return the json encoded data
        }

        public function updateMixProduct(){
            /**
             * @var string post data $store
             * @var string post data $product
             * @var string post data $supllier
             * @var string post data $price
             * @var string post data $discount
             * @var string post data $quantity
             * @var string post data $label
             * @var string post data $description
             * @var string post data $expirationDate
             * @var string post data $barCode
            */
            $mixproductid          = $this->input->post('mixproductid');
            $mix_components         = $this->input->post('mix_components');
            $productid                = $this->input->post('product-to-convert');
            $unit        = $this->input->post('unit');
            $quantity   = $this->input->post('quantity');
            $sellingPrice  = $this->input->post('sellingPrice');
            $details        = $this->input->post('details');
            
            if(empty($mixproductid )){ //check if store is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty mixproductid ',
                );
            }
            else if(empty($mix_components)){ //check if store is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty mix component data',
                );
            }
            else if(empty($productid)){ //check if product is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Product',
                );
            }
            else if(empty($unit)){ //check if supplier is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty unit',
                );
            }
            else if(empty($quantity)){ //check if price is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty quantity',
                );
            }
            else if(empty($sellingPrice)){ //check if price is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Selling Price',
                );
            }
            else if(empty($details)){ //check if price is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty details',
                );
            }
            else{
                try{

                  
                    $transQuery         = array();

                    
                    //set the payload
                    $payload = array(
                        'mix_products.productid'                 => $productid,
                        'mix_products.unit'                      => $unit,
                        'mix_products.quantity'                  => $quantity,
                        'mix_products.selling_price'             => $sellingPrice,
                        'mix_products.mix_components'            => $mix_components,
                        'mix_products.details'                   => $details,
                        'mix_products.dateCreated'               => date("Y-m-d H:i:s"),
                    );

                    $where = array(
                        'mix_products.mixproductid' => $mixproductid ,
                    );
                    /** 
                        * Call the product model
                        * then call the addProduct method
                        * @param array $payload.
                    */
                    $addMaterialSql = $this->ProductModel->updateMixProduct($payload,$where);
                    array_push($transQuery, $addMaterialSql);


                    $result = array_filter($transQuery);
                    $res = $this->response->mysqlTQ($result);

                    if($res){
                        $return = array(
                            '_isError'      => false,
                            // 'code'       =>http_response_code(),
                            'reason'        =>'Successfuly update mix product ',
                            'data'          => $res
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
            $this->response->output($return); //return the json encoded data
        }
    }
?>