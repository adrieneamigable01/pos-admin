<?php

    /**
     * @author  Adriene Care Llanos Amigable <adrienecarreamigable01@gmail.com>
     * @version 0.1.0
    */ 
    class Stocks extends MY_Controller{
        /**
         * Class constructor.
         *
        */
        public function __construct() {
			parent::__construct();
            date_default_timezone_set('Asia/Manila');
            $this->load->model('StocksModel');
            $this->load->library('Uuid',NULL,'uuid');
            $this->load->library('Response',NULL,'response');
        }
        /**
            * Get Stock Data
            * 
            *
            * @return array Returns the _isError define if the request is error or not.
            * reason indicated the system message 
            * data where the data object has 
        */
        public function getStocks(){
            /**
             * @var string post data $key
             * @var string session data $accessKey
            */
            $return = array();

            try{
                $storeid = $this->input->get("storeid");
                //set the payload dat
                $payload = array(
                    'stocks.isActive' => 1,
                );

           
                $storeid = !empty($storeid) ? $storeid : "All";
               
                if($storeid != "All"){
                    $payload['stocks.storeid'] = $storeid;
                }
                
               

                /** 
                    * Call the product model
                    * then call the getProducts method
                    * @param array $payload.
                */
                $request = $this->StocksModel->getStocks($payload);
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
        public function getPOSStocksConversion(){
              /**
             * @var string post data $key
             * @var string session data $accessKey
            */
            

            try{
                //set the payload dat
                $payload = array(
                    'stocks.isActive' => 1,
                    'conversion_item.is_active' => 1,
                );
                /** 
                    * Call the product model
                    * then call the getProducts method
                    * @param array $payload.
                */
                $request = $this->StocksModel->getPOSStocksConversion($payload);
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
        public function getPOSStocks(){
              /**
             * @var string post data $key
             * @var string session data $accessKey
            */
            

            try{
                $token      = $this->input->post('token');
                $decoded    = decode_jwt($token, $this->config->item('jwt_key'));

                $productid           = $this->input->post('productid');
                $productTypeId       = $this->input->post('productTypeId');
                $where = array();
                if (!empty($productid)) {
                    $where[] = "s.productid = " . $this->db->escape($productid);
                }
                if (!empty($productTypeId)) {
                    if (is_array($productTypeId)) {
                        // Handle the case where productTypeId is an array
                        $escapedIds = array_map([$this->db, 'escape'], $productTypeId);
                        $where[] = "products.productTypeId IN (" . implode(", ", $escapedIds) . ")";
                    } else {
                        // Handle the case where productTypeId is a single value
                        $where[] = "products.productTypeId = " . $this->db->escape($productTypeId);
                    }
                    $where[] = "s.isActive = 1";
                }
                
               
                $where[] = "s.storeid = ".$decoded->data->storeid;
                

                /** 
                    * Call the product model
                    * then call the getProducts method
                    * @param array $payload.
                */
                $request = $this->StocksModel->getPOSStocks($where);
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
       
        // function checkJson($jsonString) {
        //     // Attempt to decode the JSON string
        //     $decodedJson = json_decode($jsonString);
        
        //     // Check for JSON errors
        //     if (json_last_error() === JSON_ERROR_NONE) {
        //         echo 'JSON is valid: ';
        //         print_r($decodedJson);
        //     } else {
        //         echo 'Invalid JSON: ' . json_last_error_msg();
        //     }
        // }
          
        public function addStocks(){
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
            $unitid           = $this->input->post('unitid');
            $description     = $this->input->post('description');
            $manufacturedDate  = $this->input->post('manufacturedDate');
            $expirationDate  = $this->input->post('expirationDate');
            $barCode         = $this->input->post('barCode');
            $convertion_item = $this->input->post('convertion_item');
            $size       = $this->input->post('size');
            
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
            
            
            // else if(empty($barCode)){ //check if barcode is not empty
            //     $return = array(
            //         '_isError' => true,
            //         // 'code'     =>http_response_code(),
            //         'reason'   =>'Empty Bar Code',
            //     );
            // }
            // else if(empty($expirationDate)){ //check if expiration date is not empty
            //     $return = array(
            //         '_isError' => true,
            //         // 'code'     =>http_response_code(),
            //         'reason'   =>'Empty Expiration Date',
            //     );
            // }
            else{
                try{

                  
                    $transQuery         = array();
                    $unique_id = $this->uuid->generate_unique_id();

                    
                    //set the payload
                    $payload = array(
                        'stocks.stockid'             => $unique_id,
                        'stocks.productid'           => $productid,
                        'stocks.selling_price'       => $selling_price,
                        'stocks.purchase_price'      => $purchase_price,
                        'stocks.quantity'            => $quantity,
                        'stocks.unitid'              => $unitid,
                        'stocks.supplierId'          => $supplier,
                        'stocks.barCode'             => $barCode,
                        'stocks.expirationDate'      => date("Y-m-d") == date("Y-m-d",strtotime($expirationDate)) ? null : $expirationDate,
                        'stocks.manufacturedDate'    => date("Y-m-d",strtotime($manufacturedDate)),
                        'stocks.description'         => $description,
                        'stocks.storeid'             => $store,
                    );
                    /** 
                        * Call the product model
                        * then call the addProduct method
                        * @param array $payload.
                    */
                    $addStockSql = $this->StocksModel->addStocks($payload);
                    array_push($transQuery, $addStockSql);

                    if(!empty($convertion_item) && $convertion_item != null){
                        $convertion_item = json_decode($convertion_item);
                        foreach ($convertion_item as $key => $value) {
                            
                            $convertion_payload = array(
                                'stockid'      => $unique_id,
                                'unitid'        => $value->unitid,
                                'conversion'    => $value->conversion,
                                'conversion_product' => $value->conversion_product,
                                'conversion_price' => $value->conversion_price,
                                'created_at'    => date("Y-m-d H:i:s"),
                            );
                            $addStockSql = $this->StocksModel->addStocksConversion($convertion_payload);
                            array_push($transQuery, $addStockSql);


                        }
                    }

                    if(!empty($size)){
                      
                        $dimension_payload = array(
                            'stockid'       => $unique_id,
                            'size'          => $size
                        );
                        $addStockSql = $this->StocksModel->addStocksDimension($dimension_payload);
                        array_push($transQuery, $addStockSql);
                    }


                    $result = array_filter($transQuery);
                    $res = $this->response->mysqlTQ($result);

                    if($res){
                        $return = array(
                            '_isError'      => false,
                            // 'code'       =>http_response_code(),
                            'reason'        =>'Successfuly add new stock',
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
        public function mixproduct(){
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
            $conversion_product     = $this->input->post('conversion_product');
            $quantity               = $this->input->post('quantity');
            $productid              = $this->input->post('productid');
            $selling_price          = $this->input->post('selling_price');
            $unit                   = $this->input->post('unit');
            $description            = $this->input->post('description');

            $return = array();
            if(empty($conversion_product)){ //check if product is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty conversion product',
                );
            }
            else if(empty($quantity)){ //check if supplier is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty quantity',
                );
            }
            else if(empty($productid)){ //check if supplier is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty productid',
                );
            }
            else if(empty($selling_price)){ //check if price is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty selling price',
                );
            }
            else if(empty($unit)){ //check if price is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty unit',
                );
            }
            
            else{
                try{

                    $token      = $this->input->post('token');
                    $decoded    = decode_jwt($token, $this->config->item('jwt_key'));
                    

                    $transQuery         = array();
                    $conversion_product = json_decode($conversion_product);

                    
                    $unique_id = $this->uuid->generate_unique_id();

                    $payload = array(
                        'stocks.stockid'             => $unique_id,
                        'stocks.productid'           => $productid,
                        'stocks.selling_price'       => $selling_price,
                        'stocks.purchase_price'      => $selling_price,
                        'stocks.quantity'            => $quantity,
                        'stocks.unitid'              => $unit,
                        'stocks.supplierId'          => 1,
                        'stocks.barCode'             => '',
                        'stocks.expirationDate'      => null,
                        'stocks.description'         => $description,
                        'stocks.storeid'             => $decoded->data->storeid,
                    );
                    /** 
                        * Call the product model
                        * then call the addProduct method
                        * @param array $payload.
                    */
                    $addStockSql = $this->StocksModel->addStocks($payload);
                    array_push($transQuery, $addStockSql);



                    foreach ($conversion_product as $key => $value) {
                        $addConversionLogsPayload = array(
                            'mix_product_conversion_logs.to_stockid'             => $unique_id,
                            'mix_product_conversion_logs.from_stockid'           => $value->stockid,
                            'mix_product_conversion_logs.converted_quantity'     => $value->quantity,
                            'mix_product_conversion_logs.userid'                 => $decoded->data->userid,
                            'mix_product_conversion_logs.storeid'                => $decoded->data->storeid,
                            'mix_product_conversion_logs.created_at'             => date("Y-m-d H:i:s")
                        );
                        /** 
                            * Call the product model
                            * then call the addProduct method
                            * @param array $payload.
                        */
                        $addConversionLogsSql = $this->StocksModel->addMixConversionLogs($addConversionLogsPayload);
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
        public function convertStock(){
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
            $conversionid    = $this->input->post('conversionid');
            $quantity        = $this->input->post('quantity');
            $description     = $this->input->post('description');

            $return = array();
            if(empty($conversionid)){ //check if product is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty conversion id',
                );
            }
            else if(empty($quantity)){ //check if supplier is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty quantity',
                );
            }
            else if(empty($description)){ //check if price is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty description',
                );
            }
            
            else{
                try{

                    $token      = $this->input->post('token');
                    $decoded    = decode_jwt($token, $this->config->item('jwt_key'));
                    

                    $transQuery         = array();
                    $unique_id = $this->uuid->generate_unique_id();

                    
                    $sc = $this->StocksModel->getStocksConversion(array(
                        'conversion_item.id' => $conversionid,
                        'conversion_item.is_active' => 1,
                    ));

                    if(sizeof($sc) == 0){
                        $return = array(
                            '_isError' => true,
                            // 'code'     =>http_response_code(),
                            'reason'   =>'No stock conversion found',
                        );
                    }else{
                        $stockid         = $sc[0]->stockid;
                        $s = $this->StocksModel->getStocks(array(
                            'stocks.stockid' => $stockid,
                            'stocks.isActive' => 1,
                        ));

                        if(sizeof($s) == 0){
                            $return = array(
                                '_isError' => true,
                                // 'code'     =>http_response_code(),
                                'reason'   =>'No stock found',
                            );
                        }else{
                            //set the payload
                            $payload = array(
                                'stocks.stockid'             => $unique_id,
                                'stocks.productid'           => $sc[0]->conversion_product,
                                'stocks.selling_price'       => $sc[0]->conversion_price,
                                'stocks.purchase_price'      => $sc[0]->conversion_price,
                                'stocks.quantity'            => $quantity * $sc[0]->conversion,
                                'stocks.unitid'              => $sc[0]->unitid,
                                'stocks.supplierId'          => $s[0]->supplierId,
                                'stocks.barCode'             => '',
                                'stocks.expirationDate'      => date("Y-m-d") == date("Y-m-d",strtotime($s[0]->expirationDate)) ? null : $s[0]->expirationDate,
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


                            $addConversionLogsPayload = array(
                                'stock_conversion_logs.to_stockid'             => $unique_id,
                                'stock_conversion_logs.from_stockid'           => $stockid,
                                'stock_conversion_logs.converted_quantity'     => $quantity,
                                'stock_conversion_logs.userid'                 => $decoded->data->userid,
                                'stock_conversion_logs.storeid'                => $decoded->data->storeid,
                                'stock_conversion_logs.created_at'                                   => date("Y-m-d H:i:s")
                            );
                            /** 
                                * Call the product model
                                * then call the addProduct method
                                * @param array $payload.
                            */
                            $addConversionLogsSql = $this->StocksModel->addConversionLogs($addConversionLogsPayload);
                            array_push($transQuery, $addConversionLogsSql);


                            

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
        
        public function updateStock(){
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
            $stockid         = $this->input->post('stockid');
            $store           = $this->input->post('store');
            $productid       = $this->input->post('productid');
            $supplier        = $this->input->post('supplier');
            $selling_price   = $this->input->post('selling_price');
            $purchase_price  = $this->input->post('purchase_price');
            $quantity        = $this->input->post('quantity');
            $unitid           = $this->input->post('unitid');
            $description     = $this->input->post('description');
            $manufacturedDate  = $this->input->post('manufacturedDate');
            $expirationDate  = $this->input->post('expirationDate');
            $barCode         = $this->input->post('barCode');
            $convertion_item = $this->input->post('convertion_item');
            $size       = $this->input->post('size');
            
            if(empty($stockid)){ //check if store is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Empty Stock #',
                );
            }
            else if(empty($store)){ //check if store is not empty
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
            // else if(empty($barCode)){ //check if barcode is not empty
            //     $return = array(
            //         '_isError' => true,
            //         // 'code'     =>http_response_code(),
            //         'reason'   =>'Empty Bar Code',
            //     );
            // }
            // else if(empty($expirationDate)){ //check if expiration date is not empty
            //     $return = array(
            //         '_isError' => true,
            //         // 'code'     =>http_response_code(),
            //         'reason'   =>'Empty Expiration Date',
            //     );
            // }
            else{
                try{
                    //set the payload
                    $payload = array(
                        'stocks.productid'           => $productid,
                        'stocks.selling_price'       => $selling_price,
                        'stocks.purchase_price'      => $purchase_price,
                        'stocks.quantity'            => $quantity,
                        'stocks.unitid'              => $unitid,
                        'stocks.supplierId'          => $supplier,
                        'stocks.barCode'             => $barCode,
                        'stocks.expirationDate'      => date("Y-m-d") == date("Y-m-d",strtotime($expirationDate)) ? null : $expirationDate,
                        'stocks.manufacturedDate'    => date("Y-m-d",strtotime($manufacturedDate)),
                        'stocks.description'         => $description,
                        'stocks.storeid'             => $store,
                    );
                    /** 
                        * Call the product model
                        * then call the addProduct method
                        * @param array $payload.
                    */
                    $where = array(
                        'stocks.stockid' => $stockid,
                    );
                    $request = $this->StocksModel->updateStock($payload,$where);
                    if($request > 0 &&  $request!= null){
                        $return = array(
                            '_isError'      => false,
                            // 'code'       =>http_response_code(),
                            'reason'        =>'Successfuly update stock',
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
        public function generateRandomProducts(){
            // Initialize a cURL session
            $transQuery         = array();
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


                        $unique_id = $this->uuid->generate_unique_id();
                        $payload = array(
                            'stocks.stockid'             => $unique_id,
                            'stocks.productid'           =>  rand(1,50),
                            'stocks.selling_price'       => 100,
                            'stocks.purchase_price'       => 50,
                            'stocks.quantity'            => rand(20,50),
                            'stocks.unitid'               => rand(1,4),
                            'stocks.supplierId'          => 1,
                            'stocks.description'         => '',
                            'stocks.storeid'             => 1,
                            'stocks.expirationDate'      => null,
                            'stocks.description'         => 'Test Only',
                        );
                        /** 
                            * Call the product model
                            * then call the addProduct method
                            * @param array $payload.
                        */
                        $addStockSql = $this->StocksModel->addStocks($payload);
                        array_push($transQuery, $addStockSql);
    
                        
                    }
                    $result = array_filter($transQuery);
                    $res = $this->response->mysqlTQ($result);
                    if($res){
                        $return = array(
                            '_isError'      => false,
                            // 'code'       =>http_response_code(),
                            'reason'        =>'Successfuly add new stock',
                            'data'          => $res
                        );
                    }else{
                        $return = array(
                            '_isError' => true,
                            // 'code'     =>http_response_code(),
                            'reason'   => 'Error',
                        );
                    }
                } else {
                    echo 'JSON Decode Error: ' . json_last_error_msg();
                }
            }

            // Close the cURL session
            curl_close($ch);
        }
        public function getUsedStocks(){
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
                    $request = $this->StocksModel->getUsedStocks();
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
        public function getStockUnit(){
            /**
             * @var string post data $key
             * @var string session data $accessKey
            */
            

            try{
                //set the payload dat
                $payload = array(
                    'is_active' => 1,
                );

               

                /** 
                    * Call the product model
                    * then call the getProducts method
                    * @param array $payload.
                */
                $request = $this->StocksModel->getStockUnit($payload);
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
    }
?>