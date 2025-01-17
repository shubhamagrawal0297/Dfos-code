<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class ImageRepositoryModel extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function getCompanyAnswerImages($companyId, $start_date=null, $end_date=null)
    {
        $this->db->select('ans.fvf_main_ans_id,ans.fvf_main_form_id,ans.fvf_main_audit_id, ans.answer, ans.answer_image, ans.task_completion_image, ans.fvf_main_field_type, ans.created_at,a.auditor_signature,f.form_logo');
        $this->db->from('form_via_form_main_audit_answers ans');
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = ans.fvf_main_form_id');
        $this->db->join('form_via_form_main_audits a', 'a.fvf_main_audit_id = ans.fvf_main_audit_id');
        $this->db->where('f.company_id', $companyId);
        if($start_date && $end_date){ // @kiran@06012025
            $this->db->where("DATE(ans.created_at) >=",$start_date);
            $this->db->where("DATE(ans.created_at) <=",$end_date);
        }
        $this->db->where("(ans.answer_image !='' OR (ans.fvf_main_field_type = 'MultipleImage' AND ans.answer !='') OR (ans.is_nc_marked = 1 AND ans.task_completion_image !=''))");
        $query = $this->db->get();
        return $query->result_array();
    }

    public function getCompanyAnswerImagesBk($companyId, $month, $year)
    {
        $this->db->select('ans.fvf_main_ans_id,ans.fvf_main_form_id,ans.fvf_main_audit_id, ans.answer, ans.answer_image, ans.task_completion_image, ans.fvf_main_field_type, ans.created_at,qr.qrcode,a.auditor_signature,f.form_logo');
        $this->db->from('form_via_form_main_audit_answers ans');
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = ans.fvf_main_form_id');
        $this->db->join('form_via_form_main_audits a', 'a.fvf_main_audit_id = ans.fvf_main_audit_id');
        $this->db->join('form_via_form_areaqrcodes qr', 'qr.form_id = f.fvf_main_form_id', 'left');
        $this->db->where('f.company_id', $companyId);
        $this->db->where("(ans.answer_image !='' OR (ans.fvf_main_field_type = 'MultipleImage' AND ans.answer !='') OR qr.qrcode!='' OR ans.task_completion_image!='')");
        $query = $this->db->get();
        return $query->result_array();
    }

    public function getCompanyAnswerQrCode($companyId)
    {
        $this->db->select('qr.qrcode');
        $this->db->from('form_via_form_areaqrcodes qr');
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = qr.form_id');
        $this->db->where('f.company_id', $companyId);
        $this->db->where("qr.qrcode!=''");
        $query = $this->db->get();
        return $query->result_array();
    }

    // public function getCompanyFormDetails($companyId)
    // {
    //     $this->db->select('fo.fvf_main_field_option_image,f.fvf_main_qrcode,ff.fvf_main_field_image');
    //     $this->db->from('form_via_form_main_fields ff');
    //     $this->db->join('form_via_form_main_field_options fo', 'fo.fvf_main_field_id = ff.fvf_main_field_id');
    //     $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = ff.fvf_main_form_id');
    //     $this->db->where('(fo.fvf_main_field_option_image!="" OR f.fvf_main_qrcode!="" OR ff.fvf_main_field_image!="")');
    //     $this->db->where('f.company_id', $companyId);
    //     $query = $this->db->get();
    //     return $query->result_array();
    // }

    public function getCompanyFormFieldOption($companyId)
    {
        $this->db->select('fo.fvf_main_field_option_image');
        $this->db->from('form_via_form_main_field_options fo');
        $this->db->join('form_via_form_main_fields ff', 'fo.fvf_main_field_id = ff.fvf_main_field_id');
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = ff.fvf_main_form_id');
        $this->db->where('(fo.fvf_main_field_option_image!="")');
        $this->db->where('f.company_id', $companyId);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function getCompanyFormMainQrCode($companyId)
    {
        $this->db->select('f.fvf_main_qrcode');
        $this->db->from('form_via_form_main_forms f');
        $this->db->where('(f.fvf_main_qrcode!="")');
        $this->db->where('f.company_id', $companyId);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function getCompanyFormFieldImage($companyId)
    {
        $this->db->select('ff.fvf_main_field_image');
        $this->db->from('form_via_form_main_fields ff');
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = ff.fvf_main_form_id');
        $this->db->where('(ff.fvf_main_field_image!="")');
        $this->db->where('f.company_id', $companyId);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function getCompanyFormFieldPdf($companyId)
    {
        $this->db->select('ff.fvf_main_field_pdf');
        $this->db->from('form_via_form_main_fields ff');
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = ff.fvf_main_form_id');
        $this->db->where('(ff.fvf_main_field_pdf!="")');
        $this->db->where('f.company_id', $companyId);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function getCompanyFormFieldVideo($companyId)
    {
        $this->db->select('ff.fvf_main_field_video');
        $this->db->from('form_via_form_main_fields ff');
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = ff.fvf_main_form_id');
        $this->db->where('(ff.fvf_main_field_video!="")');
        $this->db->where('f.company_id', $companyId);
        $query = $this->db->get();
        return $query->result_array();
    }
}
