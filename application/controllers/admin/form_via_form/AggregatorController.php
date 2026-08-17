<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

//ini_set('display_errors',1);

class AggregatorController extends CI_Controller {

    public function __construct(){

        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');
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
        if(!$this->module_id){
            redirect('admin/dashboard','refresh');
        }
        $this->load->model('FormViaFormAggregatorModel');
        $this->load->model('FormViaFormEsgMonitoringReportModel');
    }

    public function aggregateDashboard(){

        $section_btn = $this->input->get('section_btn');
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $this->data['section_btn'] = $section_btn ?? 'water';
        $this->data['filter_btn'] = 'yearly';
        $this->data['ghg_tag'] =  'ghg_total_co2';
        $this->data['main_form_list'] = $this->FormViaFormAggregatorModel->agg_form_list($this->company_id);
        $module_id = $this->module_id;
        if(empty($fvf_main_form_id)){
            foreach ($this->data['main_form_list'] as $key => $value) {
                if($this->module_id == $value->module_id){
                    $fvf_main_form_id = $value->fvf_main_form_id ?? 0;
                    $module_id = $value->module_id ?? $this->module_id;
                    // echo "<pre>";print_r($value);exit();
                    break;
                }
            }
            $fvf_main_form_id = $this->data['main_form_list'][0]->fvf_main_form_id ?? 0;
            $module_id = $this->data['main_form_list'][0]->module_id ?? $this->module_id;
        }else{
            $module_id = $this->SitefunctionIot->get_data_by_id("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,"module_id",array(),"","","","row")->module_id ?? $this->module_id;
        }
        // echo $module_id;exit();
        // echo "<pre>";print_r($this->data['main_form_list']);exit();
        $this->data['fvf_main_form_id'] = $fvf_main_form_id;
        $arg_area = array("user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_id"=>$module_id,"company_id"=>$this->company_id);
        $this->data['areas'] = $this->FormViaFormAggregatorModel->fetchFormAreas($arg_area);
        $this->data['section_btns'] = $this->FormViaFormAggregatorModel->esgSectionBtns();

        $arg = array("company_id"=>$this->company_id,"filter_btn"=>$this->data['filter_btn'],"section_btn"=>$this->data['section_btn'],"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_id"=>$module_id,"fvf_main_form_id"=>$fvf_main_form_id,"form_areas"=>$this->data['areas'],'ghg_tag'=>'ghg_total_co2');
        $this->data['years'] = $this->FormViaFormAggregatorModel->yearAry();
        $this->data['monthlist'] = ['Apr','May','Jun','Jul', 'Aug','Sep','Oct','Nov','Dec','Jan','Feb','Mar'];
        $this->data['years_list'] = $this->FormViaFormAggregatorModel->yearAryNew();
        // echo "<pre>";print_r($this->data['years_list']);exit();
        end($this->data['years']);
        $arg['year_filter'] = $this->data['years'][key($this->data['years'])];
        $this->getSectionsData($arg);
        
        $this->getSectionsDataIntensity($arg);
        $this->data['year_filter'] = $arg['year_filter'];

        $intensity_data_ex = json_decode($this->data['intensity_data']);
        $this->data['fvf_section_id'] = $intensity_data_ex->fvf_section_id ?? 0;
        if($section_btn && $section_btn == 'waste'){
            $sectionids = array(8135,8136,8137);
            // $this->data['parameters'] = $this->FormViaFormAggregatorModel->staticSectionParameters($sectionids);
            $this->data['parameters'] = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_form_id"=>$fvf_main_form_id,"deleted_at"=>"0000:00:00 00:00:00"),"fvf_main_field_id,fvf_main_field_name");
            // echo $this->db->last_query();
        // echo "<pre>";print_r($this->data['parameters']);exit();
        }else{
            $this->data['parameters'] = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_section_id"=>$this->data['fvf_section_id'],"fvf_main_form_id"=>$fvf_main_form_id,"deleted_at"=>"0000:00:00 00:00:00"),"fvf_main_field_id,fvf_main_field_name");
        }
        $this->data['parameter_tags'] = $this->FormViaFormAggregatorModel->getParametersNew($this->data['fvf_section_id']);
        
        if(is_array($this->data['parameters'])){
            $parameter_ids = array_unique(array_map(function($elem){
                return $elem->fvf_main_field_id;}, $this->data['parameters'])
            );
        }

        $this->data['parameter_ids'] = [$parameter_ids[0]] ?? [];
        // $arg['area_id'] = $this->data['areas'][0]->area_id ?? "";
        $arg['parameter_ids'] = $this->data['parameter_ids'];
        $arg['year'] = $this->data['year_filter'];
        $this->data['parameter_graph_data'] = $this->FormViaFormAggregatorModel->parameterChartData($arg);
        // echo "<pre>";print_r($this->data);exit();
        $this->load->view('form_via_form/aggregator/dashboard',$this->data);
    }

    public function aggregateDashboardFilter()
    {
        $area_id = $this->input->get("area_id");
        $section_btn = $this->input->get("section_btn");
        $filter_btn = $this->input->get("filter_btn");
        $safety_tag = $this->input->get("safety_tag");
        $safety_tag2 = $this->input->get("safety_tag2");
        $year_filter = $this->input->get("year_filter");
        $quaterly_filter = $this->input->get("quaterly_filter");
        $monthly_filter = $this->input->get("monthly_filter");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $ghg_tag = $this->input->get("ghg_tag");

        $this->data['filter-year'] = $year_filter;
        $this->data['section_btn'] = $section_btn;
        $this->data['filter_btn'] = $filter_btn;
        $this->data['quaterly_filter'] = $quaterly_filter;
        $this->data['monthly_filter'] = $monthly_filter;

        $module_id = $this->SitefunctionIot->get_data_by_id("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,"module_id",array(),"","","","row")->module_id ?? $this->module_id;

        $arg_area = array("user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_id"=>$module_id,"company_id"=>$this->company_id);
        $this->data['areas'] = $this->FormViaFormAggregatorModel->fetchFormAreas($arg_area);
        
        $arg = array("company_id"=>$this->company_id,"filter_btn"=>$this->data['filter_btn'],"filter_year"=>$year_filter,"section_btn"=>$this->data['section_btn'],"area_id"=>$area_id,'safety_tag'=>$safety_tag,"safety_tag2"=>$safety_tag2,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_id"=>$module_id,"fvf_main_form_id"=>$fvf_main_form_id,"form_areas"=>$this->data['areas'],"quaterly_filter"=>$quaterly_filter,"monthly_filter"=>$monthly_filter,"ghg_tag"=>$ghg_tag);
        $this->getSectionsData($arg);

        // echo '<pre>';print_r($this->data['intensity_data']);

        $data_return = array(
            "intensity_data"=>$this->data['intensity_data'],
            "split_data"=>$this->data['split_data'],
            "distribution_data"=>$this->data['distribution_data'],
            "recycling_data"=>$this->data['recycling_data'],
            "intensity2_data"=>$this->data['intensity2_data'],
            "intensity_data_new"=>$this->data['intensity_data_new'],
            "energy_totalpie_data"=>$this->data['energy_totalpie_data'],
            "ghg_intensity_co2"=>$this->data['ghg_intensity_co2'],
            "ghg_intensity_ch4"=>$this->data['ghg_intensity_ch4'],
            "ghg_intensity_nox"=>$this->data['ghg_intensity_nox'],
        );
        
        print_r(json_encode($data_return));
    }
    public function ghg_filter()
    {
        $area_id = $this->input->get("area_id");
        $section_btn = $this->input->get("section_btn");
        $filter_btn = $this->input->get("filter_btn");
        $year_filter = $this->input->get("year_filter");
        $quaterly_filter = $this->input->get("quaterly_filter");
        $monthly_filter = $this->input->get("monthly_filter");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $ghg_tag = $this->input->get("ghg_tag");
        $this->data['filter-year'] = $year_filter;
        $this->data['section_btn'] = $section_btn;
        $this->data['filter_btn'] = $filter_btn;
        $this->data['quaterly_filter'] = $quaterly_filter;
        $this->data['monthly_filter'] = $monthly_filter;

        $module_id = $this->SitefunctionIot->get_data_by_id("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,"module_id",array(),"","","","row")->module_id ?? $this->module_id;

        $arg_area = array("user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_id"=>$module_id,"company_id"=>$this->company_id);
        $this->data['areas'] = $this->FormViaFormAggregatorModel->fetchFormAreas($arg_area);
        
        $arg = array("company_id"=>$this->company_id,"filter_btn"=>$this->data['filter_btn'],"filter_year"=>$year_filter,"section_btn"=>$this->data['section_btn'],"area_id"=>$area_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_id"=>$module_id,"fvf_main_form_id"=>$fvf_main_form_id,"form_areas"=>$this->data['areas'],"quaterly_filter"=>$quaterly_filter,"monthly_filter"=>$monthly_filter,"ghg_tag"=>$ghg_tag);
        $this->getSectionsData($arg);

        // echo '<pre>';print_r($this->data['intensity_data']);

        $data_return = array(
            "ghg_intensity_co2"=>$this->data['ghg_intensity_co2'],
        );
        print_r(json_encode($data_return));
    }
    

    public function parameterChartFilter(){

        $parameter_ids = $this->input->get("parameter_ids");
        $area_id = $this->input->get("area_id");
        $year_filter = $this->input->get("year_filter");
        
        $arg['area_id'] = $area_id;
        $arg['year'] = $year_filter;
        $arg['parameter_ids'] = $parameter_ids;
        $this->data['parameter_graph_data'] = $this->FormViaFormAggregatorModel->parameterChartData($arg);
        $data_return = array("parameter_graph_data"=>$this->data['parameter_graph_data']);
        print_r(json_encode($data_return));
        
    }
    public function ghg_chart_data($arg){
        $arg['tag_array'] = ['fuel_total','total_electricity'];
        $arg['labels'] = ['Total Energy Fuel','Total Energy Electrcity'];
        if($arg['ghg_tag'] == 'ghg_total_ch4'){
            array_push($arg['tag_array'],'ghg_total_ch4');
            array_push($arg['labels'],'Total CH4 (MT)');
        }else if($arg['ghg_tag'] == 'ghg_total_nox'){
            array_push($arg['tag_array'],'ghg_total_nox');
            array_push($arg['labels'],'Total NOX (MT)');
        }else{
            array_push($arg['tag_array'],'ghg_total_co2');
            array_push($arg['labels'],'Total CO2 (MT)');
        }
        $arg['colors'] = ['#545454','#DBB576','#CC9999'];
        $arg['title'] = 'Energy to GHG';
        $arg['is_intensity'] = null;
        $arg['is_multi_yaxis'] = true;
        $arg['graph_type'] = 'combined_bar';
        $arg['temp'] = 'datatemp';
        $this->data['ghg_intensity_co2'] = $this->FormViaFormAggregatorModel->intensityChartData($arg);
    }

    function getSectionsData($arg)
    {
        // $arg['filter_btn'] =  $this->data['filter_btn'];
        // $arg['filter_year'] =  $this->data['filter-year'];
        if($this->data['section_btn'] == 'water'):

            $arg['tag_array'] = ['water_withdrawl','total_production'];
            $arg['labels'] = ['Water (KL)','Production (MT)'];
            $arg['colors'] = ['#6BE5E8','#DBB576'];
            $arg['is_intensity'] = 'Intensity (KL/MT)';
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
            $arg['temp'] = 'temp';
            $this->data['split_data'] = $this->FormViaFormAggregatorModel->intensityChartData($arg);

            $arg['tag_array'] = ['water_facility','water_production','water_utility'];
            $arg['labels'] = ['Facility','Production','Utility'];
            $arg['title'] = 'WATER DISTRIBUTION';
            $arg['colors'] = ['#2C8BB9','#30356D','#2E5F99'];
            $this->data['distribution_data'] = $this->FormViaFormAggregatorModel->waterPieChart($arg);
            // print_r($this->data['distribution_data']);exit();

            $arg['tag_array'] = ['water_recycled','water_withdrawl'];
            $arg['labels'] = ['Re-Cycled','Non-ReCycled'];
            $arg['title'] = 'RECYCLING STATUS';
            $arg['colors'] = ['#2C8BB9','#30356D','#2E5F99'];
            $this->data['recycling_data'] = $this->FormViaFormAggregatorModel->waterPieChart($arg);
        endif;

        if($this->data['section_btn'] == 'energy'):
            
            $arg['tag_array'] = ['electricity_total','total_production'];
            $arg['labels'] = ['Energy (GJ)','Production (MT)'];
            $arg['colors'] = ['#FC681E','#DBB576'];
            $arg['is_intensity'] = 'Intensity (GJ/MT)';
            $arg['title'] = 'INTENSITY';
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

            //$arg['tag_array'] = ['electricity_renewable','electricity_non_renewable'];
            $arg['tag_array'] = ['renewable_elec_per','non_renewable_elec_per'];
            $arg['labels'] = ['Renewable Electricity','Non - renewable Electricity'];
            $arg['title'] = 'ELECTRICITY BIFURCATION';
            $arg['colors'] = ['#FF78B2','#FF1617'];
            $this->data['recycling_data'] = $this->FormViaFormAggregatorModel->waterPieChart($arg);
   
            $arg['tag_array'] = ['electricity_renewable','electricity_non_renewable'];
            // $arg['labels'] = ['Renewable Electricity','Non - renewable Electricity'];
            $arg['labels'] = ['Renewable Energy','Non-Renewable Energy'];
            $arg['title'] = 'Total Energy (Fuel+Electricity)';
            $arg['colors'] = ['#51B152','#ED3833'];
            $this->data['energy_totalpie_data'] = $this->FormViaFormAggregatorModel->waterPieChart($arg);
            
        endif;
        
        if($this->data['section_btn'] == 'ghg'):
            
            $arg['tag_array'] = ['ghg_total_co2','total_production'];
            $arg['labels'] = ['Total CO2 (MT)','Production (MT)'];
            $arg['colors'] = ['#545454','#DBB576'];
            $arg['title'] = 'CO2 Intensity';
            $arg['is_intensity'] = 'Intensity (GJ/MT)';
            $arg['is_multi_yaxis'] = true;
            $arg['graph_type'] = 'line';
            $this->data['intensity_data'] = $this->FormViaFormAggregatorModel->intensityChartData($arg);
            
            $arg['tag_array'] = ['ghg_total_ch4','total_production'];
            $arg['labels'] = ['Total CH4 (MT)','Production (MT)'];
            $arg['colors'] = ['#545454','#DBB576'];
            $arg['is_intensity'] = 'Intensity (GJ/MT)';
            $arg['title'] = 'CH4 Intensity';
            $arg['is_multi_yaxis'] = true;
            $arg['graph_type'] = 'line';
            $this->data['split_data'] = $this->FormViaFormAggregatorModel->intensityChartData($arg);
            
            $arg['tag_array'] = ['ghg_total_nox','total_production'];
            $arg['labels'] = ['Total NOX (MT)','Production (MT)'];
            $arg['colors'] = ['#545454','#DBB576'];
            $arg['is_intensity'] = 'Intensity (GJ/MT)';
            $arg['title'] = 'NOx Intensity';
            $arg['is_multi_yaxis'] = true;
            $arg['graph_type'] = 'line';
            $this->data['intensity2_data'] = $this->FormViaFormAggregatorModel->intensityChartData($arg);

            $arg['tag_array'] = ['fuel_total','total_electricity','ghg_total_co2'];
            $arg['labels'] = ['Total Energy Fuel','Total Energy Electrcity','Total CO2 (MT)'];
            $arg['colors'] = ['#666699','#9966ff','#cc33ff'];
            $arg['title'] = 'Energy to GHG';
            $arg['is_intensity'] = null;
            $arg['is_multi_yaxis'] = true;
            $arg['graph_type'] = 'combined_bar';
            $arg['temp'] = 'datatemp';
            $this->data['ghg_intensity_co2'] = $this->FormViaFormAggregatorModel->intensityChartData($arg);

            $arg['tag_array'] = ['fuel_total','total_electricity','ghg_total_ch4'];
            $arg['labels'] = ['Total Energy Fuel','Total Energy Electrcity','Total CH4 (MT)'];
            $arg['colors'] = ['#999966','#333300','#003300'];
            $arg['title'] = 'Energy to GHG';
            $arg['is_intensity'] = null;
            $arg['is_multi_yaxis'] = true;
            $arg['graph_type'] = 'combined_bar';
            $arg['temp'] = 'datatemp';
            $this->data['ghg_intensity_ch4'] = $this->FormViaFormAggregatorModel->intensityChartData($arg);

            $arg['tag_array'] = ['fuel_total','total_electricity','ghg_total_nox'];
            $arg['labels'] = ['Total Energy Fuel','Total Energy Electrcity','Total NOX (MT)'];
            $arg['colors'] = ['#800000','#993300','#996600'];
            $arg['title'] = 'Energy to GHG';
            $arg['is_intensity'] = null;
            $arg['is_multi_yaxis'] = true;
            $arg['graph_type'] = 'combined_bar';
            $arg['temp'] = 'datatemp';
            $this->data['ghg_intensity_nox'] = $this->FormViaFormAggregatorModel->intensityChartData($arg);
        endif;
        
        if($this->data['section_btn'] == 'waste'):
            
            $arg['tag_array'] = ['waste_hazardous','waste_non_hazardous'];
            $arg['labels'] = ['Hazardous (MT)','Non - Hazardous (MT)'];
            $arg['colors'] = ['#858C49','#DBB576'];
            $arg['is_intensity'] = '';
            $arg['title'] = 'Split';
            $arg['is_stacked'] = false;
            $arg['is_multi_yaxis'] = false;
            $arg['graph_type'] = 'bar';
            $this->data['intensity_data'] = $this->FormViaFormAggregatorModel->intensityChartData($arg);

            $arg['tag_array'] = ['waste_recycled','waste_non_recycled'];
            $arg['labels'] = ['Recycled','Non-recycled'];
            $arg['title'] = 'Disposal bifurcation';
            $arg['colors'] = ['#858C49','#DBB576'];
            $this->data['distribution_data'] = $this->FormViaFormAggregatorModel->waterPieChart($arg);

            $arg['tag_array'] = ['total_waste','total_production'];
            $arg['labels'] = ['Total Waste','Total Production'];
            $arg['colors'] = ['#6BE5E8','#DBB576'];
            $arg['is_intensity'] = 'Intensity';
            $arg['title'] = 'INTENSITY';
            $arg['is_multi_yaxis'] = true;
            $arg['is_stacked'] = false;
            $this->data['intensity_data_new'] = $this->FormViaFormAggregatorModel->intensityChartData($arg);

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
            $arg['title'] = 'TRFR';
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
        $parameterids = $this->input->get("parameterids");
        $area_ids = $this->input->get("area_ids");

        $filter_type = $this->input->get("filter_type");
        $quater_val = $this->input->get("quater_v");
        $month_val = $this->input->get("month_v");

        $this->data['section_btn'] = $section_btn;
        $this->data['year_filter'] = $year_filter;
        $this->data['parameterids'] = $parameterids;
        
        $arg = array("company_id"=>$this->company_id,"section_btn"=>$this->data['section_btn'],"year_filter"=>$year_filter,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_id"=>$this->module_id,'parameterids'=>$parameterids,"filter_type"=>$filter_type,"quater_val"=>$quater_val,"month_val"=>$month_val);
        if(!empty($area_ids[0]) && count($area_ids) > 0){
            $this->data['areas'] = $this->FormViaFormAggregatorModel->get_area_list($area_ids);
        }else{
            $this->data['areas'] = $this->FormViaFormAggregatorModel->fetchFormAreas($arg);
        }
        // print_r($this->data['areas']);exit();
        $this->getSectionsDataIntensityFilter($arg);

        $data_return = array("area_intensity_data"=>$this->data['area_intensity_data']);

        print_r(json_encode($data_return));
    }
    public function AggregateDashboardWaterFilter(){
        $section_btn = $this->input->get("section_btn");
        $year_filter = $this->input->get("year_filter");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");

        $this->data['section_btn'] = $section_btn;
        $this->data['year_filter'] = $year_filter;

        $module_id = $this->SitefunctionIot->get_data_by_id("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,"module_id",array(),"","","","row")->module_id ?? $this->module_id;

        $arg_area = array("user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_id"=>$module_id,"company_id"=>$this->company_id);
        $this->data['areas'] = $this->FormViaFormAggregatorModel->fetchFormAreas($arg_area);
        $this->data['section_btns'] = $this->FormViaFormAggregatorModel->esgSectionBtns();

        $arg = array("company_id"=>$this->company_id,"filter_btn"=>$this->data['filter_btn'],"section_btn"=>$this->data['section_btn'],"year_filter"=>$year_filter,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_id"=>$module_id,"fvf_main_form_id"=>$fvf_main_form_id,"form_areas"=>$this->data['areas']);
        $this->getSectionsData($arg);

        $data_return = array("distribution_data"=>$this->data['distribution_data']);

        print_r(json_encode($data_return));
    }
    public function AggregateRecyclingFilter(){
        $section_btn = $this->input->get("section_btn");
        $year_filter = $this->input->get("year_filter");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");

        $this->data['section_btn'] = $section_btn;
        $this->data['year_filter'] = $year_filter;

        $module_id = $this->SitefunctionIot->get_data_by_id("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,"module_id",array(),"","","","row")->module_id ?? $this->module_id;

        $arg_area = array("user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_id"=>$module_id,"company_id"=>$this->company_id);
        $this->data['areas'] = $this->FormViaFormAggregatorModel->fetchFormAreas($arg_area);
        $this->data['section_btns'] = $this->FormViaFormAggregatorModel->esgSectionBtns();

        $arg = array("company_id"=>$this->company_id,"filter_btn"=>$this->data['filter_btn'],"section_btn"=>$this->data['section_btn'],"year_filter"=>$year_filter,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_id"=>$module_id,"fvf_main_form_id"=>$fvf_main_form_id,"form_areas"=>$this->data['areas']);
        $this->getSectionsData($arg);

        $data_return = array("recycling_data"=>$this->data['recycling_data']);

        print_r(json_encode($data_return));
    }
    public function AggregateEnergyTotalPieChart(){
        $section_btn = $this->input->get("section_btn");
        $year_filter = $this->input->get("year_filter");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");

        $this->data['section_btn'] = $section_btn;
        $this->data['year_filter'] = $year_filter;

        $module_id = $this->SitefunctionIot->get_data_by_id("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,"module_id",array(),"","","","row")->module_id ?? $this->module_id;

        $arg_area = array("user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_id"=>$module_id,"company_id"=>$this->company_id);
        $this->data['areas'] = $this->FormViaFormAggregatorModel->fetchFormAreas($arg_area);
        $this->data['section_btns'] = $this->FormViaFormAggregatorModel->esgSectionBtns();

        $arg = array("company_id"=>$this->company_id,"filter_btn"=>$this->data['filter_btn'],"section_btn"=>$this->data['section_btn'],"year_filter"=>$year_filter,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_id"=>$module_id,"fvf_main_form_id"=>$fvf_main_form_id,"form_areas"=>$this->data['areas']);
        $this->getSectionsData($arg);

        $data_return = array("energy_totalpie_data"=>$this->data['energy_totalpie_data']);

        print_r(json_encode($data_return));
    }
    function getSectionsDataIntensity($arg){
        $background_colors = array('#FC681E', '#444444', '#FC6899', '#6BE5E8', '#FF3838');
        $arg['areas'] = $this->data['areas'];
        $ghg_intensity = array();
        if($this->data['section_btn'] == 'water'):
            if(!empty($this->data['parameterids'])){
                foreach ($this->data['parameterids'] as $key => $row) {
                    $arg['labels'] = array();
                    $arg['type'] = false;
                    $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                    array_push($arg['labels'],$paradata->fvf_main_field_name ?? '');
                    $arg['tag_array'] = [$row];
                    $arg['colors'] = [$background_colors[array_rand($background_colors)]];
                    $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                }
                $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"Water Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
            }
            else{
                $arg['tag_array'] = ['water_withdrawl','total_production'];
                $arg['labels'] = ['Water Intensity'];
                $arg['colors'] = ['#6BE5E8'];
                $arg['type'] = true;
                $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"Water Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
            }
        endif;
        if($this->data['section_btn'] == 'energy'):
            if(!empty($this->data['parameterids'])){
                foreach ($this->data['parameterids'] as $key => $row) {
                    $arg['labels'] = array();
                    $arg['type'] = false;
                    $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                    array_push($arg['labels'],$paradata->fvf_main_field_name ?? '');
                    $arg['tag_array'] = [$row];
                    $arg['colors'] = [$background_colors[array_rand($background_colors)]];
                    $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                }
                $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"Energy Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
            }else{
                $arg['type'] = true;
                $arg['tag_array'] = ['electricity_total','total_production'];
                $arg['labels'] = ['Energy Intensity'];
                $arg['colors'] = ['#FC681E'];
                // $arg['is_multi_yaxis'] = false;
                // $arg['graph_type'] = 'bar';
                $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"Energy Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
                // $this->data['parameter_selected'] = ['electricity_total'];
            }
            $arg['tag_array'] = ['electricity_total','total_production'];
            // $arg['labels'] = ['Energy Intensity'];
            // $arg['colors'] = ['#FC681E'];
            // $arg['areas'] = $this->data['areas'];
            // $arg['is_multi_yaxis'] = false;
            // $arg['graph_type'] = 'bar';
            // $this->data['parameter_selected'] = ['electricity_total'];
            // $this->data['area_intensity_data'] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
        endif;
        if($this->data['section_btn'] == 'ghg'):
            //GHG intensity gragh
            if(!empty($this->data['parameterids'])){
                foreach ($this->data['parameterids'] as $key => $row) {
                    $arg['labels'] = array();
                    $arg['type'] = false;
                    $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                    array_push($arg['labels'],$paradata->fvf_main_field_name ?? '');
                    $arg['tag_array'] = [$row];
                    // total_production
                    $arg['colors'] = [$background_colors[array_rand($background_colors)]];
                    $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                }
                $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"GHG Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
            }else{
                $arg['type'] = true;
                $arg['tag_array'] = ['ghg_total_co2','total_production'];
                $arg['labels'] = ['Intensity CO2'];
                $arg['colors'] = ['#FC681E'];
                // $arg['areas'] = $this->data['areas'];
                $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                $arg['tag_array'] = ['ghg_total_ch4','total_production'];
                $arg['labels'] = ['Intensity CH4'];
                $arg['colors'] = ['#444444'];
                $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                $arg['tag_array'] = ['ghg_total_nox','total_production'];
                $arg['labels'] = ['Intensity NOX'];
                $arg['colors'] = ['#FC6899'];
                $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                // $this->data['parameter_selected'] = ['ghg_total_co2','ghg_total_ch4','ghg_total_nox'];
                $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"GHG Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
            }
            // $ghg_intensity = array();
            
        endif;
        if($this->data['section_btn'] == 'waste'):
            if(!empty($this->data['parameterids'])){
                foreach ($this->data['parameterids'] as $key => $row) {
                    $arg['labels'] = array();
                    $arg['type'] = false;
                    $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                    array_push($arg['labels'],$paradata->fvf_main_field_name ?? '');
                    $arg['tag_array'] = [$row];
                    $arg['colors'] = [$background_colors[array_rand($background_colors)]];
                    $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                }
                $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"Energy Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
            }else{
                $arg['type'] = true;
                $arg['tag_array'] = ['total_waste','total_production'];
                $arg['labels'] = ['Water Intensity'];
                $arg['colors'] = ['#FC681E'];
                $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"Energy Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
            }
            $arg['tag_array'] = ['electricity_total','total_production'];
        endif;
    }
    function getSectionsDataIntensityFilter($arg){
        $background_colors = array('#336699', '#00cc66', '#003300', '#666633', '#663300','#cc3300','#990000','#990033', '#993366', '#993399', '#9900ff', '#666699','#000066','#0099ff','#99ffcc', '#ffcc66', '#00ffcc', '#ff66ff', '#ffff66','#ff6600');
        $arg['areas'] = $this->data['areas'];
        $ghg_intensity = array();
        $graph_title = "";
        $quater_arr = !empty($arg['quater_val']) ? $arg['quater_val'] : array(); 
        if(!empty($quater_arr) && $arg['filter_type'] == 'quaterly'){
            $ccount = 0;
            foreach ($quater_arr as $key => $qval) {
                $arg['quater_val'] = $qval;
                if($this->data['section_btn'] == 'water'):
                    $graph_title = "Water Intensity";
                    if(!empty($this->data['parameterids'])){
                        foreach ($this->data['parameterids'] as $key => $row) {
                            $arg['labels'] = array();
                            $arg['type'] = false;
                            $arg['is_multi_yaxis'] = true;
                            $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                            array_push($arg['labels'],$paradata->fvf_main_field_name.' - '.$qval);
                            $arg['tag_array'] = [$row];
                            $arg['colors'] = [$background_colors[$ccount]];
                            $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                            if($ccount < 7){
                                $ccount++;
                            }else{
                                $ccount = 1;
                            }
                        }
                    }
                    else{
                        $arg['tag_array'] = ['water_withdrawl','total_production'];
                        $arg['labels'] = array();
                        array_push($arg['labels'],'Water Intensity - '.$qval);
                        // $arg['labels'] = ['Water Intensity'];
                        $arg['colors'] = [$background_colors[$ccount]];
                        $ccount++;
                        $arg['type'] = true;
                        $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                    }
                endif;
                if($this->data['section_btn'] == 'energy'):
                    $graph_title = "Energy Intensity";
                    if(!empty($this->data['parameterids'])){
                        foreach ($this->data['parameterids'] as $key => $row) {
                            $arg['labels'] = array();
                            $arg['type'] = false;
                            $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                            array_push($arg['labels'],$paradata->fvf_main_field_name.' - '.$qval);
                            $arg['tag_array'] = [$row];
                            $arg['colors'] = [$background_colors[$ccount]];
                            $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                            if($ccount < 7){
                                $ccount++;
                            }else{
                                $ccount = 1;
                            }
                        }
                    }else{
                        $arg['type'] = true;
                        $arg['tag_array'] = ['electricity_total','total_production'];
                        $arg['labels'] = array();
                        array_push($arg['labels'],'Energy Intensity - '.$qval);
                        $arg['colors'] = [$background_colors[$ccount]];
                        $ccount++;
                        $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                    }
                    $arg['tag_array'] = ['electricity_total','total_production'];
                endif;
                if($this->data['section_btn'] == 'ghg'):
                    //GHG intensity gragh
                    $graph_title = "Energy Intensity";
                    if(!empty($this->data['parameterids'])){
                        foreach ($this->data['parameterids'] as $key => $row) {
                            $arg['labels'] = array();
                            $arg['type'] = false;
                            $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                            array_push($arg['labels'],$paradata->fvf_main_field_name.' - '.$qval);
                            $arg['tag_array'] = [$row];
                            // total_production
                            $arg['colors'] = [$background_colors[$ccount]];
                            $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                            if($ccount < 7){
                                $ccount++;
                            }else{
                                $ccount = 1;
                            }
                        }
                    }else{
                        $arg['type'] = true;
                        $arg['tag_array'] = ['ghg_total_co2','total_production'];
                        $arg['labels'] = ['Intensity CO2 - '.$qval];
                        $arg['colors'] = [$background_colors[$ccount]];
                        $ccount++;
                        $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                        $arg['tag_array'] = ['ghg_total_ch4','total_production'];
                        $arg['labels'] = ['Intensity CH4 - '.$qval];
                        $arg['colors'] = [$background_colors[$ccount]];
                        $ccount++;
                        $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                        $arg['tag_array'] = ['ghg_total_nox','total_production'];
                        $arg['labels'] = ['Intensity NOX - '.$qval];
                        $arg['colors'] = [$background_colors[$ccount]];
                        $ccount++;
                        $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                    }
                endif;
                if($this->data['section_btn'] == 'waste'):
                    $graph_title = "Energy Intensity";
                    if(!empty($this->data['parameterids'])){
                        foreach ($this->data['parameterids'] as $key => $row) {
                            $arg['labels'] = array();
                            $arg['type'] = false;
                            $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                            array_push($arg['labels'],$paradata->fvf_main_field_name.' - '.$qval);
                            $arg['tag_array'] = [$row];
                            $arg['colors'] = [$background_colors[$ccount]];
                            $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                            if($ccount < 7){
                                $ccount++;
                            }else{
                                $ccount = 1;
                            }
                        }
                    }else{
                        $arg['type'] = true;
                        $arg['tag_array'] = ['total_waste','total_production'];
                        $arg['labels'] = ['Water Intensity - '.$qval];
                        $arg['colors'] = [$background_colors[$ccount]];
                        $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                        $ccount++;
                    }
                    $arg['tag_array'] = ['electricity_total','total_production'];
                endif;
            }
            $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>$graph_title,"is_multi_yaxis"=>false,"graph_type"=>"bar"));
        }else{
            if($this->data['section_btn'] == 'water'):
                if(!empty($this->data['parameterids'])){
                    foreach ($this->data['parameterids'] as $key => $row) {
                        $arg['labels'] = array();
                        $arg['type'] = false;
                        $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                        array_push($arg['labels'],$paradata->fvf_main_field_name ?? '');
                        $arg['tag_array'] = [$row];
                        $arg['colors'] = [$background_colors[array_rand($background_colors)]];
                        $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                    }
                    $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"Water Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
                }
                else{
                    $arg['tag_array'] = ['water_withdrawl','total_production'];
                    $arg['labels'] = ['Water Intensity'];
                    $arg['colors'] = ['#6BE5E8'];
                    $arg['type'] = true;
                    $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                    $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"Water Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
                }
            endif;
            if($this->data['section_btn'] == 'energy'):
                if(!empty($this->data['parameterids'])){
                    foreach ($this->data['parameterids'] as $key => $row) {
                        $arg['labels'] = array();
                        $arg['type'] = false;
                        $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                        array_push($arg['labels'],$paradata->fvf_main_field_name ?? '');
                        $arg['tag_array'] = [$row];
                        $arg['colors'] = [$background_colors[array_rand($background_colors)]];
                        $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                    }
                    $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"Energy Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
                }else{
                    $arg['type'] = true;
                    $arg['tag_array'] = ['electricity_total','total_production'];
                    $arg['labels'] = ['Energy Intensity'];
                    $arg['colors'] = ['#FC681E'];
                    $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                    $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"Energy Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
                }
                $arg['tag_array'] = ['electricity_total','total_production'];
            endif;
            if($this->data['section_btn'] == 'ghg'):
                //GHG intensity gragh
                if(!empty($this->data['parameterids'])){
                    foreach ($this->data['parameterids'] as $key => $row) {
                        $arg['labels'] = array();
                        $arg['type'] = false;
                        $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                        array_push($arg['labels'],$paradata->fvf_main_field_name ?? '');
                        $arg['tag_array'] = [$row];
                        // total_production
                        $arg['colors'] = [$background_colors[array_rand($background_colors)]];
                        $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                    }
                    $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"GHG Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
                }else{
                    $arg['type'] = true;
                    $arg['tag_array'] = ['ghg_total_co2','total_production'];
                    $arg['labels'] = ['Intensity CO2'];
                    $arg['colors'] = ['#FC681E'];
                    // $arg['areas'] = $this->data['areas'];
                    $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                    $arg['tag_array'] = ['ghg_total_ch4','total_production'];
                    $arg['labels'] = ['Intensity CH4'];
                    $arg['colors'] = ['#444444'];
                    $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                    $arg['tag_array'] = ['ghg_total_nox','total_production'];
                    $arg['labels'] = ['Intensity NOX'];
                    $arg['colors'] = ['#FC6899'];
                    $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                    // $this->data['parameter_selected'] = ['ghg_total_co2','ghg_total_ch4','ghg_total_nox'];
                    $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"GHG Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
                }
                // $ghg_intensity = array();
                
            endif;
            if($this->data['section_btn'] == 'waste'):
                if(!empty($this->data['parameterids'])){
                    foreach ($this->data['parameterids'] as $key => $row) {
                        $arg['labels'] = array();
                        $arg['type'] = false;
                        $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                        array_push($arg['labels'],$paradata->fvf_main_field_name ?? '');
                        $arg['tag_array'] = [$row];
                        $arg['colors'] = [$background_colors[array_rand($background_colors)]];
                        $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                    }
                    $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"Energy Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
                }else{
                    $arg['type'] = true;
                    $arg['tag_array'] = ['total_waste','total_production'];
                    $arg['labels'] = ['Water Intensity'];
                    $arg['colors'] = ['#FC681E'];
                    $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                    $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"Energy Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
                }
                $arg['tag_array'] = ['electricity_total','total_production'];
            endif;
        }
    }

    public function aggregateDashboardIntensityFilterNew()
    {
        $section_btn = $this->input->get("section_btn");
        $year_filter = $this->input->get("year_filter");
        $parameterids = $this->input->get("parameterids");
        $area_ids = $this->input->get("area_ids");

        $filter_type = $this->input->get("filter_type");
        $quater_val = $this->input->get("quater_v");
        $month_val = $this->input->get("month_v");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");

        $this->data['section_btn'] = $section_btn;
        $this->data['year_filter'] = $year_filter;
        $this->data['parameterids'] = $parameterids;

        $module_id = $this->SitefunctionIot->get_data_by_id("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,"module_id",array(),"","","","row")->module_id ?? $this->module_id;
        
        $arg = array("company_id"=>$this->company_id,"section_btn"=>$this->data['section_btn'],"year_filter"=>$year_filter,"user_id"=>$this->user_id,"fvf_main_form_id"=>$fvf_main_form_id,"user_role"=>$this->user_role,"module_id"=>$module_id,'parameterids'=>$parameterids,"filter_type"=>$filter_type,"quater_val"=>$quater_val,"month_val"=>$month_val);
        if(!empty($area_ids[0]) && count($area_ids) > 0){
            $this->data['areas'] = $this->FormViaFormAggregatorModel->get_area_list($area_ids);
        }else{
            $this->data['areas'] = $this->FormViaFormAggregatorModel->fetchFormAreas($arg);
        }
        // print_r($this->data['areas']);exit();
        $this->getSectionsDataIntensityFilterNew($arg);

        $data_return = array("area_intensity_data"=>$this->data['area_intensity_data']);

        print_r(json_encode($data_return));
    }

    function getSectionsDataIntensityFilterNew($arg){
        $background_colors = array('#336699', '#00cc66', '#003300', '#666633', '#663300','#cc3300','#990000','#990033', '#993366', '#993399', '#9900ff', '#666699','#000066','#0099ff','#99ffcc', '#ffcc66', '#00ffcc', '#ff66ff', '#ffff66','#ff6600');
        $arg['areas'] = $this->data['areas'];
        $ghg_intensity = array();
        $graph_title = "";
        $quater_arr = !empty($arg['quater_val']) ? $arg['quater_val'] : array();
        $arg['year_filter'] = (!empty($arg['year_filter']) && count($arg['year_filter']) > 1 && is_array($arg['year_filter']))?$arg['year_filter']:$arg['year_filter'][0]; 
        
        $year_arr = !empty($arg['year_filter']) ? $arg['year_filter'] : array(); 
        if(!empty($year_arr) && count($year_arr) > 1 && is_array($year_arr)){
            $ccount = 0;
            foreach ($year_arr as  $year_fil) {
                $arg['year_filter'] = $year_fil;
                if(!empty($quater_arr) && $arg['filter_type'] == 'quaterly'){
                    
                    foreach ($quater_arr as $key => $qval) {
                        $arg['quater_val'] = $qval;
                        if($this->data['section_btn'] == 'water'):
                            $graph_title = "Water Intensity";
                            if(!empty($this->data['parameterids'])){
                                foreach ($this->data['parameterids'] as $key => $row) {
                                    $arg['labels'] = array();
                                    $arg['type'] = false;
                                    $arg['is_multi_yaxis'] = true;
                                    $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                                    array_push($arg['labels'],$paradata->fvf_main_field_name.' - '.$year_fil.' - '.$qval);
                                    $arg['tag_array'] = [$row];
                                    $arg['colors'] = [$background_colors[$ccount]];
                                    $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                                    if($ccount < 7){
                                        $ccount++;
                                    }else{
                                        $ccount = 1;
                                    }
                                }
                            }
                            else{
                                $arg['tag_array'] = ['water_withdrawl','total_production'];
                                $arg['labels'] = array();
                                array_push($arg['labels'],'Water Intensity - '.$year_fil.' - '.$qval);
                                // $arg['labels'] = ['Water Intensity'];
                                $arg['colors'] = [$background_colors[$ccount]];
                                $ccount++;
                                $arg['type'] = true;
                                $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                            }
                        endif;
                        if($this->data['section_btn'] == 'energy'):
                            $graph_title = "Energy Intensity";
                            if(!empty($this->data['parameterids'])){
                                foreach ($this->data['parameterids'] as $key => $row) {
                                    $arg['labels'] = array();
                                    $arg['type'] = false;
                                    $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                                    array_push($arg['labels'],$paradata->fvf_main_field_name.' - '.$year_fil.' - '.$qval);
                                    // array_push($arg['labels'],$paradata->fvf_main_field_name.' - '.$qval);
                                    $arg['tag_array'] = [$row];
                                    $arg['colors'] = [$background_colors[$ccount]];
                                    $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                                    if($ccount < 7){
                                        $ccount++;
                                    }else{
                                        $ccount = 1;
                                    }
                                }
                            }else{
                                $arg['type'] = true;
                                $arg['tag_array'] = ['electricity_total','total_production'];
                                $arg['labels'] = array();
                                array_push($arg['labels'],'Energy Intensity - '.$year_fil.' - '.$qval);
                                $arg['colors'] = [$background_colors[$ccount]];
                                $ccount++;
                                $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                            }
                            $arg['tag_array'] = ['electricity_total','total_production'];
                        endif;
                        if($this->data['section_btn'] == 'ghg'):
                            //GHG intensity gragh
                            $graph_title = "Energy Intensity";
                            if(!empty($this->data['parameterids'])){
                                foreach ($this->data['parameterids'] as $key => $row) {
                                    $arg['labels'] = array();
                                    $arg['type'] = false;
                                    $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                                    array_push($arg['labels'],$paradata->fvf_main_field_name.' - '.$year_fil.' - '.$qval);
                                    // array_push($arg['labels'],$paradata->fvf_main_field_name.' - '.$qval);
                                    $arg['tag_array'] = [$row];
                                    // total_production
                                    $arg['colors'] = [$background_colors[$ccount]];
                                    $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                                    if($ccount < 7){
                                        $ccount++;
                                    }else{
                                        $ccount = 1;
                                    }
                                }
                            }else{
                                $arg['type'] = true;
                                $arg['tag_array'] = ['ghg_total_co2','total_production'];
                                $arg['labels'] = ['Intensity CO2 - '.$year_fil.' - '.$qval];
                                $arg['colors'] = [$background_colors[$ccount]];
                                $ccount++;
                                $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                                $arg['tag_array'] = ['ghg_total_ch4','total_production'];
                                $arg['labels'] = ['Intensity CH4 - '.$year_fil.' - '.$qval];
                                $arg['colors'] = [$background_colors[$ccount]];
                                $ccount++;
                                $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                                $arg['tag_array'] = ['ghg_total_nox','total_production'];
                                $arg['labels'] = ['Intensity NOX - '.$year_fil.' - '.$qval];
                                $arg['colors'] = [$background_colors[$ccount]];
                                $ccount++;
                                $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                            }
                        endif;
                        if($this->data['section_btn'] == 'waste'):
                            $graph_title = "Energy Intensity";
                            if(!empty($this->data['parameterids'])){
                                foreach ($this->data['parameterids'] as $key => $row) {
                                    $arg['labels'] = array();
                                    $arg['type'] = false;
                                    $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                                    array_push($arg['labels'],$paradata->fvf_main_field_name.' - '.$year_fil.' - '.$qval);
                                    $arg['tag_array'] = [$row];
                                    $arg['colors'] = [$background_colors[$ccount]];
                                    $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                                    if($ccount < 7){
                                        $ccount++;
                                    }else{
                                        $ccount = 1;
                                    }
                                }
                            }else{
                                $arg['type'] = true;
                                $arg['tag_array'] = ['total_waste','total_production'];
                                $arg['labels'] = ['Water Intensity - '.$year_fil.' - '.$qval];
                                $arg['colors'] = [$background_colors[$ccount]];
                                $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                                $ccount++;
                            }
                            $arg['tag_array'] = ['electricity_total','total_production'];
                        endif;
                    }
                    $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>$graph_title,"is_multi_yaxis"=>false,"graph_type"=>"bar"));
                }else{
                    if($this->data['section_btn'] == 'water'):
                        if(!empty($this->data['parameterids'])){
                            foreach ($this->data['parameterids'] as $key => $row) {
                                $arg['labels'] = array();
                                $arg['type'] = false;
                                $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                                array_push($arg['labels'],$paradata->fvf_main_field_name.' - '.$year_fil);
                                // array_push($arg['labels'],$paradata->fvf_main_field_name ?? '');
                                $arg['tag_array'] = [$row];
                                $arg['colors'] = [$background_colors[array_rand($background_colors)]];
                                $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                            }
                            $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"Water Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
                        }
                        else{
                            $arg['tag_array'] = ['water_withdrawl','total_production'];
                            $arg['labels'] = ['Water Intensity- '.$year_fil];
                            $arg['colors'] = [$background_colors[$ccount]];
                            $ccount++;
                            // $arg['colors'] = ['#6BE5E8'];
                            $arg['type'] = true;
                            $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                            $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"Water Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
                        }
                    endif;
                    if($this->data['section_btn'] == 'energy'):
                        if(!empty($this->data['parameterids'])){
                            foreach ($this->data['parameterids'] as $key => $row) {
                                $arg['labels'] = array();
                                $arg['type'] = false;
                                $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                                array_push($arg['labels'],$paradata->fvf_main_field_name.' - '.$year_fil);
                                // array_push($arg['labels'],$paradata->fvf_main_field_name ?? '');
                                $arg['tag_array'] = [$row];
                                $arg['colors'] = [$background_colors[array_rand($background_colors)]];
                                $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                            }
                            $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"Energy Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
                        }else{
                            $arg['type'] = true;
                            $arg['tag_array'] = ['electricity_total','total_production'];
                            $arg['labels'] = ['Energy Intensity- '.$year_fil];
                            $arg['colors'] = [$background_colors[$ccount]];
                            $ccount++;
                            // $arg['colors'] = ['#FC681E'];
                            $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                            $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"Energy Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
                        }
                        $arg['tag_array'] = ['electricity_total','total_production'];
                    endif;
                    if($this->data['section_btn'] == 'ghg'):
                        //GHG intensity gragh
                        if(!empty($this->data['parameterids'])){
                            foreach ($this->data['parameterids'] as $key => $row) {
                                $arg['labels'] = array();
                                $arg['type'] = false;
                                $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                                array_push($arg['labels'],$paradata->fvf_main_field_name.' - '.$year_fil);
                                // array_push($arg['labels'],$paradata->fvf_main_field_name ?? '');
                                $arg['tag_array'] = [$row];
                                // total_production
                                $arg['colors'] = [$background_colors[array_rand($background_colors)]];
                                $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                            }
                            $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"GHG Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
                        }else{
                            $arg['type'] = true;
                            $arg['tag_array'] = ['ghg_total_co2','total_production'];
                            $arg['labels'] = ['Intensity CO2- '.$year_fil];
                            $arg['colors'] = [$background_colors[$ccount]];
                            $ccount++;
                            // $arg['colors'] = ['#FC681E'];
                            // $arg['areas'] = $this->data['areas'];
                            $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                            $arg['tag_array'] = ['ghg_total_ch4','total_production'];
                            $arg['labels'] = ['Intensity CH4- '.$year_fil];
                            $arg['colors'] = [$background_colors[$ccount]];
                            $ccount++;
                            // $arg['colors'] = ['#444444'];
                            $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                            $arg['tag_array'] = ['ghg_total_nox','total_production'];
                            $arg['labels'] = ['Intensity NOX- '.$year_fil];
                            $arg['colors'] = [$background_colors[$ccount]];
                            $ccount++;
                            // $arg['colors'] = ['#FC6899'];
                            $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                            // $this->data['parameter_selected'] = ['ghg_total_co2','ghg_total_ch4','ghg_total_nox'];
                            $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"GHG Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
                        }
                        // $ghg_intensity = array();
                        
                    endif;
                    if($this->data['section_btn'] == 'waste'):
                        if(!empty($this->data['parameterids'])){
                            foreach ($this->data['parameterids'] as $key => $row) {
                                $arg['labels'] = array();
                                $arg['type'] = false;
                                $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                                array_push($arg['labels'],$paradata->fvf_main_field_name.' - '.$year_fil);
                                // array_push($arg['labels'],$paradata->fvf_main_field_name ?? '');
                                $arg['tag_array'] = [$row];
                                $arg['colors'] = [$background_colors[array_rand($background_colors)]];
                                $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                            }
                            $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"Energy Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
                        }else{
                            $arg['type'] = true;
                            $arg['tag_array'] = ['total_waste','total_production'];
                            $arg['labels'] = ['Water Intensity- '.$year_fil];
                            $arg['colors'] = [$background_colors[$ccount]];
                            $ccount++;
                            // $arg['colors'] = ['#FC681E']; 
                            $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                            $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"Energy Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
                        }
                        $arg['tag_array'] = ['electricity_total','total_production'];
                    endif;
                }

            }
        }
        else if(!empty($quater_arr) && $arg['filter_type'] == 'quaterly'){
            $ccount = 0;
            foreach ($quater_arr as $key => $qval) {
                $arg['quater_val'] = $qval;
                if($this->data['section_btn'] == 'water'):
                    $graph_title = "Water Intensity";
                    if(!empty($this->data['parameterids'])){
                        foreach ($this->data['parameterids'] as $key => $row) {
                            $arg['labels'] = array();
                            $arg['type'] = false;
                            $arg['is_multi_yaxis'] = true;
                            $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                            array_push($arg['labels'],$paradata->fvf_main_field_name.' - '.$qval);
                            $arg['tag_array'] = [$row];
                            $arg['colors'] = [$background_colors[$ccount]];
                            $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                            if($ccount < 7){
                                $ccount++;
                            }else{
                                $ccount = 1;
                            }
                        }
                    }
                    else{
                        $arg['tag_array'] = ['water_withdrawl','total_production'];
                        $arg['labels'] = array();
                        array_push($arg['labels'],'Water Intensity - '.$qval);
                        // $arg['labels'] = ['Water Intensity'];
                        $arg['colors'] = [$background_colors[$ccount]];
                        $ccount++;
                        $arg['type'] = true;
                        $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                    }
                endif;
                if($this->data['section_btn'] == 'energy'):
                    $graph_title = "Energy Intensity";
                    if(!empty($this->data['parameterids'])){
                        foreach ($this->data['parameterids'] as $key => $row) {
                            $arg['labels'] = array();
                            $arg['type'] = false;
                            $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                            array_push($arg['labels'],$paradata->fvf_main_field_name.' - '.$qval);
                            $arg['tag_array'] = [$row];
                            $arg['colors'] = [$background_colors[$ccount]];
                            $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                            if($ccount < 7){
                                $ccount++;
                            }else{
                                $ccount = 1;
                            }
                        }
                    }else{
                        $arg['type'] = true;
                        $arg['tag_array'] = ['electricity_total','total_production'];
                        $arg['labels'] = array();
                        array_push($arg['labels'],'Energy Intensity - '.$qval);
                        $arg['colors'] = [$background_colors[$ccount]];
                        $ccount++;
                        $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                    }
                    $arg['tag_array'] = ['electricity_total','total_production'];
                endif;
                if($this->data['section_btn'] == 'ghg'):
                    //GHG intensity gragh
                    $graph_title = "Energy Intensity";
                    if(!empty($this->data['parameterids'])){
                        foreach ($this->data['parameterids'] as $key => $row) {
                            $arg['labels'] = array();
                            $arg['type'] = false;
                            $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                            array_push($arg['labels'],$paradata->fvf_main_field_name.' - '.$qval);
                            $arg['tag_array'] = [$row];
                            // total_production
                            $arg['colors'] = [$background_colors[$ccount]];
                            $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                            if($ccount < 7){
                                $ccount++;
                            }else{
                                $ccount = 1;
                            }
                        }
                    }else{
                        $arg['type'] = true;
                        $arg['tag_array'] = ['ghg_total_co2','total_production'];
                        $arg['labels'] = ['Intensity CO2 - '.$qval];
                        $arg['colors'] = [$background_colors[$ccount]];
                        $ccount++;
                        $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                        $arg['tag_array'] = ['ghg_total_ch4','total_production'];
                        $arg['labels'] = ['Intensity CH4 - '.$qval];
                        $arg['colors'] = [$background_colors[$ccount]];
                        $ccount++;
                        $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                        $arg['tag_array'] = ['ghg_total_nox','total_production'];
                        $arg['labels'] = ['Intensity NOX - '.$qval];
                        $arg['colors'] = [$background_colors[$ccount]];
                        $ccount++;
                        $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                    }
                endif;
                if($this->data['section_btn'] == 'waste'):
                    $graph_title = "Energy Intensity";
                    if(!empty($this->data['parameterids'])){
                        foreach ($this->data['parameterids'] as $key => $row) {
                            $arg['labels'] = array();
                            $arg['type'] = false;
                            $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                            array_push($arg['labels'],$paradata->fvf_main_field_name.' - '.$qval);
                            $arg['tag_array'] = [$row];
                            $arg['colors'] = [$background_colors[$ccount]];
                            $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                            if($ccount < 7){
                                $ccount++;
                            }else{
                                $ccount = 1;
                            }
                        }
                    }else{
                        $arg['type'] = true;
                        $arg['tag_array'] = ['total_waste','total_production'];
                        $arg['labels'] = ['Water Intensity - '.$qval];
                        $arg['colors'] = [$background_colors[$ccount]];
                        $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                        $ccount++;
                    }
                    $arg['tag_array'] = ['electricity_total','total_production'];
                endif;
            }
            $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>$graph_title,"is_multi_yaxis"=>false,"graph_type"=>"bar"));
        }else{
            if($this->data['section_btn'] == 'water'):
                if(!empty($this->data['parameterids'])){
                    foreach ($this->data['parameterids'] as $key => $row) {
                        $arg['labels'] = array();
                        $arg['type'] = false;
                        $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                        array_push($arg['labels'],$paradata->fvf_main_field_name ?? '');
                        $arg['tag_array'] = [$row];
                        $arg['colors'] = [$background_colors[array_rand($background_colors)]];
                        $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                    }
                    $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"Water Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
                }
                else{
                    $arg['tag_array'] = ['water_withdrawl','total_production'];
                    $arg['labels'] = ['Water Intensity'];
                    $arg['colors'] = ['#6BE5E8'];
                    $arg['type'] = true;
                    $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                    $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"Water Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
                }
            endif;
            if($this->data['section_btn'] == 'energy'):
                if(!empty($this->data['parameterids'])){
                    foreach ($this->data['parameterids'] as $key => $row) {
                        $arg['labels'] = array();
                        $arg['type'] = false;
                        $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                        array_push($arg['labels'],$paradata->fvf_main_field_name ?? '');
                        $arg['tag_array'] = [$row];
                        $arg['colors'] = [$background_colors[array_rand($background_colors)]];
                        $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                    }
                    $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"Energy Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
                }else{
                    $arg['type'] = true;
                    $arg['tag_array'] = ['electricity_total','total_production'];
                    $arg['labels'] = ['Energy Intensity'];
                    $arg['colors'] = ['#FC681E'];
                    $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                    $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"Energy Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
                }
                $arg['tag_array'] = ['electricity_total','total_production'];
            endif;
            if($this->data['section_btn'] == 'ghg'):
                //GHG intensity gragh
                if(!empty($this->data['parameterids'])){
                    foreach ($this->data['parameterids'] as $key => $row) {
                        $arg['labels'] = array();
                        $arg['type'] = false;
                        $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                        array_push($arg['labels'],$paradata->fvf_main_field_name ?? '');
                        $arg['tag_array'] = [$row];
                        // total_production
                        $arg['colors'] = [$background_colors[array_rand($background_colors)]];
                        $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                    }
                    $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"GHG Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
                }else{
                    $arg['type'] = true;
                    $arg['tag_array'] = ['ghg_total_co2','total_production'];
                    $arg['labels'] = ['Intensity CO2'];
                    $arg['colors'] = ['#FC681E'];
                    // $arg['areas'] = $this->data['areas'];
                    $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                    $arg['tag_array'] = ['ghg_total_ch4','total_production'];
                    $arg['labels'] = ['Intensity CH4'];
                    $arg['colors'] = ['#444444'];
                    $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                    $arg['tag_array'] = ['ghg_total_nox','total_production'];
                    $arg['labels'] = ['Intensity NOX'];
                    $arg['colors'] = ['#FC6899'];
                    $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                    // $this->data['parameter_selected'] = ['ghg_total_co2','ghg_total_ch4','ghg_total_nox'];
                    $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"GHG Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
                }
                // $ghg_intensity = array();
                
            endif;
            if($this->data['section_btn'] == 'waste'):
                if(!empty($this->data['parameterids'])){
                    foreach ($this->data['parameterids'] as $key => $row) {
                        $arg['labels'] = array();
                        $arg['type'] = false;
                        $paradata = $this->FormViaFormAggregatorModel->getParameterData($row);
                        array_push($arg['labels'],$paradata->fvf_main_field_name ?? '');
                        $arg['tag_array'] = [$row];
                        $arg['colors'] = [$background_colors[array_rand($background_colors)]];
                        $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                    }
                    $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"Energy Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
                }else{
                    $arg['type'] = true;
                    $arg['tag_array'] = ['total_waste','total_production'];
                    $arg['labels'] = ['Water Intensity'];
                    $arg['colors'] = ['#FC681E'];
                    $ghg_intensity[] = $this->FormViaFormAggregatorModel->areaIntensityChartData($arg);
                    $this->data['area_intensity_data'] = json_encode(array("labels"=>$ghg_intensity[0]->labels,"count_data"=>$ghg_intensity,"title"=>"Energy Intensity","is_multi_yaxis"=>false,"graph_type"=>"bar"));
                }
                $arg['tag_array'] = ['electricity_total','total_production'];
            endif;
        }
    }

    public function parameterChartFilterNew(){

        $parameter_ids = $this->input->get("parameter_ids");
        $area_id = $this->input->get("area_id");
        $year_filter = $this->input->get("year_filter");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        // print_r($this->input->get());
        // exit;
        $arg['area_id'] = $area_id;
        $arg['year'] = $year_filter;
        $arg['parameter_ids'] = $parameter_ids;
        $arg['fvf_main_form_id'] = $fvf_main_form_id;
        $this->data['parameter_graph_data'] = $this->FormViaFormAggregatorModel->parameterChartDataNew($arg);
        $data_return = array("parameter_graph_data"=>$this->data['parameter_graph_data']);
        print_r(json_encode($data_return));
        
    }
}

?>