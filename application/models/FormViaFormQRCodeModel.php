<?php

Class FormViaFormQRCodeModel extends CI_Model
{
    public function getMainFormQRcodeList($array_arg){
        $this->db->select("*,(SELECT location_name FROM locations WHERE location_id = form_via_form_qrcodes.resource_id) as resource_name,(SELECT material_name FROM materials_new WHERE material_id = form_via_form_qrcodes.material_id) as material_name");
        $this->db->where("form_id",$array_arg['form_id']);
        $this->db->where("form_type",$array_arg['form_type']);
        $res = $this->db->get("form_via_form_qrcodes");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    
    public function checkQRcodeAlready($array_arg){
        $this->db->where("form_id",$array_arg['form_id']);
        $this->db->where("form_type",$array_arg['form_type']);
        if($array_arg['material_id'] && $array_arg['resource_id']){
            $this->db->where("material_id",$array_arg['material_id']);
            $this->db->where("resource_id",$array_arg['resource_id']);
        }else if($array_arg['resource_id']){
            $this->db->where("resource_id",$array_arg['resource_id']);
            $this->db->where("material_id",NULL);
        }else if($array_arg['material_id']){
            $this->db->where("material_id",$array_arg['material_id']);
            $this->db->where("resource_id",NULL);
        }
        $res = $this->db->get("form_via_form_qrcodes");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }

    public function generateFvfQRcodes($qrdata){
        $codeContents = json_encode($qrdata);
        $imagedir = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/qrcodes/";
        $image_name = time().random_int(0,100).".png";
        $data['codeContents'] = $codeContents;
        $data['image_name'] = $image_name;
        $data['imagedir'] = $imagedir;
        $image_name = $this->Sitefunction->generateQRcode($data);
        return $image_name;
    }
    
    public function getQRCodeResourceMaterialApi($fvf_qrcode_id){
        $this->db->select("fvf_qrcode_id,(SELECT location_name FROM locations WHERE location_id = form_via_form_qrcodes.resource_id) as resource_name,(SELECT material_name FROM materials_new WHERE material_id = form_via_form_qrcodes.material_id) as material_name");
        $this->db->where("fvf_qrcode_id",$fvf_qrcode_id);
        $res = $this->db->get("form_via_form_qrcodes");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }

    /*--------------------- Form Area Qrcodes 26072021 ----*/
    public function formArealistQrcodes($array_arg){
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("department_id NOT IN (SELECT area_id FROM form_via_form_areaqrcodes WHERE form_id = '".$array_arg['form_id']."' AND qr_type='area')");
        $this->db->where_in("department_id",$array_arg['area_ids']);
        $res = $this->db->get("departments");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function formAreaQrcodes($array_arg){
        $this->db->select("fa.*,dt.department_name as area_name");
        $this->db->from("form_via_form_areaqrcodes fa");
        $this->db->join("departments dt","fa.area_id = dt.department_id");
        $this->db->where("fa.form_id",$array_arg['form_id']);
        $this->db->where("fa.qr_type","area");
        $res = $this->db->get();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function formResourcelistQrcodes($array_arg){
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("location_id NOT IN (SELECT area_id FROM form_via_form_areaqrcodes WHERE form_id = '".$array_arg['form_id']."' AND qr_type = 'resource')");
        $this->db->where_in("location_id",$array_arg['area_ids']);
        $res = $this->db->get("locations");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function formResourceQrcodes($array_arg){
        $this->db->select("fa.*,la.location_name as area_name");
        $this->db->from("form_via_form_areaqrcodes fa");
        $this->db->join("locations la","fa.area_id = la.location_id");
        $this->db->where("fa.form_id",$array_arg['form_id']);
        $this->db->where("fa.qr_type","resource");
        $res = $this->db->get();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function generateFvfAreaQRcodes($qrdata){
        $codeContents = json_encode($qrdata);
        $imagedir = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/areaqrcodes/";
        $image_name = time().random_int(0,100).".png";
        $data['codeContents'] = $codeContents;
        $data['image_name'] = $image_name;
        $data['imagedir'] = $imagedir;
        $image_name = $this->Sitefunction->generateQRcode($data);
        return $image_name;
    }
}

?>