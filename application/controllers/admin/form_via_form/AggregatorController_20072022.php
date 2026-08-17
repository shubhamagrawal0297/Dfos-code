<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

//ini_set('display_errors',1);

class AggregatorController extends CI_Controller {

    public function __construct(){
        parent::__construct();
        
        /* Web view Report */
        $url_module_id = $this->input->get("module_id");
        $Authorization = $this->input->get("Authorization");
        $arg = array("module_id"=>$url_module_id,"Authorization"=>$Authorization);
        $is_web_view = $this->User->validateIsWebViewCall($arg);
        if(!$is_web_view){
            if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
                redirect("login",'refresh');
                die();
            }
        }
        /* end */
        
        $this->data = array();
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->user_data = $this->Sitefunction->fetchData("users",array("user_id"=>$this->user_id),"user_id,user_type,user_modules")[0] ?? "";
        $this->load->model('FormViaFormAggregatorModel');
    }

    public function aggregateDashboard(){

        $section_btn = $this->input->get('section_btn');
        $this->data['section_btn'] = $section_btn ?? 'water';
        $this->data['filter_btn'] = 'yearly';

        $arg_area = array("user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_id"=>$this->module_id,"company_id"=>$this->company_id);
        $this->data['areas'] = $this->FormViaFormAggregatorModel->fetchFormAreas($arg_area);
        $this->data['section_btns'] = $this->FormViaFormAggregatorModel->esgSectionBtns();

        $arg = array("company_id"=>$this->company_id,"filter_btn"=>$this->data['filter_btn'],"section_btn"=>$this->data['section_btn']);
        $this->getSectionsData($arg);
        
        $this->data['years'] = $this->FormViaFormAggregatorModel->yearAry();
        end($this->data['years']);
        $arg['year_filter'] = $this->data['years'][key($this->data['years'])];
        $this->getSectionsDataIntensity($arg);
        $this->data['year_filter'] = $arg['year_filter'];
        $this->load->view('form_via_form/aggregator/dashboard',$this->data);
    }

    public function aggregateDashboardFilter()
    {
        $area_id = $this->input->get("area_id");
        $section_btn = $this->input->get("section_btn");
        $filter_btn = $this->input->get("filter_btn");
        $safety_tag = $this->input->get("safety_tag");
        $safety_tag2 = $this->input->get("safety_tag2");

        $this->data['section_btn'] = $section_btn;
        $this->data['filter_btn'] = $filter_btn;
        
        $arg = array("company_id"=>$this->company_id,"filter_btn"=>$this->data['filter_btn'],"section_btn"=>$this->data['section_btn'],"area_id"=>$area_id,'safety_tag'=>$safety_tag,"safety_tag2"=>$safety_tag2);
        $this->getSectionsData($arg);

        $data_return = array("intensity_data"=>$this->data['intensity_data'],"split_data"=>$this->data['split_data'],"distribution_data"=>$this->data['distribution_data'],"recycling_data"=>$this->data['recycling_data'],"intensity2_data"=>$this->data['intensity2_data']);
        
        print_r(json_encode($data_return));
    }

    function getSectionsData($arg)
    {
        if($this->data['section_btn'] == 'water'):

            $arg['tag_array'] = ['water_withdrawl','total_production','water_intensity'];
            $arg['labels'] = ['Water (KL)','Production (MT)'];
            $arg['colors'] = ['#6BE5E8','#DBB576'];
            $arg['is_intensity'] = 'Intensity (KL/MT)';
            $arg['intensity_tag'] = 'water_intensity';
            $arg['title'] = 'INTENSITY';
            $arg['is_multi_yaxis'] = true;
            $this->data['intensity_data'] = $this->FormViaFormAggregatorModel->intensityChartData($arg);

            $arg['tag_array'] = ['water_withdrawl','water_effluent','water_recycled'];
            $arg['labels'] = ['Withdrawn Water (KL)','Effluent Water (KL)','Recycled Water (KL)'];
            $arg['colors'] = ['#6BE5E8','#88c1db','#0b6aa1'];
            $arg['is_intensity'] = '';
            $arg['title'] = 'SPLIT';
            $arg['is_multi_yaxis'] = false;
            $arg['graph_type'] = 'bar';
            $this->data['split_data'] = $this->FormViaFormAggregatorModel->intensityChartData($arg);

            $arg['tag_array'] = ['water_facility','water_production','water_utility'];
            $arg['labels'] = ['Facility','Production','Utility'];
            $arg['title'] = 'DISTRIBUTION';
            $arg['colors'] = ['#2C8BB9','#30356D','#2E5F99'];
            $this->data['distribution_data'] = $this->FormViaFormAggregatorModel->waterPieChart($arg);

            $arg['tag_array'] = ['water_recycled','water_withdrawl'];
            $arg['labels'] = ['Re-Cycled','Withdrawl'];
            $arg['title'] = 'RECYCLING STATUS';
            $arg['colors'] = ['#2C8BB9','#30356D','#2E5F99'];
            $this->data['recycling_data'] = $this->FormViaFormAggregatorModel->waterPieChart($arg);
        endif;

        if($this->data['section_btn'] == 'energy'):
            
            $arg['tag_array'] = ['electricity_total','total_production','energy_intensity'];
            $arg['labels'] = ['Energy (GJ)','Production (MT)'];
            $arg['colors'] = ['#FC681E','#DBB576'];
            $arg['is_intensity'] = 'Intensity (GJ/MT)';
            $arg['title'] = 'INTENSITY';
            $arg['intensity_tag'] = 'energy_intensity';
            $arg['is_multi_yaxis'] = true;
            $this->data['intensity_data'] = $this->FormViaFormAggregatorModel->intensityChartData($arg);
            
            $arg['tag_array'] = ['electricity_renewable','electricity_non_renewable'];
            $arg['labels'] = ['Renewable (GJ)','Non - renewable (GJ)'];
            $arg['colors'] = ['#51B152','#ED3833'];
            $arg['is_intensity'] = '';
            $arg['title'] = 'SPLIT';
            $arg['is_stacked'] = true;
            $arg['is_multi_yaxis'] = false;
            $arg['graph_type'] = 'bar';
            $this->data['split_data'] = $this->FormViaFormAggregatorModel->intensityChartData($arg);
            
            $arg['tag_array'] = ['fuel_renewable','fuel_non_renewable'];
            $arg['labels'] = ['Renewable Fuel','Non - renewable Fuel'];
            $arg['title'] = 'FUEL BIFURCATION';
            $arg['colors'] = ['#FF78B2','#FF1617'];
            $this->data['distribution_data'] = $this->FormViaFormAggregatorModel->waterPieChart($arg);

            $arg['tag_array'] = ['electricity_renewable','electricity_non_renewable'];
            $arg['labels'] = ['Renewable Electricity','Non - renewable Electricity'];
            $arg['title'] = 'ELECTRICITY BIFURCATION';
            $arg['colors'] = ['#FF78B2','#FF1617'];
            $this->data['recycling_data'] = $this->FormViaFormAggregatorModel->waterPieChart($arg);
        endif;

        if($this->data['section_btn'] == 'ghg'):
            
            $arg['tag_array'] = ['ghg_total_co2','total_production','ghg_co2_intensity'];
            $arg['labels'] = ['Total CO2 (MT)','Production (MT)'];
            $arg['colors'] = ['#545454','#DBB576'];
            $arg['is_intensity'] = 'Intensity (GJ/MT)';
            $arg['title'] = 'CO2 Intensity';
            $arg['intensity_tag'] = 'ghg_co2_intensity';
            $arg['is_multi_yaxis'] = true;
            $arg['graph_type'] = 'line';
            $this->data['intensity_data'] = $this->FormViaFormAggregatorModel->intensityChartData($arg);
            
            $arg['tag_array'] = ['ghg_total_ch4','total_production','ghg_ch4_intensity'];
            $arg['labels'] = ['Total CH4 (MT)','Production (MT)'];
            $arg['colors'] = ['#545454','#DBB576'];
            $arg['is_intensity'] = 'Intensity (GJ/MT)';
            $arg['title'] = 'CH4 Intensity';
            $arg['intensity_tag'] = 'ghg_ch4_intensity';
            $arg['is_multi_yaxis'] = true;
            $arg['graph_type'] = 'line';
            $this->data['split_data'] = $this->FormViaFormAggregatorModel->intensityChartData($arg);
            
            $arg['tag_array'] = ['ghg_total_nox','total_production','ghg_nox_intensity'];
            $arg['labels'] = ['Total NOX (MT)','Production (MT)'];
            $arg['colors'] = ['#545454','#DBB576'];
            $arg['is_intensity'] = 'Intensity (GJ/MT)';
            $arg['title'] = 'NOx Intensity';
            $arg['intensity_tag'] = 'ghg_nox_intensity';
            $arg['is_multi_yaxis'] = true;
            $arg['graph_type'] = 'line';
            $this->data['intensity2_data'] = $this->FormViaFormAggregatorModel->intensityChartData($arg);
        endif;
        
        if($this->data['section_btn'] == 'waste'):
            
            $arg['tag_array'] = ['waste_hazardous','waste_non_hazardous'];
            $arg['labels'] = ['Hazardous (MT)','Non - Hazardous (MT)'];
            $arg['colors'] = ['#858C49','#DBB576'];
            $arg['is_intensity'] = '';
            $arg['title'] = 'Split';
            $arg['is_stacked'] = true;
            $arg['is_multi_yaxis'] = false;
            $arg['graph_type'] = 'bar';
            $this->data['intensity_data'] = $this->FormViaFormAggregatorModel->intensityChartData($arg);

            $arg['tag_array'] = ['waste_recycled','waste_non_recycled'];
            $arg['labels'] = ['Recycled','Non-recycled'];
            $arg['title'] = 'Disposal bifurcation';
            $arg['colors'] = ['#858C49','#DBB576'];
            $this->data['distribution_data'] = $this->FormViaFormAggregatorModel->waterPieChart($arg);
        endif;

        if($this->data['section_btn'] == 'safety'):

            $arg['tag_array'] = ['safety_near_miss'];
            $arg['labels'] = ['Near Miss'];
            $arg['title'] = 'Near Miss';
            if($arg['safety_tag'] == 'safety_first_aid'):
                $arg['tag_array'] = ['safety_first_aid'];
                $arg['labels'] = ['First aid'];
                $arg['title'] = 'First aid';
            endif;
            if($arg['safety_tag'] == 'safety_rwc'):
                $arg['tag_array'] = ['safety_rwc'];
                $arg['labels'] = ['RWC'];
                $arg['title'] = 'RWC';
            endif;
            if($arg['safety_tag'] == 'safety_lta'):
                $arg['tag_array'] = ['safety_lta'];
                $arg['labels'] = ['LTA'];
                $arg['title'] = 'LTA';
            endif;

            $arg['colors'] = ['#008036','#008033'];
            $arg['is_intensity'] = '';
            $arg['is_multi_yaxis'] = false;
            $arg['graph_type'] = 'bar';
            $this->data['intensity_data'] = $this->FormViaFormAggregatorModel->intensityChartData($arg);

            $arg['tag_array'] = ['safety_trfr'];
            $arg['labels'] = ['TRFR'];
            if($arg['safety_tag2'] == 'safety_sr'):
                $arg['tag_array'] = ['safety_sr'];
                $arg['labels'] = ['SR'];
                $arg['title'] = 'SR';
            endif;
            if($arg['safety_tag2'] == 'safety_air'):
                $arg['tag_array'] = ['safety_air'];
                $arg['labels'] = ['AIR'];
                $arg['title'] = 'AIR';
            endif;
            $arg['colors'] = ['#008036'];
            $arg['is_intensity'] = '';
            $arg['is_multi_yaxis'] = false;
            $arg['graph_type'] = 'bar';
            $this->data['split_data'] = $this->FormViaFormAggregatorModel->intensityChartData($arg);
        endif;
        
        if($this->data['section_btn'] == 'training'):
            
            $arg['tag_array'] = ['training_environment_ehs','training_health_safety_ehs'];
            $arg['labels'] = ['Training Environment','Training health & safety'];
            $arg['colors'] = ['#133EB1','#5D17EB'];
            $arg['is_intensity'] = '';
            $arg['title'] = 'Training Environment Health & Safety';
            $arg['is_multi_yaxis'] = false;
            $arg['graph_type'] = 'bar';
            $this->data['intensity_data'] = $this->FormViaFormAggregatorModel->intensityChartData($arg);

            $arg['tag_array'] = ['training_employee_ehs'];
            $arg['labels'] = ['Training employee'];
            $arg['colors'] = ['#133EB1'];
            $arg['is_intensity'] = '';
            $arg['title'] = 'Training employee';
            $arg['is_multi_yaxis'] = false;
            $arg['graph_type'] = 'bar';
            $this->data['split_data'] = $this->FormViaFormAggregatorModel->intensityChartData($arg);
        endif;
    }

    public function aggregateDashboardIntensityFilter()
    {
        $section_btn = $this->input->get("section_btn");
        $year_filter = $this->input->get("year_filter");

        $this->data['section_btn'] = $section_btn;
        $this->data['year_filter'] = $year_filter;
        
        $arg = array("company_id"=>$this->company_id,"section_btn"=>$this->data['section_btn'],"year_filter"=>$year_filter,"user_role"=>$this->user_role,"module_id"=>$this->module_id,"user_id"=>$this->user_id);
        $this->data['areas'] = $this->FormViaFormAggregatorModel->fetchFormAreas($arg);
        $this->getSectionsDataIntensity($arg);

        $data_return = array("area_intensity_data"=>$this->data['area_intensity_data']);

        print_r(json_encode($data_return));
    }

    function getSectionsDataIntensity($arg){
        if($this->data['section_btn'] == 'water'):
            $arg['tag_array'] = ['water_withdrawl','total_production','water_intensity'];
            $arg['labels'] = ['Water Intensity'];
            $arg['colors'] = ['#6BE5E8'];
            $arg['areas'] = $this->data['areas'];
            $arg['intensity_tag'] = ['water_intensity'];
            $arg['is_multi_yaxis'] = false;
            $arg['graph_type'] = 'bar';
            $this->data['area_intensity_data'] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
        endif;
        if($this->data['section_btn'] == 'energy'):
            $arg['tag_array'] = ['electricity_total','total_production','energy_intensity'];
            $arg['labels'] = ['Energy Intensity'];
            $arg['colors'] = ['#FC681E'];
            $arg['intensity_tag'] = ['energy_intensity'];
            $arg['areas'] = $this->data['areas'];
            $arg['is_multi_yaxis'] = false;
            $arg['graph_type'] = 'bar';
            $this->data['area_intensity_data'] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
        endif;
        if($this->data['section_btn'] == 'ghg'):
            //GHG intensity gragh
            $ghg_intensity = array();
            $arg['tag_array'] = ['ghg_total_co2','total_production','ghg_co2_intensity'];
            $arg['labels'] = ['Intensity CO2'];
            $arg['colors'] = ['#FC681E'];
            $arg['areas'] = $this->data['areas'];
            $arg['intensity_tag'] = ['ghg_co2_intensity'];
            $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
            $arg['tag_array'] = ['ghg_total_ch4','total_production','ghg_ch4_intensity'];
            $arg['labels'] = ['Intensity CH4'];
            $arg['colors'] = ['#FC6866'];
            $arg['intensity_tag'] = ['ghg_ch4_intensity'];
            $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
            $arg['tag_array'] = ['ghg_total_nox','total_production','ghg_nox_intensity'];
            $arg['labels'] = ['Intensity NOX'];
            $arg['colors'] = ['#FC6899'];
            $arg['intensity_tag'] = ['ghg_nox_intensity'];
            $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
            $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"GHG Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
        endif;
    }
}

?>