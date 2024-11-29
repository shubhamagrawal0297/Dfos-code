
<div class="col-md-12 row listdata">
    <?php
    $this->load->model('MpmModel');
    $company_id = $this->session->userdata('company_data')['company_id'];
    $module_id = $this->session->userdata("is_user_logged_in")['module_id'];

    foreach ($location_id as $key => $value) {
        $location_data = $this->Sitefunction->getIdWiseData("locations","location_id",$value);?>
        <div class="col-md-3">
            <h4 class="locationName btn btn-danger"><?= $location_data->location_name?></h4>
        <?php
        $array_arg = array("shift"=>$shift,"module_id"=>$module_id,"company_id"=>$company_id, "department_id"=>$department_id, "location_id"=>$value);
        $depLocShiftUserList = $this->MpmModel->getMpmAssetsListDashboard($array_arg);
        if($depLocShiftUserList){
            $i = 0;
            foreach ($depLocShiftUserList as $dlskey => $dlsvalue) {?>
                <div class="btn btn-success">
                    <span><b>Name:</b> <?= $dlsvalue->firstname. ' ' . $dlsvalue->lastname;?></span><br/>
                    <?php 
                    if($dlsvalue->subresource_id){
                        $subres = explode(',',$dlsvalue->subresource_id);
                        $subdata = array();
                        foreach ($subres as $subkey => $subvalue) {
                            $subresource = $this->Sitefunction->getIdWiseData("subresources","subresource_id",$subvalue);

                            $subdata[] = $subresource->subresource_name;
                        }
                        //print_r($subdata);
                        //echo $subResources = implode(',', $subdata);
                        echo '<span> <b>Sub Resource: </b>'. implode(',', $subdata). '</span>';
                    }
                    ?>
                </div>
                
                <?php
                $i++;
            }
        }
        echo '</div>';
    }
    
    ?>
</div>

<script type="text/javascript">
    var oTable = $('#html_table').dataTable({
        stateSave: true,
        order: [],
        dom: 'lBfrtip',
        
    }); 
</script>