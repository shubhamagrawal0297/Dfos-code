<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class MaterialReportModel extends CI_Model {
    
    protected $table_locations = 'locations';
    protected $table_sublocations = "sublocations";
    protected $table_user_department_locations = "user_department_locations";
    protected $table_materials_new = "materials_new";
    protected $table_material_store = "material_store";
    
    public function __construct()
    {
        parent::__construct();
    }
    
    public function skuList($company_id,$plant_id='')
    {
        $this->db->select("material_type,materialtype_id,material_sku_code");
        if(!empty($plant_id)){
            $this->db->where("plant_id",$plant_id);
        }
        $this->db->where("company_id",$company_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("material_types");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }
    public function getSubSkuAvailability($sku_id){
        $last_row_data = $this->db->select('*')->order_by('id','desc')->get_where('recipe_report',array('company_id' => $this->company_id))->row();
        $last_id = $last_row_data->last_id;
        $res = $this->db->select('md.*,rr.*,ms.*,sum(rr.unrestricted) as available_qty,sum(rr.in_quality) as t_in_quality,sum(rr.blocked) as t_blocked,sum(rr.internal_intransit) as t_internal_intransit,rr.created_on as rcreated_at')
        ->from('materials_description as md')
        ->where(array('md.deleted_at' => '0000-00-00 00:00:00','md.materialtype_id' => $sku_id,'rr.last_id' => $last_id,'rr.company_id' => $this->company_id))
        ->join('material_subSku as ms','md.materialsubsku_id = ms.materialsubsku_id')
        ->join('recipe_report as rr','ms.material_sub_sku_code = rr.material','inner')
        ->group_by('ms.material_sub_sku_code')
        ->get();
        // print_r($res->result());
        // exit;
        // $res = $this->db->query($query);
        if ($res->num_rows() > 0){
             return $res->result();
        }else{
            return array();
        }
    }

    public function getSubSkuBooked($material_sub_sku_code,$rcreated_at)
    {
        $where = array(
            // 'DATE_FORMAT(created_at, "%Y-%m-%d")=' => date('Y-m-d'),
            'created_at >=' => $rcreated_at,
            'deleted_at' => '0000-00-00 00:00:00',
            'sub_sku_code' => $material_sub_sku_code
        );
        return $this->db->select('sum(book_quantity) as booked,sub_sku_code')->get_where('material_book',$where)->row();
    }

    public function productionPlaningMaterial($arg)
    {
        $where = array(
                'mt.deleted_at' => '0000-00-00 00:00:00',
                'mt.company_id' => $arg['company_id'],
                'mp.start_date <=' => date('Y-m-d'),
                'mp.end_date >=' => date('Y-m-d'),
                'mp.deleted_at' => '0000-00-00 00:00:00',
            );
        $this->db->select('*')->join('material_types as mt','mt.materialtype_id = mp.sku_id','left'); 
        $data =  $this->db->get_where('tbl_sku_production_material_planning as mp',$where)->result();
        $i = 0;
        foreach ($data as $value) {
            $minvalue = $value->start_date;
            $maxvalue = $value->end_date;
            $this->db->where('material',$value->material_sku_code);
            $produced_quantity = $this->db->select('ifnull(sum(quantity),0) as p_qty')->where("posting_date BETWEEN '$minvalue' AND '$maxvalue'")->get('material_production_upload')->row_array();

            // $data['sku_quantity']['total_production_quantity'] = $data['sku_quantity']['total_production_quantity'] - $produced_quantity['p_qty'];
            $value->produced_qty = $produced_quantity['p_qty'];
            $value->remaining = $value->total_production_quantity - $produced_quantity['p_qty'];
            $res_data[$i] = $value;
            $i++;
        }
        return $res_data;
    }

    public function planList($arg)
    {
        if(!empty($arg['plan_id'])){
            $where['id'] = $arg['plan_id'];    
        }
        $where['mp.company_id'] = $arg['company_id'];
        // $where['module_id'] = $arg['module_id'];
        $where['mp.deleted_at'] = '0000-00-00 00:00:00';
        if($arg['offset'] !== ''){
            $this->db->limit($arg['page_limit'], $arg['offset']);
        }
        $this->db->select('id,sku_id,total_production_quantity,is_booked,start_date,end_date,material_type,material_sku_code,mp.created_at');
         $this->db->join('material_types as mt','mt.materialtype_id = mp.sku_id','left');
         // $this->db->join('(select material,sum(quantity) as qty from material_production_upload group by material) as mpu','mt.material_sku_code = mpu.material');
        $this->db->from('tbl_sku_production_material_planning as mp');
        $this->db->where($where);
        $this->db->order_by('id','desc');
        $data = $this->db->get()->result();
        $i = 0;
        foreach ($data as $value) {
            $minvalue = $value->start_date;
            $maxvalue = $value->end_date;
            $this->db->where('material',$value->material_sku_code);
            $produced_quantity = $this->db->select('ifnull(sum(quantity),0) as p_qty')->where("posting_date BETWEEN '$minvalue' AND '$maxvalue'")->get('material_production_upload')->row_array();

            // $data['sku_quantity']['total_production_quantity'] = $data['sku_quantity']['total_production_quantity'] - $produced_quantity['p_qty'];
            $value->produced_qty = $produced_quantity['p_qty'];
            $value->remaining = $value->total_production_quantity - $produced_quantity['p_qty'];
            $res_data[$i] = $value;
            $i++;
        }
        return $res_data;
    }
    
}

?>