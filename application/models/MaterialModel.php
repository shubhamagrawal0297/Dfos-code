<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class MaterialModel extends CI_Model {
    
    protected $table_locations = 'locations';
    protected $table_sublocations = "sublocations";
    protected $table_user_department_locations = "user_department_locations";
    protected $table_materials_new = "materials_new";
    protected $table_material_store = "material_store";
    
    public function __construct()
    {
        parent::__construct();
    }
    
    public function getMaterialUnits()
    {
        $this->db->where("status",0);
        $res = $this->db->get("material_units");
        
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return array();
        }
    }
    public function getPlantListCompanywise($company_id)
    {
        $this->db->where("site_id IN (SELECT site_id FROM sites where company_id = '".$company_id."')");
        $res = $this->db->get("plants");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

    public function getMaterialTypeList($array_arg)
    {
        $this->db->select('mt.*,pl.plant_name,pl.plant_id,pl.site_id');
        $this->db->from("material_types mt");
        $this->db->join("plants pl", 'pl.plant_id = mt.plant_id');
        $this->db->where("pl.deleted_at","0000-00-00 00:00:00");
        $this->db->where("mt.deleted_at","0000-00-00 00:00:00");
        $this->db->where("mt.module_id",$array_arg['module_id']);
        $this->db->where("pl.site_id IN (SELECT site_id FROM sites where company_id = '".$array_arg['company_id']."')");
        $this->db->group_by("mt.materialtype_id");
        $this->db->order_by("mt.created_at","desc");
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

    public function getPlantMaterialTypeDropdown($plant_id,$module_id)
    {
        $this->db->select("material_type,materialtype_id");
        $this->db->where("plant_id",$plant_id);
        $this->db->where("module_id",$module_id);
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
     
     public function getLocationMaterialTypeDropdown($location_id,$module_id)
    {
        $this->db->select("material_type,materialtype_id");
        $this->db->where("location_id",$location_id);
        $this->db->where("module_id",$module_id);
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

    public function getPlantLocationDropdown($plant_id)
    {
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $company_id = $this->session->userdata('company_data')['company_id'];

        $query = "SELECT location_name,location_id from $this->table_locations  FIND_IN_SET('".$module_id."', resource_modules) AND location_id IN (SELECT location_id FROM materials WHERE deleted_at ='0000-00-00 00:00:00')";

        if($user_role == 6){
            $query .= " AND location_id IN (SELECT location_id FROM user_department_locations where user_id = '".$user_id."')";
        }

        $query .=" AND department_id IN (SELECT department_id FROM departments where plant_id = '".$plant_id."')";

        $res = $this->db->query($query);
                
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
        
    }

    public function getMaterialList($array_arg)
    {
        $this->db->select('ml.*,pl.plant_name,pl.plant_id,pl.site_id,mt.material_type');
        $this->db->from("materials ml");
        $this->db->join("material_types mt", 'mt.materialtype_id = ml.materialtype_id');
        $this->db->join("plants pl", 'pl.plant_id = ml.plant_id');
        $this->db->where("ml.deleted_at","0000-00-00 00:00:00");
        $this->db->where("mt.module_id",$array_arg['module_id']);
        $this->db->where("pl.site_id IN (SELECT site_id FROM sites where company_id = '".$array_arg['company_id']."')");
        $this->db->group_by("ml.material_id");
        $this->db->order_by("ml.created_at","desc");
        $res = $this->db->get("materials");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }
    public function getMaterialListLimit($table, $fieldname, $id)
    {   
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $tablename = 'table_'.$table;
        $this->db->where($fieldname, $id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->select('*');
        $this->db->order_by("created_at","desc");
        if($user_role == 2){
        $this->db->limit(5);
        }
        $res_login = $this->db->get($this->$tablename);
        if ($res_login->num_rows() > 0)
        {
                return $res_login->result();
        }
        else
        {
                return false;
        }
    }

    public function getIdWiseData($table, $fieldname, $id)
    {
        $tablename = 'table_'.$table;
        $this->db->where($fieldname, $id);
        $this->db->order_by("material_store_id","desc");
        $res = $this->db->get($this->$tablename)->row();
        return $res;
    }

    public function getnotmapMaterialList($array_arg)
    {
        $this->db->select('ml.*,pl.plant_name,pl.plant_id,pl.site_id,mt.material_type');
        $this->db->from("materials ml");
        $this->db->join("material_types mt", 'mt.materialtype_id = ml.materialtype_id');
        // $this->db->join("locations la", 'la.location_id = ml.location_id');
        $this->db->join("plants pl", 'pl.plant_id = ml.plant_id');
        $this->db->where("ml.material_id NOT IN (SELECT material_id FROM material_maps where plant_id = '".$array_arg['plant_id']."')");
        $this->db->where("ml.deleted_at","0000-00-00 00:00:00");
        $this->db->where("mt.module_id",$array_arg['module_id']);
        $this->db->where("pl.site_id IN (SELECT site_id FROM sites where company_id = '".$array_arg['company_id']."')");
        $this->db->group_by("ml.material_id");
        $this->db->order_by("ml.created_at","desc");
        $res = $this->db->get("materials");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

    public function getMaterialmapList($array_arg)
    {
        $this->db->select('ml.*,pl.plant_name,pl.plant_id,pl.site_id');
        $this->db->from("material_maps ml");
        $this->db->join("plants pl", 'pl.plant_id = ml.plant_id');
        $this->db->where("ml.deleted_at","0000-00-00 00:00:00");
        $this->db->where("pl.site_id IN (SELECT site_id FROM sites where company_id = '".$array_arg['company_id']."')");
        $this->db->group_by("ml.material_map_id");
        $this->db->order_by("ml.created_at","desc");
        $res = $this->db->get("material_maps");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }
     
    public function MaterialtypeList($plant_id,$module_id)
       {
     $this->db->select("material_type,materialtype_id");
        $this->db->where("plant_id",$plant_id);
        $this->db->where("module_id",$module_id);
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

    public function findMaterialLocationId($array_arg)
    {
        $this->db->select("location_id");
        $this->db->where("location_name",$array_arg['location_name']);
        $this->db->where("department_id IN (SELECT department_id FROM departments where plant_id = '".$array_arg['plant_id']."')");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("locations");

        if ($res->num_rows() > 0)
        {
            $location_data = $res->row();

            $this->db->select("material_id");
            $this->db->where("material_name",$array_arg['material_name']);
            $this->db->where("location_id",$location_data->location_id);
            $this->db->where("materialtype_id IN (SELECT materialtype_id FROM material_types WHERE module_id = '".$array_arg['module_id']."')");
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $res_mt = $this->db->get("materials");
            
            if ($res_mt->num_rows() > 0)
            {
                $material_data = $res_mt->row();
                return array("material_id"=>$material_data->material_id);
            }
            else
            {
                return "";
            }
        }
        else
        {
            return "";
        }
    }

    public function insertORupdateMaterialStock($data)
    {
        $this->db->insert('material_stocks',$data);
        return "Insert Success";

        /*$this->db->where('material_id',$data['material_id']);
        $q = $this->db->get('material_stocks');
        
        if ( $q->num_rows() > 0 ) 
        {
            unset($data['created_at']);
            $this->db->where('material_id',$data['material_id']);
            $this->db->update('material_stocks',$data);
            return "Update Success";
        } 
        else
        {
            $this->db->insert('material_stocks',$data);
            return "Insert Success";
        }*/
    }

    public function getMaterialLocationListApi($user_data)
    {
        $module_id = $user_data->module_id;
    
        $query = "SELECT * from $this->table_locations where location_id IN (SELECT location_id from $this->table_user_department_locations where user_id = ".$user_data->user_id." AND deleted_at = '0000-00-00 00:00:00') AND deleted_at = '0000-00-00 00:00:00' AND FIND_IN_SET('".$module_id."', resource_modules) AND location_id IN (SELECT location_id FROM materials WHERE deleted_at ='0000-00-00 00:00:00')";

        $res = $this->db->query($query);

        //echo $this->db->last_query();die();
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }
    
    public function getMaterialListLocationWise($array_arg)
    {
        $this->db->select('ml.*');
        $this->db->from("materials ml");
        $this->db->join("material_maps mp", 'mp.material_id = ml.material_id');
        $this->db->where("ml.deleted_at","0000-00-00 00:00:00");
        $this->db->where("mp.deleted_at","0000-00-00 00:00:00");
        $this->db->where("mp.location_id",$array_arg['location_id']);
        $this->db->group_by("ml.material_id");
        $this->db->order_by("ml.created_at","desc");
        $res = $this->db->get("materials");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

     
    // public function getMaterialListLocationWise($array_arg)
    // {
    //     $this->db->select('material_id,material_name');
    //     $this->db->where("location_id",$array_arg['location_id']);
    //     $this->db->where("materialtype_id IN (SELECT materialtype_id FROM material_types WHERE module_id = '".$array_arg['module_id']."')");
    //     $res = $this->db->get("materials");
        
    //     if ($res->num_rows() > 0)
    //     {
    //         return $res->result();
    //     }
    //     else
    //     {
    //         return array();
    //     }
    // }

    public function getAvailableStockMaterialWise($material_id)
    {
        $this->db->select('available_stock,material_updated_date,material_stock_id,last_available_stock,consume');
        $this->db->where("material_id",$material_id);
        $this->db->order_by("material_stock_id","desc");
        $res = $this->db->get("material_stocks");
        
        if ($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return "";
        }
    }

    public function getLastUpdatedStockMaterialValue($material_id)
    {
        $this->db->select('available_stock,material_updated_date,material_stock_id,last_available_stock');
        $this->db->where("material_id",$material_id);
        $this->db->order_by("material_stock_id","desc");
        $this->db->limit(1,0);
        $res = $this->db->get("material_stocks");
        
        if ($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return "";
        }
    }

    public function getMaterialDatabase($array_arg)
    {
        $this->db->select('ml.*,pl.plant_name,pl.plant_id,pl.site_id,la.location_name,mt.material_type');
        $this->db->from("materials ml");
        $this->db->join("material_types mt", 'mt.materialtype_id = ml.materialtype_id');
        $this->db->join("locations la", 'la.location_id = ml.location_id');
        $this->db->join("plants pl", 'pl.plant_id = ml.plant_id');
        $this->db->where("ml.deleted_at","0000-00-00 00:00:00");
        $this->db->where("mt.module_id",$array_arg['module_id']);
        if($array_arg['user_role'] == 2 || $array_arg['user_role'] == 4){
            $this->db->where("pl.site_id IN (SELECT site_id FROM sites where company_id = '".$array_arg['company_id']."')");
        }else if($array_arg['user_role'] == 5){
            $this->db->where("ml.plant_id",$array_arg['plant_id']);
        }else if($array_arg['user_role'] == 6){
            $this->db->where("ml.location_id IN (SELECT location_id FROM user_department_locations where user_id ='".$array_arg['user_id']."')");
        }
        $this->db->where("ml.material_id IN (SELECT material_id FROM material_stocks)");
        $this->db->group_by("ml.material_id");
        $res = $this->db->get("materials");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

     public function totalquantity($material_id)
    {
        $this->db->select_sum('quantity');
        $this->db->from('material_store');
        $this->db->where("material_id",$material_id);
        $this->db->where("flag", 1);
        $this->db->where("is_approved",1);
        $query = $this->db->get();
       return $query->row()->quantity;
    }

    public function totalconsumequantity($material_id)
    {
        $this->db->select_sum('quantity');
        $this->db->from('material_store');
        $this->db->where("material_id",$material_id);
        $this->db->where("flag", 2);
        $this->db->where("is_approved",1);
        $query = $this->db->get();
       return $query->row()->quantity;
    }
    
    public function totallastavailablequantity($material_id)
    {
        $this->db->select_sum('allocated_quantity');
        $this->db->from('material_maps');
        $this->db->where("material_id",$material_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $query = $this->db->get();
        
       return $query->row()->allocated_quantity;
    }
    
    public function getAvailableStockMaterialMapWise($material_map_id)
    {
        $this->db->select('available_stock,material_updated_date,material_stock_id,last_available_stock,consume');
        $this->db->where("material_map_id",$material_map_id);
        $this->db->order_by("material_stock_id","desc");
        $res = $this->db->get("material_stocks");
        
        if ($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return "";
        }
    }

    public function getMaterialMapid($material_id,$location_id)
    {
        $this->db->select('material_map_id');
        $this->db->where("location_id",$location_id);
        $this->db->where("material_id",$material_id);
        $this->db->order_by("material_map_id","desc");
        $res = $this->db->get("material_maps");
        
        if ($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return "";
        }
    }

      /*public function getmapmoduleAllData($module_id)
    {   
        $query = "select material_map.material_id, materials_new.material_name,  substring_index(substring_index( material_map.module_id,  ',', n), ',', -1 ) as module_id from material_map join
           ank_numbers on char_length(material_map.module_id) - char_length(replace(material_map.module_id, ',', '')) >= n - 1 
          JOIN materials_new ON material_map.material_id = substring_index( substring_index( materials_new.material_id, ',', n), ',', -1 )
         where substring_index( substring_index( material_map.module_id,  ',', n), ',', -1 ) = '".$module_id."'";
        $res = $this->db->query($query);
        
        if ($res->num_rows() > 0)
        {
             return $res->result();
        }
        else
        {
            return "";
        }
    }*/
    //Get Material list which is assigned to module    #changed by vipin @15mar2023
    public function getAssignedMaterialDropdown($array_arg){
        $this->db->where("company_id",$array_arg['company_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("materialsubsku_id IN (SELECT materialsubsku_id FROM materials_description WHERE find_in_set('".$array_arg['module_id']."',module_id) )");
        $res = $this->db->get("material_subSku");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    /*Get SKU list which is assigned to module  
    *Created By: Vipin
    *Created At: 26 June 2023
    */
    public function getAssignedSKUDropdown($array_arg){
        $this->db->select("material_types.*");
        $this->db->from("material_types");
        $this->db->join("materials_description", "material_types.materialtype_id = materials_description.materialtype_id", "inner");
        $this->db->where("material_types.company_id", $array_arg['company_id']);
        $this->db->where("material_types.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("materials_description.material_status", 0);
        $this->db->where("FIND_IN_SET('".$array_arg['module_id']."', material_types.module_id) > 0");
    
        $res = $this->db->get();
        
        if ($res->num_rows() > 0){
            return $res->result();
        } else {
            return array();
        }
    }
    //materials_description with key materialtype_id

    public function getMaterialAvalQtyApi($material_data){
        
        $this->db->select_sum('quantity');
        $this->db->from('material_store');
        $this->db->where("material_id",$material_data->material_id);
        $this->db->where("is_approved",1);
        $this->db->where("flag", 2);
        $query = $this->db->get();
        $total_qty = $query->row() ? $query->row()->quantity : 0;
        
        $total_qty = $total_qty + $material_data->initial_quantity;

        $this->db->select_sum('quantity');
        $this->db->from('material_store');
        $this->db->where("material_id",$material_data->material_id);
        $this->db->where("flag", 1);
        $this->db->where("is_approved",1);
        $query = $this->db->get();
        $total_consumed_qty = $query->row() ? $query->row()->quantity : 0;
        
        $total_available_qty = ($total_qty - $total_consumed_qty);
        
        return $total_available_qty;
    }

    /* kiran started for material mapping */
    public function getMaterialAssignedModules($material_id){
        $this->db->select("*,GROUP_CONCAT(module_id) as module_assigned");
        $this->db->where("material_id",$material_id);
        $query = $this->db->get("material_map");
        if($query->num_rows() > 0){
            return $query->row();
        }
    }
    public function getAssignedMaterialsForModule($module_id){
        $this->db->select("*,GROUP_CONCAT(material_id) as material_assigned");
        $this->db->where("module_id",$module_id);
        $query = $this->db->get("material_map");
        if($query->num_rows() > 0){
            return $query->row();
        }
    }
    public function getmapmoduleAllData($module_id){
        $query = "SELECT * FROM materials_new WHERE deleted_at = '0000-00-00 00:00:00' AND material_id IN (SELECT material_id FROM material_map WHERE module_id = '".$module_id."')";
        $res = $this->db->query($query);
        if ($res->num_rows() > 0){
             return $res->result();
        }else{
            return array();
        }
    }
    /* end*/

    public function materialTypeCount($array_arg) {
        $query = 'SELECT m.materialtype_id, t.material_type, count(*) as count FROM materials_new m LEFT JOIN material_types as t ON m.materialtype_id = t.materialtype_id where m.company_id = '.$array_arg["company_id"].' and m.deleted_at = "0000-00-00 00:00:00" group by m.materialtype_id';
        $res = $this->db->query($query);
        return $res->result();        
    }

    public function totalConsumeQuantityMonthWise($array_arg)
    {
        $this->db->select('Year(`created_at`) as year, DATE_FORMAT(`created_at`, "%M") as m, count(*) as count');
        $this->db->from('material_store');
        $this->db->where("material_id",$array_arg['material_id']);
        $this->db->where("deleted_at");
        $this->db->where("flag", 2);
        $this->db->where("is_approved",1);
        if($array_arg['year']){
            $this->db->where('Year(`created_at`) = ', $array_arg['year']);
        }
        if($array_arg['month']){
            $this->db->where('Month(`created_at`) = ', $array_arg['month']);
        }
        $this->db->group_by(array("Month(`created_at`)", "Year(`created_at`)"));
        $query = $this->db->get();
       return $query->result();
    }

    public function totalSpareCostMonthWise($array_arg)
    {
        if(!$array_arg['material_id']){
            return;
        }
        
        $query = 'SELECT Year(s.`created_at`) as y, DATE_FORMAT(s.`created_at`, "%M") as m, count(*) as c, m.material_cost, if(m.material_cost = "", 0, count(*) * m.material_cost) as count FROM material_store as s LEFT JOIN materials_new as m ON m.material_id = s.material_id where s.flag = 2 AND s.is_approved = 1 and s.material_id = '.$array_arg["material_id"].' and m.deleted_at = "0000-00-00 00:00:00" and s.deleted_at IS NULL group by Month(s.`created_at`), Year(s.`created_at`)';
        $res = $this->db->query($query);
        return $res->result();
    }

    public function materialLastConsumpeData($material_id)
    {
        $this->db->where("material_id",$material_id);
        $this->db->where("flag", 2);
        $this->db->where("is_approved",1);
        $this->db->where("deleted_at");
        $this->db->order_by("material_store_id","desc");
        $this->db->limit(1);
        $query = $this->db->get('material_store');
        if($query->num_rows() > 0){
            return $query->row();
        }
    }

    public function getMaterialFromMaterialType($array_arg)
    {
        if($array_arg['materialtype_id']){
            $this->db->where("materialtype_id",$array_arg['materialtype_id']);    
        }
        $this->db->where("company_id",$array_arg['company_id']);
        $this->db->where("deleted_at","0000-00-00 00:00");
        $res = $this->db->get("materials_new");

        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

    
    /* Material digital twin new maulik : 13-09-2024 ## show materials data also if not mapped with sub skus*/
    public function materialsListDigitalTwinNew($arg) 
    {
        $qrcodepath = site_url() . QR_CODE_PATH . "material/";

        $this->db->select("*,CASE WHEN md.material_qrcode !='' THEN CONCAT('".$qrcodepath."',md.material_qrcode) ELSE '' END as material_qrcode_url,(SELECT material_tag FROM material_tags WHERE materialtag_id  = md.materialtag_id  AND deleted_at = '0000-00-00 00:00:00') as material_tag_name,
            CASE 
                WHEN ms.material_sub_sku_type = '1' THEN 'RM'
                WHEN ms.material_sub_sku_type = '2' THEN 'PM'
                ELSE '' 
            END as material_sub_sku_type_label
        ");
        
        // Left join to include all material types, even if no sub-SKU is mapped
        $this->db->join('material_types as mt', 'md.materialtype_id = mt.materialtype_id', 'left');
        $this->db->join('material_subSku as ms', 'md.materialsubsku_id = ms.materialsubsku_id', 'left');
        // $this->db->join('material_subSku as ms','md.materialsubsku_id = ms.materialsubsku_id');
        
        // $this->db->where("md.user_id", $arg['user_id']); 
        $this->db->where("md.company_id", $arg['company_id']);
        $this->db->where("md.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("(mt.deleted_at = '0000-00-00 00:00:00' OR mt.deleted_at IS NULL)");
        $this->db->where("(ms.deleted_at = '0000-00-00 00:00:00' OR ms.deleted_at IS NULL OR ms.materialsubsku_id IS NULL)");

        // Apply search filter if provided
        if ($arg['searchValue']) {
            $this->db->having("(ms.material_sub_sku_code LIKE '%" . $arg['searchValue'] . "%' 
                OR ms.material_sub_sku LIKE '%" . $arg['searchValue'] . "%' 
                OR mt.material_sku_code LIKE '%" . $arg['searchValue'] . "%' 
                OR md.material_id LIKE '%" . $arg['searchValue'] . "%' 
                OR mt.material_type LIKE '%" . $arg['searchValue'] . "%'
                OR mt.material_unit LIKE '%" . $arg['searchValue'] . "%'
                OR ms.material_sub_sku_unit LIKE '%" . $arg['searchValue'] . "%'
                OR (CASE 
                    WHEN ms.material_sub_sku_type = '1' THEN 'RM' 
                    WHEN ms.material_sub_sku_type = '2' THEN 'PM' 
                    ELSE '' 
                END) LIKE '%" . $arg['searchValue'] . "%'
            )");
        }

        // Apply pagination if needed
        if ($arg['is_limit']) {
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }

        // Filter by material ID if machine_id is provided
        if ($arg['machine_id']) {
            $this->db->where("md.material_id", $arg['machine_id']);
        }

        // Order the result by material ID
        $this->db->order_by('md.material_id', 'DESC');

        // Execute the query
        $res = $this->db->get('materials_description as md');

        // Check if any rows were returned
        if (!$res->num_rows() > 0) {
            return $arg['is_total'] ? 0 : array();
        }

        $result = $res->result();

        // If total count is requested, return the count
        if ($arg['is_total']) {
            return count($result);
        }

        // Return the result data
        return $result;
    }
    /* end : 13-09-2024*/

    // public function materialsListDigitalTwinNew12092024($arg){
    //     $qrcodepath = site_url().QR_CODE_PATH."material/";

    //     $this->db->select("*,CASE WHEN md.material_qrcode !='' THEN CONCAT('".$qrcodepath."',md.material_qrcode) ELSE '' END as material_qrcode_url,(SELECT material_tag FROM material_tags WHERE materialtag_id  = md.materialtag_id  AND deleted_at = '0000-00-00 00:00:00') as material_tag_name
    //         ");
    //     $this->db->join('material_types as mt','md.materialtype_id = mt.materialtype_id','left');
    //     $this->db->join('material_subSku as ms','md.materialsubsku_id = ms.materialsubsku_id');
    //     $this->db->where("md.company_id",$arg['company_id']);
    //     $this->db->where("md.user_id", $arg['user_id']);      //@preamshankar@13062024 - To verify material based on user
    //     $this->db->where("md.deleted_at","0000-00-00 00:00:00");
    //     $this->db->where("ms.deleted_at","0000-00-00 00:00:00");
    //     $this->db->where("(mt.deleted_at = '0000-00-00 00:00:00' OR mt.deleted_at` IS null)"); 
    //     if($arg['searchValue']){
    //         $this->db->having("(material_sub_sku_code LIKE '%".$arg['searchValue']."%' OR material_sub_sku LIKE '%".$arg['searchValue']."%' OR material_sku_code LIKE '%".$arg['searchValue']."%' OR material_id LIKE '%".$arg['searchValue']."%' OR material_type LIKE '%".$arg['searchValue']."%')");
    //     }
    //     if($arg['is_limit']){
    //         $this->db->limit($arg['rowperpage'], $arg['start']);
    //     }
    //     if($arg['machine_id']){
    //         $this->db->where("material_id",$arg['machine_id']);
    //     }
    //     $this->db->order_by('material_id','DESC');
        
    //     $res = $this->db->get('materials_description as md');

    //     if (!$res->num_rows() > 0){
    //         return $arg['is_total'] ? 0 : array();
    //     }
    //     $result = $res->result();
        
    //     if($arg['is_total']){
    //         return count($result);
    //     }
      
    //    $data = $result;
    //     return $data;
    // }
    /* end */

    public function getMaterialAvalQtyJorrsStaticApi($material_data){
        $reworktype_answer = $material_data->reworktype_answer;
        $plus_forms = [2237,2239];
        $minus_forms = [2238,2251];
        if(in_array($material_data->form_id,[2237,2285])):
            $plus_forms = [2236];
            $minus_forms = [2237,2285];
        endif;
        if($material_data->form_id == 2239):
            $plus_forms = [2238];
            $minus_forms = [2239];
        endif;
        if($material_data->form_id == 2638):
            $plus_forms = [2772];
            $minus_forms = [2638];
        endif;
        if($material_data->form_id == 2772):
            $plus_forms = [2251];
            $minus_forms = [2638,2772];
        endif;
        
        $this->db->select_sum('quantity');
        $this->db->from('material_store');
        $this->db->where("material_id",$material_data->material_id);
        $this->db->where("is_approved",1);
        $this->db->where('deleted_at',null);
        $this->db->where_in("form_id",$plus_forms);
        if($material_data->form_id == 2239 && $reworktype_answer):
            $this->db->where("audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE answer = '".$reworktype_answer."')");
        endif;
        //$this->db->where("answer_id IN (SELECT fvf_main_ans_id FROM form_via_form_main_audit_answers WHERE fvf_main_form_id IN (".$plus_forms.") AND deleted_at = '0000-00-00 00:00')");
        $query = $this->db->get();
        $total_qty = $query->row() ? $query->row()->quantity : 0;

        $this->db->select_sum('quantity');
        $this->db->from('material_store');
        $this->db->where("material_id",$material_data->material_id);
        $this->db->where("is_approved",1);
        $this->db->where('deleted_at',null);
        $this->db->where_in("form_id",$minus_forms);
        if($material_data->form_id == 2239 && $reworktype_answer):
            $this->db->where("audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE answer = '".$reworktype_answer."')");
        endif;
        //$this->db->where("answer_id IN (SELECT fvf_main_ans_id FROM form_via_form_main_audit_answers WHERE fvf_main_form_id IN (".$minus_forms.") AND deleted_at = '0000-00-00 00:00')");
        $query = $this->db->get();
        $total_consumed_qty = $query->row() ? $query->row()->quantity : 0;
        
        $total_available_qty = ($total_qty - $total_consumed_qty);

        return $total_available_qty;
    }

    //@kiran@13052025 - Get assigned materials
    public function getAssignedMaterialsNew($arg){
        $this->db->select('*');
        $this->db->from('material_types');
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        $this->db->where('company_id', $arg['company_id']);
        $this->db->where("FIND_IN_SET('".$this->db->escape_str($arg['module_id'])."', module_id) >", 0, false);
        $skulist = $this->db->get();
        if($skulist->num_rows() > 0){
            return $skulist->result();
        }
        return false;
    }
    //end@kiran
}

?>