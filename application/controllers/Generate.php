<?php
    ini_set('memory_limit', '-1');
    date_default_timezone_set('Asia/Manila');
    define("DOMPDF_ENABLE_PHP", true);

    use Dompdf\Dompdf;
    use Dompdf\Options;
   /**
     * @author  Adriene Care Llanos Amigable <adrienecarreamigable01@gmail.com>
     * @version 0.1.0
    */ 

    class Generate extends CI_Controller{
        /**
            * Class constructor.
            *
        */
        public function __construct() {
			parent::__construct();
            date_default_timezone_set('Asia/Manila');
            $this->load->helper('jwt');
            $this->load->library('Pdf', NULL, 'pdf');
            $this->load->library('Response',NULL,'response');
            $this->load->model('TransactionModel');
        }
        
        public function sreceipt(){

            ini_set('max_execution_time', 300); //300 seconds = 5 minutes

            if (!empty($_GET)) {

                // print_r($data['data']['data']);exit;
                // $this->load->view('report/monthly_receipt',$data);
                // $paper = 'A8';
                // $orientation = "landscape";
                // $dompdf = new Dompdf();
                // $customPaper = array(0,0,4.25,6.5);
                // $dompdf->setPaper($paper, $orientation);
                // $name= "Receipt";
                // $data['title'] = $name;
                // $data['data'] = json_decode($_GET['accounts'],true);
                // print_r($data['data']);exit;
                // $this->pdf->load_view('report/monthly_receipt',$data);
                // $this->pdf->render();
                // $this->pdf->stream($name."-payment-report.pdf", array('Attachment'=>0));

                // $this->pdf->load_view5_portrait($name,'report/sreceipt',$data);

                $getData = $_GET['data'];
                $base64Ecoded = base64_decode($getData, true);
                $string = preg_replace("/[\r\n]+/", " ", $base64Ecoded);
                $data = $this->TransactionModel->getTransactionForReceipt(array(
                    'transactionid' => $string,
                ));
              
       

                $dataValue 		= $data;
              
                // print_r($dataValue);exit;
                // $type 		= $value->type;
                // $method 	= $value->method;
                // $payor 		= $dataValue->type;
                ini_set('max_execution_time', 300); //300 seconds = 5 minutes
                $paper = 'legal';
                $orientation = "landscape";
                $dompdf = new Dompdf();
                $dompdf->setPaper($paper, $orientation);
                $name = "Receipt";
                $data['title'] = 'OR Receipt';
                $data['data_value'] = $dataValue[0];
                // print_r($data['data_value']);exit;
                // $this->pdf->load_view_lp( $name,'report/sreceipt',$data);
                $this->pdf->load_view6_portrait($name, 'pdf/sreceipt', $data);
                // $this->load->view('report/sreceipt', $data);
            } else {
                print_r("Input Required");
            }
        }
    }
?>