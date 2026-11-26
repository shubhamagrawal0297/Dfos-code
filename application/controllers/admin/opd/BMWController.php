<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
/**
 * 
 */
class BMWController extends CI_Controller
{
	
	function __construct()
	{
		parent::__construct();
        $this->load->model('Sitefunction');
        $this->load->model('User');
        $this->load->model('OPDModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            redirect("login",'refresh');
            die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in") ['USER_ID'];
        $this->module_id = $this->session->userdata("is_user_logged_in") ['module_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in") ['USER_ROLE'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
        $this->company_id = $this->session->userdata('company_data') ['company_id'];
	}
    public function bmwList(){
        $this->load->view('opd/bmw/bmw_list',$this->data);
    }
    public function bmwAdd()
    {
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            $company_id = $this->session->userdata("company_data")['company_id'];
            if((!empty($_POST) && $_POST['checksheet_month'] != '' && $_POST['checksheet_year'] != '')){
                $month = $this->input->post('checksheet_month');
                $year = $this->input->post('checksheet_year');
                $data['checksheet_date'] = $month;
                $data['checksheet_year'] = $year;
                $data['company_id'] = $company_id ;
                
                $data['bmw_list'] = $this->db->query(
                    "SELECT * FROM `opd_bmw_form` WHERE chalan_month LIKE ?",
                    array('%' . $year . '-' . $month . '%')
                )->result();
                $this->load->view('opd/bmw/bmw_form',$data);
            }
            else
            {
                redirect('/', 'refresh');
            }           
        }
        else
        {
            redirect('/', 'refresh');
        }
    }
    public function bmwInsert()
    { 
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            $company_id = $this->session->userdata("company_data")['company_id'];
            $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
            $year = $this->input->post('checksheet_year');
            $month = $this->input->post('checksheet_date');
            $challan_date = $year.'-'.$month;
            $challan_no1 = $this->db->query(
                "SELECT challan_no FROM `opd_bmw_form` WHERE chalan_month LIKE ?",
                array('%' . $challan_date . '%')
            )->row_array();
            if(empty($challan_no1)){
                $challan_no = $this->db->query("SELECT max(challan_no) as m_challan FROM `opd_bmw_form`")->row_array()['m_challan'];
                $challan_no = $challan_no + 1;
            }else{
                $challan_no = $challan_no1['challan_no'];
                $this->db->where('challan_no',$challan_no)->delete('opd_bmw_form');
            }
            $dirc = $year.$month;
            $sign_dir = IMAGES_UPLOAD_DISPLAY_PATH."bmw_signature/".$dirc."/";
            if (!file_exists($sign_dir)) {
                mkdir($sign_dir, DIR_WRITE_MODE, true);
            }
            $file = $_FILES['signature']['tmp_name'];
            if(!empty($file)){
                //vipin@19062023
                $valid_img = $this->Sitefunction->uploadFileExtensionValidity($_FILES['signature']['name'],'image');
                if($valid_img){
                    $sign_photo = $challan_no."_".random_int(100,999)."-".$_FILES["signature"]["name"];
                    $path = $sign_dir;
                    move_uploaded_file($file, $sign_dir.$sign_photo);
                    $img['company_id'] = $company_id;
                    $img['user_id'] = $user_id;
                    $img['created_at'] = CURRENT_DATETIME;
                    $img['bmw_signature'] = $sign_photo;
                    $img['upload_path'] = $sign_dir;
                    $img['challan_no'] = $challan_no;
                    $count = $this->db->query(
                        "SELECT count(challan_no) as c FROM `opd_bmw_signature` WHERE challan_no = ?",
                        array($challan_no)
                    )->row();
                    if($count->c == '0')
                    {
                        $data_insert_id = $this->Sitefunction->insertData("opd_bmw_signature",$img);
                    }
                    else
                    {
                        $this->db->where('challan_no', $challan_no)->update('opd_bmw_signature', array(
                            'bmw_signature' => $sign_photo,
                            'updated_at' => CURRENT_DATETIME,
                        ));
                    }
                }
            }
            for($i = 0; $i < count($_POST['cat_no_yellow_kg']); $i++)
            {
                $dataBMW['cat_no_yellow_kg'] = $this->input->post('cat_no_yellow_kg')[$i];
                $dataBMW['cat_no_red_kg'] = $this->input->post('cat_no_red_kg')[$i];
                $dataBMW['cat_no_blue_kg'] = $this->input->post('cat_no_blue_kg')[$i];
                $dataBMW['cat_no_black_kg'] = $this->input->post('cat_no_black_kg')[$i];
                $dataBMW['plastic_waste'] = $this->input->post('plastic_waste')[$i];
                $dataBMW['received_qty_per_kg'] = $this->input->post('received_qty_per_kg')[$i];
                $dataBMW['total_kg'] = $this->input->post('total_kg')[$i];
                $dataBMW['waste_segragated'] = $this->input->post('waste_segragated')[$i];
                $dataBMW['challan_no'] = $challan_no;
                $dataBMW['chalan_month'] = $this->input->post('checksheet_year').'-'.$this->input->post('checksheet_date');
                $dataBMW['company_id'] = $company_id;
                $dataBMW['user_id'] = $user_id;
                $dataBMW['created_at'] = CURRENT_DATETIME;
                $data_insert_id = $this->Sitefunction->insertData("opd_bmw_form",$dataBMW);
            }
            $this->session->set_flashdata('success', 'Inserted Successfully.');
            redirect("admin/opd/bmw/form",'refresh');
        }
        else
        {
            redirect('/', 'refresh');
        }
        
        
    }
    public function patientAjax()
    {
        if(!empty($_POST))
        {
            $location_id = $this->input->get("location_id_select2");
            if(!empty($location_id) && $location_id != '')
            {
                $data = $this->OPDModel->viewData($location_id);
                echo json_encode($data);
            }else{
                echo "false";
            }
        }
    }
    public function formPrint()
    {
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            if($_GET['challan_no'] != '')
            {   
                if(!empty($_GET))
                {
                    $challan_no = $_GET['challan_no'];
                    $year = $_GET['year'];
                    $month = $_GET['month'];
                    $mName = date("F", mktime(0, 0, 0, $month, 10)).'-'.$year;
                    $dataa = $this->db->query("SELECT * FROM `opd_bmw_form` where challan_no = ?", array((int) $challan_no))->result();
                    $sig = $this->db->query("SELECT bmw_signature,upload_path FROM `opd_bmw_signature` where challan_no = ?", array((int) $challan_no))->row();
                    if(isset($sig->bmw_signature)){
                    $pathFile = base_url().$sig->upload_path.$sig->bmw_signature;
                    $abc = '<img src="'.$pathFile.'" width="100px" height="70px">';
                    }else{
                        $abc = '&nbsp;';
                    }
                }
                $html = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"><html xmlns="http://www.w3.org/1999/xhtml"><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8" /><title>Patient Form</title></head><body><table width="100%" border="1"><tr><th colspan="2"><img src="'.site_url().'assets/image_used/tree.jpg" width="200px" height="160px"></th><th colspan="8" scope="row" align="center"><br><h1>GLOBAL ENVIROMENTAL SOLUTIONS</h1 ><strong align="center"><u>BIO MEDICAL WASTE MANAGEMENT, E.T.P., INCINERATION</u><br></strong><br>Plant :- Vill. Lamba Khera P.O. Khanpur, Gadarpur Road <br>Rudrapur (U.S Nagar) UK Pin :- 120012<br><strong>[Consent No. 40409 Valid UPTO 31-02-2021]</strong><br>The Bio (Management and handling rules), 1998 <br>SEE RULE 6 <br> <b> '. $challan_no .' </b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; SUHDULE IV &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b> '. $mName .' </b><br> (See Rule 6) <br>LABLE FOR TRANSPORT OF BIO MEDIACAL WASTE CONTAINERGS/BAGS<br></th></tr><tr><td><div align="center" width="10%">S No</div></td><th width="10%" scope="row"><div align="center">Cat No. Yellow Kg.</div></th><td width="10%"><div align="center">Cat No. Red Kg.</div></td><td width="10%"><div align="center">Cat No. Blue Kg.</div></td><td width="10%"><div align="center">Cat No. Black Kg.</div></td><td width="10%"><div align="center">Plastic Waste</div></td><td width="10%"><div align="center">Received Qty Per Kg</div></td><td width="10%"><div align="center">Total Kg.</div></td><td width="10%"><div align="center">  Waste Segragated.</div></td><td width="10%"><div align="center">  </div></td></tr>';
                $ci = 1;
                foreach($dataa as $val) {
                    $html .= '<tr><th scope="row"> '. $ci++ .' </th><td> '. $val->cat_no_yellow_kg .' </td><td>'. $val->cat_no_red_kg .'</td><td> '. $val->cat_no_blue_kg .' </td><td> '. $val->cat_no_black_kg .' </td><td> '. $val->plastic_waste .' </td><td> '. $val->received_qty_per_kg .' </td><td> '. $val->total_kg .' </td><td> '. $val->waste_segragated .' </td><td>  </td></tr>';
                }
                $html .='<tr><th colspan="10" align="right"><p>&nbsp;</p>For Global Enviromental Solution &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <br><br> '.$abc.' &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<br>Authorised Sign&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th><th></th></tr></table></body></html>';
                // echo $html;exit;
                $this->load->library('pdf');
                $dompdf = new Dompdf\Dompdf();
                $dompdf->loadHtml($html);
                $dompdf->setPaper('A4', 'landscape');
                $dompdf->render();
                $curr_time = strtotime(CURRENT_DATETIME);
                $pdf_name = 'PatientForm_'.$curr_time.random_int(5,50).".pdf";
                $dompdf->stream($pdf_name);
            }
        }
        else
        {
            redirect('/', 'refresh');
        }
        
    }
}