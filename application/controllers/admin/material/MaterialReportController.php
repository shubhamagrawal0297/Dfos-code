<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class MaterialReportController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('MaterialReportModel');
        $this->load->model('MaterialModel');
        $this->load->model('Sitefunction');
        $this->load->model('DigitalTwinModel');
        $this->load->model("EmailModel");
        $this->load->model("ReportColumnDynamicModel");
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
    }
    
   
    // List of materials which is planned for current date and recipe report view
    public function skuList()
    {
        //check if user is login
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            $arg['company_id'] = $this->session->userdata('company_data')['company_id'];
            // get sku data of production planed for today
            $data['material_type_list'] = $this->MaterialReportModel->productionPlaningMaterial($arg);
            $this->load->view('material/report/material_available_report',$data);
        }
        else
        {
            //redirect to login page if user is logged out
            redirect('/', 'refresh');
        }
    }
    // Quantity available of sub sku on the basis of filter and filter view of recipe report
    public function subSkuList($sku_id,$quantity = null)
    {
        //check if user is login
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            //all available sku against filter sku id
            $data['material_list'] = $this->MaterialReportModel->getSubSkuAvailability($sku_id);
            //check if there is custom quantity
            if(!empty($quantity)){
                $data['sku_quantity']['total_production_quantity'] = $quantity;
                $data['sku_quantity']['sku_id'] = $sku_id;
            }
            else
            {
                //condition for today production planning
                $where = array(
                'deleted_at' => '0000-00-00 00:00:00',
                'company_id' => $this->company_id,
                'start_date <=' => date('Y-m-d'),
                'end_date >=' => date('Y-m-d'),
                'sku_id ' => $sku_id,
            );
            //get all production planned today against sku id
            $data['sku_quantity'] = $this->db->order_by('id','desc')->get_where('tbl_sku_production_material_planning',$where)->row_array();
            $minvalue = $data['sku_quantity']['start_date'];
            $maxvalue = $data['sku_quantity']['end_date'];

            //get sku data against sku id
            $sku_data = $this->db->get_where('material_types',array('deleted_at' => '0000-00-00 00:00:00','company_id' => $this->company_id,'materialtype_id' => $sku_id))->row_array();

            // get all produced quantity in required range
            $produced_quantity = $this->db->select('sum(quantity) as p_qty')->where("posting_date BETWEEN '$minvalue' AND '$maxvalue'")->where(array('company_id' => $this->company_id,'material' => $sku_data['material_sku_code']))->get('material_production_upload')->row_array();
            // Remaining quantity to be produce
            $data['sku_quantity']['total_production_quantity'] = $data['sku_quantity']['total_production_quantity'] - $produced_quantity['p_qty'];
            }
            

            $this->load->view('material/report/material_available_report_filter',$data);
        }
        else
        {
            //redirect if user not logged in
            redirect('/', 'refresh');
        }
    }



    // update dynamic data in recipe report like unloading,intransit
    public function saveData($reciepe_id)
    {
        //check if user is login
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            //check if reciepe id exist
            if(!empty($reciepe_id)){
                //data to be updated
                $data = array(
                    'unloading' => $this->input->get('unloading_data'),
                    'intransit' => $this->input->get('intransit_data'),
                    'vendor_end' => $this->input->get('vendor_end_data')
                );
                //update data
                $this->db->where('id', $reciepe_id);
                $is_updated = $this->db->update('recipe_report', $data);
                //if data updated
                if($is_updated){
                    // Store the success message in flash data
                    echo json_encode(array('success' =>true, 'msg' => 'Quantity Update Successfully'));
                    exit();
                }
                else
                {
                    //Store the error message in flash data
                    echo json_encode(array('success' =>false, 'msg' => 'Some Error Occured'));
                    exit();
                }
            }
            else
            {
                //Store the error message in flash data
                echo json_encode(array('success' =>false, 'msg' => 'Reciepe Id not find.Please try again!!!'));
                exit();
            }
        }
        else
        {
            //Store the error message in flash data
            echo json_encode(array('success' =>false, 'msg' => 'Please Login again'));
                exit();
        }
    }
    // Book sub sku for material
    public function book()
    {
        //check if user is login
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            //Recieve post data
            $sku_id = $this->input->post('sku_id');
            $sku_qty = $this->input->post('sku_qty');
            $m_id = $this->input->post('m_id');
            $qty_required = $this->input->post('qty_required');
            $date = CURRENT_DATETIME;

            //all sub sku going to booked for specific sku
            foreach ($m_id as $value) {
                // get data on the basis of id
                $r_data = $this->db->get_where('recipe_report',array('id' => $value))->row_array();

                //Insert data
                $insert_data['user_id'] = $this->user_id;
                $insert_data['module_id'] = $this->module_id;
                $insert_data['company_id'] = $this->company_id;
                $insert_data['material_id'] = $sku_id;
                $insert_data['material_quantity'] = $sku_qty;
                $insert_data['sub_sku_code'] = $r_data['material'];
                $insert_data['book_quantity'] = $qty_required[$value];
                $insert_data['created_at'] = $date;
                $this->db->insert('material_book',$insert_data);
            }

            // Redirect back to previous page
            redirect($_SERVER['HTTP_REFERER']);
            exit;
        }
        else
        {
            //redirect if user not logged in
            redirect('/', 'refresh');
        }
    }

    //combine report of all planned material with the availablity of their sub sku
    public function requirementReport()
    {
        //check if user is login
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {

            //get all user mapped with module
            $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
            $data['user_list'] = $this->DigitalTwinModel->digitaltwinUsers($array_arg);
            // get all material planned for today
            $arg['company_id'] = $this->session->userdata('company_data')['company_id'];
            $data['material_type_list'] = $material_type_list = $this->MaterialReportModel->productionPlaningMaterial($arg);
            $ids = array_column($material_type_list, 'materialtype_id');
            // if(!empty($ids)){
            //     $this->db->where_in('md.materialtype_id',$ids);
            // }

            //get all mapped sub sku with material
            $this->db->join('material_subSku as ms','md.materialsubsku_id = ms.materialsubsku_id','left');
            $sku_list = $this->db->get_where('materials_description as md',array('md.deleted_at' => '0000-00-00 00:00:00','ms.company_id' => $this->company_id))->result_array();
            // manipulate sku list to add some data
            foreach ($sku_list as $value) {
                $data['sort_sku_list'][$value['materialsubsku_id']][$value['materialtype_id']] = $value;
                $data['sort_sku_list'][$value['materialsubsku_id']]['name'] = $value['material_sub_sku'];
                $data['sort_sku_list'][$value['materialsubsku_id']]['code'] = $value['material_sub_sku_code'];
                $data['sort_sku_list'][$value['materialsubsku_id']]['type'] = $value['material_sub_sku_type'];
            }
            //get last row to get last uploaded stock upload
            $last_row_data = $this->db->select('*')->order_by('id','desc')->get_where('recipe_report',array('company_id' => $this->company_id))->row();
            $last_id = $last_row_data->last_id;

            //get all value on the basis of last row id
            $this->db->select('rr.*,ms.*,sum(rr.unrestricted) as available_qty,sum(rr.in_quality) as t_in_quality,sum(rr.blocked) as t_blocked,sum(rr.internal_intransit) as t_internal_intransit')->where(array('rr.last_id' => $last_id))
            ->join('material_subSku as ms','ms.material_sub_sku_code = rr.material')->group_by('rr.material')
            ;
            $material_list = $this->db->get('recipe_report as rr')->result();
            foreach ($material_list as $value) {
                $data['material_list'][$value->materialsubsku_id] = $value;
            }
            // echo '<pre>';
            // print_r($data);
            // exit;
            $this->load->view("material/report/material_requirement_report", $data);
        }
        else
        {
            //redirect to login if user is not logged in
            redirect('/', 'refresh');
        }
        
    }
    // send mail with remarks to the linked user for sub sku
    public function sendMail()
    {

        //check if user is login
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            $active_module = $this->Sitefunction->getIdWiseData("modules","module_id",$this->module_id);
            if($active_module->notification_status != 1){
                echo json_encode(array('success' =>true, 'msg' => 'Email Notification disable from Admin'));
                exit();
            }
            //all data of selected row from datatable 
            $row_data = json_decode($this->input->post('data'),true);

            //header of datatable
            $head_data = $this->input->post('column_name');
            $userid = $this->input->post('userid');

            //get email id from user id
            $user = $this->db->select('group_concat(email) as email')->where_in('user_id',implode(',', $userid),false)->get('users')->row();

            // save data to database of sent mail
            foreach ($row_data as $value) {
                $length = count($value);
                $insert_data['user_id'] = $this->user_id;
                $insert_data['plant_id'] = $this->plant_id;
                $insert_data['module_id'] = $this->module_id;
                $insert_data['sub_sku_code'] = $value['2'];
                $insert_data['item_type'] = $value['3'];
                $insert_data['item_desc'] = $value['4'];
                $insert_data['header'] = json_encode($head_data);
                $insert_data['data'] = json_encode($value);
                $insert_data['stock'] = $value[$length-4];
                $insert_data['total_req'] = $value[$length-3];
                $insert_data['diff'] = $value[$length-2];
                $insert_data['remarks'] = $value[$length-1];
                $insert_data['mail_user_id'] = implode(',', $userid);
                $insert_data['mail_user_email'] = $user->email;
                $insert_data['created_at'] = CURRENT_DATETIME;
                $insert_data['company_id'] = $this->company_id;
               $this->db->insert('material_requirement_mail',$insert_data);
            }
            // remove first two data from header
            array_splice($head_data, 0, 2);
            $data['head_data'] = $head_data;
            $data['row_data'] = $row_data;
            //load excel library
            $this->load->library("excel");
            //create object
            $this->excel = new PHPExcel();

            //set excel data
            $this->excel->setActiveSheetIndex(0);
            $this->excel->getActiveSheet()->setTitle('Countries');
            $this->excel->getActiveSheet()->fromArray($head_data, null, 'A1');
            $i = 2;
            foreach($row_data as $value){
                // remove first two blank column in report 
                array_splice($value, 0, 2); 
                $this->excel->getActiveSheet()->fromArray($value, null, 'A'.$i);
                $i++;
            }

            $filename='MaterialRequirement.xls'; //save our workbook as this file name
            header('Content-Type: application/vnd.ms-excel'); //mime type
            header('Content-Disposition: attachment;filename="'.$filename.'"'); //tell browser what's the file name
            header('Cache-Control: max-age=0'); //no cache

            //save it to Excel5 format (excel 2003 .XLS file), change this to 'Excel2007' (and adjust the filename extension, also the header mime type)
            //if you want to save it as .XLSX Excel 2007 format
            $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
            //save on server
            $array_cmd = array("pathInfo"=>'uploads/send_mail/');
            $this->Sitefunction->createDirectoryMultiple($array_cmd);
            $path = FCPATH.'uploads/send_mail/'.$filename;
            $objWriter->save($path);

            //mail content
            $msg = $this->load->view("material/report/send_email_view", $data,true);

            $subject = 'Material Requirement Report';
            $email = $user->email;
            // $email = 'vipin.mangla@designx.in'; 

            //send mail
            $res = $this->EmailModel->sendEmail($email,null,$subject,$msg,null,$path);
            if($res){ 
                //Store the success message in flash data if mail sent
                echo json_encode(array('success' =>true, 'msg' => 'Email send successfully'));
                exit();
            } else {
                //Store the error message in flash data if mail not sent
                echo $this->email->print_debugger();                      
            }
        }
        else
        {
            //Store the error message in flash data if user not logged in
            echo json_encode(array('success' =>false, 'msg' => 'Please Login again'));
                exit();
        }

    }

    // Get all booked material data
    public function bookedReport(){
        //check if user is login
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            //get booked data of material
            $where = array(
                'mb.company_id' => $this->company_id,
                'mb.module_id' => $this->module_id,
                'mb.user_id' => $this->user_id,
                'mb.deleted_at' => '0000-00-00 00:00:00',

            );
            $data['booking_list'] = $this->db->select('mb.*,mt.material_type,mt.material_sku_code')
            ->where($where)
            ->join('material_types mt', 'mb.material_id = mt.materialtype_id')
            ->group_by('material_id,mb.created_at')
            ->order_by('mb.material_book_id','desc')
            ->get('material_book mb')->result();
            $this->load->view('material/report/material_booked_report',$data);
        }
        else
        {
            //redirect to login if user not logged in
            redirect('/', 'refresh');
        }
    }

    // show data of subsku which is already booked
    public function getBooked_material(){
        $sku_id = $this->input->post('sku_id');
        $date = $this->input->post('date');
        $where = array(
            'mb.material_id' => $sku_id,
            'mb.created_at' => $date,
            'ms.company_id' => $this->company_id
            // 'mb.user_id' => $date
        );
        // get all booked sub sku filter with material
        $data = $this->db->select('*')
        ->where($where)
        ->join('material_subSku ms','mb.sub_sku_code = ms.material_sub_sku_code','left')
        ->get('material_book mb')->result();
        $res_data = '<table id="sample_2" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Sub Sku Name</th>
                        <th>Sub Sku Code</th>
                        <th>Booked Quantity</th>
                     </tr>
                </thead>
                <tbody>';
        foreach ($data as $value) {
           $res_data .= '<tr>
                        <td>'.$value->material_sub_sku.'</td>
                        <td>'.$value->material_sub_sku_code.'</td>
                        <td>'.round($value->book_quantity,3).'</td>
                        </tr>';
        }
        $res_data .= '</tbody></table>
        <script type="text/javascript">$("#sample_2").dataTable();</script>
        '; 
        // return view of model of sub sku booked
        echo $res_data;         
    }


    // unbook material to free subsku
    public function unBooked_material(){
        //check if user is login
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            $sku_id = $this->input->post('sku_id');
            $date = $this->input->post('date');
            $where = array(
                'material_id' => $sku_id,
                'created_at' => $date,
            );
            //unbook booked subsku
            $is_updated = $this->db->update('material_book',array('deleted_at' =>CURRENT_DATETIME),$where);
            if($is_updated){
                //store success msg flashdata if data updated
                echo json_encode(array('success' =>true, 'msg' => 'UnBooked Successfully'));
                exit();
            }
            else
            {
                //store error msg flashdata if data not updated
                echo json_encode(array('success' =>false, 'msg' => 'Some Error Occured'));
                exit();
            }
        }
        else
        {
            //store error msg in flashdata if user not logged in
            echo json_encode(array('success' =>false, 'msg' => 'Please Login again'));
                exit();
        }
             
    }



    //report of mail send to user for material Requirement
    public function sendMailReport(){
        //check if user is login
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID']))
        {
            $rid = $this->input->get("rid");
            if(!empty($rid)){
                $data['report_data'] = $this->Sitefunction->getIdWiseData("tbl_iot_report_label","id",$rid);
            }
            $where = array(
                'company_id' => $this->company_id,
                'module_id' => $this->module_id,
                'user_id' => $this->user_id,
                'deleted_at' => '0000-00-00 00:00:00',

            );
            //get all sent mail 
            $data['email_list'] = $this->db->select('*')
            ->where($where)
            ->get('material_requirement_mail')->result();
            $this->load->view('material/report/material_email_report',$data);
        }
        else
        {
            //redirect to login if user not logged in 
            redirect('/', 'refresh');
        }
    }
}

?>