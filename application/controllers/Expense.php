<?php
   /**
     * @author  Adriene Care Llanos Amigable <adrienecarreamigable01@gmail.com>
     * @version 0.1.0
    */ 

    class Expense extends MY_Controller{
        /**
            * Class constructor.
            *
        */
        public function __construct() {
			parent::__construct();
            date_default_timezone_set('Asia/Manila');
            $this->load->library('Response',NULL,'response');
            $this->load->model('ExpenseModel');
            $this->load->model('TransactionModel');
            
        }
        public function generateORNumber(){
            return 'EXP'.date("Ymdhis");
        }
        public function addExpenses(){
            $transQuery         = array();
            $description        = $this->input->post('description');
            $data               = $this->input->post('data');
            $dateCreated        = date("Y-m-d");

    

            if(empty($data)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Expense data is required',
                );
            }else if(empty($description)){ //check the data is not empty
                $return = array(
                    '_isError' => true,
                    // 'code'     =>http_response_code(),
                    'reason'   =>'Description is required',
                );
            }
            else{
                try{
                   

                    $amount = 0;
                    
                    foreach (json_decode($data) as $key => $value) {
                        $amount += $value->price;
                    }
                   

                    // $headers = $this->input->request_headers();
                    $token = $this->input->post('token');
                    // if (strpos($token, 'Bearer ') === 0) {
                    //     $token = substr($token, 7);
                    // }
                    $decoded = decode_jwt($token, $this->config->item('jwt_key'));

                    $ornumber = $this->generateORNumber();
           
                    //set ayload
                    $payload = array(
                        'transaction.transaction_type'      => 'Cash-out',
                        'transaction.transaction_category'  => 'Expense',
                        'transaction.data'                  => $data,
                        'transaction.ornumber'              => $ornumber,
                        'transaction.total_price'           => $amount,
                        'transaction.amount'                => $amount,
                        'transaction.userid'                => $decoded->data->userid,
                        'transaction.storeid'               => $decoded->data->storeid,
                        'transaction.note'                  => $description,
                        'transaction.transactionDate'       => date("Y-m-d H:i:s"),
                    );
                    
                    /** 
                        * Call the store model
                        * then call the addStore method
                        * @param array $payload.
                    */
                    $addTransactionResponse = $this->TransactionModel->addTransaction($payload);
                    array_push($transQuery, $addTransactionResponse['sql']);
                    
                    //set ayload
                    $payload = array(
                        'expenses.ornumber'             => $ornumber,
                        'expenses.expense_amount'       => $amount,
                        'expenses.expense_date'         => $dateCreated,
                        'expenses.userid'               => $decoded->data->userid,
                        'expenses.storeid'              => $decoded->data->storeid,
                        'expenses.description'          => $description,
                    );
                    $addUserResponse = $this->ExpenseModel->addExpenses($payload);
                    array_push($transQuery, $addUserResponse);
                    $result = array_filter($transQuery);
			        $res = $this->response->mysqlTQ($result);


                    if($res){
                        $return = array(
                            '_isError'      => false,
                            // 'code'       =>http_response_code(),
                            'reason'        =>'Successfuly added new expense',
                            'data'          => $payload
                        );
                    }else{
                        $return = array(
                            '_isError' => true,
                            // 'code'     =>http_response_code(),
                            'reason'   => 'Error adding expense',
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
        public function getExpenses(){
            $data = $this->ExpenseModel->getExpenses();
            $return = array(
                '_isError'      => false,
                'reason'        =>'Success',
                'data'          => $data,
            );
            $this->response->output($return); //return the json encoded data
        }
        public function getExpenseCategory(){
            $data = $this->ExpenseModel->getExpenseCategory();
            $return = array(
                '_isError'      => false,
                'reason'        =>'Success',
                'data'          => $data,
            );
            $this->response->output($return); //return the json encoded data
        }
    }
?>