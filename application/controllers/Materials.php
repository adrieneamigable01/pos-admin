<?php

    /**
     * @author  Adriene Care Llanos Amigable <adrienecarreamigable01@gmail.com>
     * @version 0.1.0
    */ 
    class Materials extends MY_Controller{
        /**
         * Class constructor.
         *
        */
        public function __construct() {
            parent::__construct();
            date_default_timezone_set('Asia/Manila');
            $this->load->model('MaterialsModel');
            $this->load->model('StocksModel');
            $this->load->library('Uuid',NULL,'uuid');
            $this->load->library('Response',NULL,'response');
        }
        public function getMaterials(){
            /**
             * @var string post data $key
             * @var string session data $accessKey
            */
            $return = array();

            try{
                $storeid = $this->input->get("storeid");
                //set the payload dat
                $payload = array(
                    'materials.isActive' => 1,
                );

           
                $storeid = !empty($storeid) ? $storeid : "All";
               
                if($storeid != "All"){
                    $payload['materials.storeid'] = $storeid;
                }
                
               

                /** 
                    * Call the product model
                    * then call the getProducts method
                    * @param array $payload.
                */
                $request = $this->MaterialsModel->getMaterials($payload);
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
        public function addMaterial(){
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
            $store           = $this->input->post('store');
            $productid       = $this->input->post('productid');
            $supplier        = $this->input->post('supplier');
            $selling_price   = $this->input->post('selling_price');
            $purchase_price  = $this->input->post('purchase_price');
            $quantity        = $this->input->post('quantity');
            $unitid          = $this->input->post('unitid');
            $description     = $this->input->post('description');
            $size            = $this->input->post('size');
            
            if(empty($store)){ //check if store is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Store Name',
                );
            }
            else if(empty($productid)){ //check if product is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Product Name',
                );
            }
            else if(empty($supplier)){ //check if supplier is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Supplier Name',
                );
            }
            else if(empty($selling_price)){ //check if price is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Selling Price',
                );
            }
            else if(empty($purchase_price)){ //check if price is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Selling Price',
                );
            }
            else if(empty($purchase_price)){ //check if price is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Purchase Price',
                );
            }
            else if(empty($quantity)){ //check if quanity is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Quantity',
                );
            }
            else if(empty($unitid)){ //check if quanity is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Unit',
                );
            }
            
            else{
                try{

                  
                    $transQuery         = array();
                    $unique_id = $this->uuid->generate_unique_id();

                    
                    //set the payload
                    $payload = array(
                        'materials.materialid'             => $unique_id,
                        'materials.productid'           => $productid,
                        'materials.selling_price'       => $selling_price,
                        'materials.purchase_price'      => $purchase_price,
                        'materials.quantity'            => $quantity,
                        'materials.unitid'              => $unitid,
                        'materials.supplierId'          => $supplier,
                        'materials.description'         => $description,
                        'materials.storeid'             => $store,
                        'materials.size'                => $size,
                    );
                    /** 
                        * Call the product model
                        * then call the addProduct method
                        * @param array $payload.
                    */
                    $addMaterialSql = $this->MaterialsModel->addMaterial($payload);
                    array_push($transQuery, $addMaterialSql);


                    $result = array_filter($transQuery);
                    $res = $this->response->mysqlTQ($result);

                    if($res){
                        $return = array(
                            '_isError'      => false,
                            // 'code'       =>http_response_code(),
                            'reason'        =>'Successfuly add new material ',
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

        public function updateMaterial(){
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
            $materialid      = $this->input->post('materialid');
            $store           = $this->input->post('store');
            $productid       = $this->input->post('productid');
            $supplier        = $this->input->post('supplier');
            $selling_price   = $this->input->post('selling_price');
            $purchase_price  = $this->input->post('purchase_price');
            $quantity        = $this->input->post('quantity');
            $unitid          = $this->input->post('unitid');
            $description     = $this->input->post('description');
            $size            = $this->input->post('size');
            
            if(empty($materialid)){ //check if store is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Material Id',
                );
            }else if(empty($store)){ //check if store is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Store Name',
                );
            }
            else if(empty($productid)){ //check if product is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Product Name',
                );
            }
            else if(empty($supplier)){ //check if supplier is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Supplier Name',
                );
            }
            else if(empty($selling_price)){ //check if price is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Selling Price',
                );
            }
            else if(empty($purchase_price)){ //check if price is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Selling Price',
                );
            }
            else if(empty($purchase_price)){ //check if price is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Purchase Price',
                );
            }
            else if(empty($quantity)){ //check if quanity is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Quantity',
                );
            }
            else if(empty($unitid)){ //check if quanity is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Unit',
                );
            }
            
            else{
                try{
                    //set the payload
                    $payload = array(
                        'materials.productid'           => $productid,
                        'materials.selling_price'       => $selling_price,
                        'materials.purchase_price'      => $purchase_price,
                        'materials.quantity'            => $quantity,
                        'materials.unitid'              => $unitid,
                        'materials.supplierId'          => $supplier,
                        'materials.description'         => $description,
                        'materials.storeid'             => $store,
                        'materials.size'                => $size,
                    );
                    /** 
                        * Call the product model
                        * then call the addProduct method
                        * @param array $payload.
                    */
                    $where = array(
                        'materials.materialid' => $materialid,
                    );
                    $request = $this->MaterialsModel->updateMaterial($payload,$where);
                    if($request > 0 &&  $request!= null){
                        $return = array(
                            '_isError'      => false,
                            // 'code'       =>http_response_code(),
                            'reason'        =>'Successfuly update material',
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
            $this->response->output($return); //return the json encoded data
        }

        
        public function getPOSMaterials(){
            /**
             * @var string post data $key
             * @var string session data $accessKey
             */
            

            try{
                //set the payload dat
                $token      = $this->input->post('token');
                $decoded    = decode_jwt($token, $this->config->item('jwt_key'));

                $where = array();
                $where[] = "m.isActive = 1";
                $where[] = "m.storeid = ".$decoded->data->storeid;

                /** 
                     * Call the product model
                    * then call the getProducts method
                    * @param array $payload.
                */
                $request = $this->MaterialsModel->getPOSMaterials($where);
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

        public function boardFeetToDimension(){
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
            $materialid     = $this->input->post('materialid');
            $length         = $this->input->post('length');
            $width          = $this->input->post('width');
            $thickness      = $this->input->post('thickness');
            $quantity       = $this->input->post('quantity');
            $price          = $this->input->post('price');
            $productid      = $this->input->post('productid');
            $description    = $this->input->post('description');
            $unitid         = $this->input->post('unitid');


            $return = array();
            if(empty($materialid)){ //check if product is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty material id',
                );
            }
            else if(empty($length)){ //check if supplier is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty length',
                );
            }
            else if(empty($width)){ //check if supplier is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty width',
                );
            }
            else if(empty($thickness)){ //check if supplier is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty thickness',
                );
            }
            else if(empty($quantity)){ //check if price is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty quantity',
                );
            }
            else if(empty($price)){ //check if price is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty price',
                );
            }
            else if(empty($productid)){ //check if price is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty productid',
                );
            }
            else if(empty($unitid)){ //check if price is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty unitid',
                );
            }
            
            else{
                try{

                    $token      = $this->input->post('token');
                    $decoded    = decode_jwt($token, $this->config->item('jwt_key'));
                    

                    $transQuery         = array();
                    $unique_id = $this->uuid->generate_unique_id();

                    
                    $s = $this->MaterialsModel->getMaterials(array(
                        'materials.materialid' => $materialid,
                        'materials.isActive' => 1,
                    ));

                    if(sizeof($s) == 0){
                        $return = array(
                            '_isError' => true,
                            // 'code'     =>http_response_code(),
                            'reason'   =>'No material found',
                        );
                    }else{
                        //set the payload
                        $payload = array(
                            'stocks.stockid'             => $unique_id,
                            'stocks.productid'           => $productid,
                            'stocks.selling_price'       => $price,
                            'stocks.purchase_price'      => $price,
                            'stocks.quantity'            => $quantity,
                            'stocks.unitid'              => $unitid,
                            'stocks.supplierId'          => $s[0]->supplierId,
                            'stocks.description'         => $description,
                            'stocks.storeid'             => $s[0]->storeid,
                        );
                        /** 
                            * Call the product model
                            * then call the addProduct method
                            * @param array $payload.
                        */
                        $addStockSql = $this->StocksModel->addStocks($payload);
                        array_push($transQuery, $addStockSql);


                        if(!empty($length) && !empty($width) && !empty($thickness)){
                    

                            $size = 0;

                            $size = $this->calculateBoardFeet($length,$width,$thickness);


                            $addConversionLogsPayload = array(
                                'material_conversion_logs.to_stockid'             => $unique_id,
                                'material_conversion_logs.from_materialid'        => $materialid,
                                'material_conversion_logs.converted_quantity'     => $quantity,
                                'material_conversion_logs.converted_size'         => $size,
                                'material_conversion_logs.userid'                 => $decoded->data->userid,
                                'material_conversion_logs.storeid'                => $decoded->data->storeid,
                                'material_conversion_logs.created_at'             => date("Y-m-d H:i:s")
                            );
                            /** 
                                * Call the product model
                                * then call the addProduct method
                                * @param array $payload.
                            */
                            $addConversionLogsSql = $this->MaterialsModel->addConversionLogs($addConversionLogsPayload);
                            array_push($transQuery, $addConversionLogsSql);
                        }


                    
                        $result = array_filter($transQuery);
                        $res = $this->response->mysqlTQ($result);

                        if($res){
                            $return = array(
                                '_isError'      => false,
                                // 'code'       =>http_response_code(),
                                'reason'        =>'Successfuly converted new stock',
                                'data'          => $res
                            );
                        }else{
                            $return = array(
                                '_isError' => true,
                                // 'code'     =>http_response_code(),
                                'reason'   => 'Error',
                            );
                        }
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
        public function calculateBoardFeet($length,$width,$thickness){
            $bf = ( ( $thickness * $width ) * $length ) / 12;
            return number_format($bf,2);
        }
        
    }
    
?>
