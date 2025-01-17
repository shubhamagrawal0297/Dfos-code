<?php

Class Form_qrcode_model extends CI_Model {
	
    public function __destruct() {
        $this->db->close();
    }
    /* To get detail of resource qr type in QrCode Question type
    *  Created by: Vipin
    * Created At: 25Jan2024
    */
    public function getResourceQrData($arg)
    {
        $this->db->select('mp.mould_name,pp.total_plan_production,pp.start_date,pp.start_time,pp.end_date,pp.end_time');
        $this->db->order_by('pp.id', 'DESC');
        $this->db->limit(1,0);
        $this->db->join('tbl_mould_planning mp','pp.mould_id = mp.mould_id');
        $query = $this->db->get_where('tbl_production_planning pp',array('pp.location_id' => $arg['location_id']));
        if($query->num_rows() > 0){
            $resource_planning =$query->row();
            $return_data = array(
                'Model Name' => $resource_planning->mould_name,
                'Planned Quantity' => $resource_planning->total_plan_production,
                'Start Time' => $resource_planning->start_date.' '.$resource_planning->start_time,
                'End Time' => $resource_planning->end_date.' '.$resource_planning->end_time
            );
            return $return_data;
        }
        else
        {
            return [];
        }
    }

    /* To get detail of model qr type in QrCode Question type
    *  Created by: Vipin
    * Created At: 25Jan2024
    */
    public function getModelQrData($arg)
    {
        $this->db->select('l.location_name,pp.total_plan_production');
        $this->db->order_by('pp.id', 'DESC');
        $this->db->limit(5,0);
        $this->db->join('locations l','pp.location_id = l.location_id');
        $query = $this->db->get_where('tbl_production_planning pp',array('pp.mould_id' => $arg['model_id']));
        if($query->num_rows() > 0){
            $model_planning =$query->result();
            foreach ($model_planning as $value) {
                $return_data[] = array(
                    'Machine' => $value->location_name,
                    'Planned Quantity' => $value->total_plan_production,
                );
            }
            return  $return_data;
        }
        else
        {
            return [];
        }
    }

}
?>