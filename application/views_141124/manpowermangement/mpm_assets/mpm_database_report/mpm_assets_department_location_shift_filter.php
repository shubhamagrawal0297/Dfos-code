<style type="text/css">
    /* draggable targets */
    [data-draggable="target"]
    {
        list-style-type: none;
        height: auto;
        padding: 0.5em;
        background: #ddd;
        min-height: 80px;
        /*height: 300px;*/
        padding-bottom: 50px;
        overflow-y: scroll;
    }

    /* draggable items */
    [data-draggable="item"]
    {
        display:block;
        list-style-type:none;
        margin:0 0 2px 0;
        padding:0.2em 0.4em;
        border-radius:0.2em;
        line-height:1.3;
    }
    .humberg {
        border-top: 3px solid;
        width: 20px;
        height: 6px;
        display: block;
        margin-top: -10px;
    }
    .toogle-part{ float: right; cursor: pointer; }
    
</style>

<?php 
$dylabels = $this->Sitefunction->getDynamicLables(); 
$this->load->model('MpmModel');
$company_id = $this->session->userdata('company_data')['company_id'];
$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
?>

<div class="col-md-12 row listdata">

    <div class="draggable-main">
        <?php

        foreach ($location_id as $key => $value) {
            $location_data = $this->Sitefunction->getIdWiseData("locations","location_id",$value);

            $subResource_data = $this->Sitefunction->getIdWiseDataAllData("subresources","resource_id",$value);
            //print_r($subResource_data);
            $array_arg = array("shift"=>$shift,"module_id"=>$module_id,"company_id"=>$company_id, "department_id"=>$department_id, "location_id"=>$value);
            $depLocShiftUserListCount = $this->MpmModel->getMpmAssetsListDashboard($array_arg);

            $presentCountTotal = $this->MpmModel->getTotalPresentAttendeOfLocationDateWise($value, $shift);
            $LineupSpeed = $this->MpmModel->getPresentAttendanceLineupSpeed(count($presentCountTotal));
            $MaleCount = $this->MpmModel->getTotalMaleFemaleLocationWise($value, 'male', $shift);
            $FemaleCount = $this->MpmModel->getTotalMaleFemaleLocationWise($value, 'female', $shift);
            ?>
            <div class="col-md-3">
                <h4 class="locationName btn btn-danger"><?= $location_data->location_name?> (<?= ($depLocShiftUserListCount) ? count($depLocShiftUserListCount) : 0;?>)<br/>
                <span><b>Total Present: </b><?=count($presentCountTotal);?></span>
                <span><b>Total Absent: </b> <?=($depLocShiftUserListCount) ? count($depLocShiftUserListCount) - count($presentCountTotal) : 0;?> </span><br/>
                <span><b>Lineup Speed:</b> <?= (count($presentCountTotal) == 0) ? 0 : ($LineupSpeed != 0) ? $LineupSpeed->lineSpeed : 0 ;?></span>
                <span><b>Male: <?=($MaleCount) ? count($MaleCount) : 0 ?></b> &nbsp; &nbsp; &nbsp; <b>Female: <?=($FemaleCount) ? count($FemaleCount) : 0 ?></b></span>
                </h4>
                <?php
                if($subResource_data){
                    $arrwithsubres = array();
                    foreach ($subResource_data as $subkey => $subvalue) {?>
                        <ol data-draggable="target" id="<?=$subvalue->subresource_id;?>" location_id="<?=$value;?>" change_type="sub_resources">
                            <div class="sub_resources">
                                <h4><?=$subvalue->subresource_name;?></h4>
                                <?php
                                $arrwithsubres = $array_arg;
                                $arrwithsubres['subresource_id'] = $subvalue->subresource_id;
                                $depLocResShiftUserList = $this->MpmModel->getMpmAssetsListDashboard($arrwithsubres);
                                if($depLocResShiftUserList){
                                    echo '<div class="locationPartDetail">';
                                    echo '<strong>Total: </strong> ('.count($depLocResShiftUserList).') &nbsp ';
                                    $arrwithmale = $array_arg;
                                    $arrwithmale['subresource_id'] = $subvalue->subresource_id;
                                    $arrwithmale['gender'] = 'male';
                                    $depLocResShiftUserListWithMale = $this->MpmModel->getMpmAssetsListDashboard($arrwithmale);
                                    $maleCount = ($depLocResShiftUserListWithMale) ? count($depLocResShiftUserListWithMale) : 0;
                                    echo '<b>Male:</b> ('.$maleCount.') &nbsp ';

                                    $arrwithfemale = $array_arg;
                                    $arrwithfemale['subresource_id'] = $subvalue->subresource_id;
                                    $arrwithfemale['gender'] = 'female';
                                    $depLocResShiftUserListWithFeMale = $this->MpmModel->getMpmAssetsListDashboard($arrwithfemale);
                                    $femaleCount = ($depLocResShiftUserListWithFeMale) ? count($depLocResShiftUserListWithFeMale) : 0;
                                    echo '<b>Female:</b> ('.$femaleCount.') &nbsp ';
                                        echo '<div class="toogle-part">
                                                <span class="humberg"></span>
                                                <span class="humberg"></span>
                                                <span class="humberg"></span>
                                            </div>';
                                    echo '</div>';

                                    echo '<div class="locationSection">';
                                    $i = 0;
                                    foreach ($depLocResShiftUserList as $dlsubkey => $dlsubvalue) { 
                                        $todaysubAttend = 0;
                                        $parameters = array("user_id"=>$dlsubvalue->user_id,"attendance_date"=>date('Y-m-d'));
                                        $subattendanceData = $this->Sitefunction->fetchData('user_attendance',$parameters);
                                        if(count($subattendanceData) > 0){
                                            $todaysubAttend = 1;
                                        }?>
                                        <li data-draggable="item" value="<?=$subvalue->subresource_id;?>" change_type="sub_resources" location_id="<?=$value;?>" id="<?=$dlsubvalue->user_id;?>">
                                            <a href="<?=site_url();?>admin/mpm/assets/users/detail/<?=$dlsubvalue->user_id;?>">
                                                <div class="box btn <?= ($todaysubAttend == 1) ? 'btn-success' : 'btn-warning';?>">
                                                    <p><b> <?= $dlsubvalue->firstname. ' ' . $dlsubvalue->lastname;?> <?= ($dlsubvalue->gender) ? '('.ucfirst($dlsubvalue->gender).')' : ''?></b></p>

                                                    <?php 
                                                    /*if($dlsubvalue->subresource_id){
                                                        $subres = explode(',',$dlsubvalue->subresource_id);
                                                        $subdata = array();
                                                        foreach ($subres as $subkey => $subvalue) {
                                                            $subresource = $this->Sitefunction->getIdWiseData("subresources","subresource_id",$subvalue);
                                                            $subdata[] = $subresource->subresource_name;
                                                        }
                                                        echo '<p>'. implode(',', $subdata).'</p>';
                                                    }*/
                                                    ?>
                                                </div>
                                            </a>
                                            
                                        </li>
                                        <?php
                                        $i++;
                                    }
                                    echo '</div>';
                                }else{
                                    echo '<strong>Total: </strong> (0) &nbsp ';
                                    echo '<b>Male:</b> (0) &nbsp ';
                                    echo '<b>Female:</b> (0) &nbsp ';
                                }
                                ?>
                            </div>
                        </ol>
                        <?php
                    }
                }?>

                <ol data-draggable="target" id="<?=$value;?>" location_id="<?=$value;?>" change_type="resource">
                    <div class="sub_resources">
                        <h4>Others</h4>
                    <?php
                    if($subResource_data){
                        $array_arg['subresource_id'] = '';
                    }
                    //print_r($array_arg);
                    $depLocShiftUserList = $this->MpmModel->getMpmAssetsListDashboard($array_arg);
                    //print_r($depLocShiftUserList);
                    if($depLocShiftUserList){
                        echo '<div class="locationPartDetail">';
                        echo '<strong>Total: </strong> ('.count($depLocShiftUserList).') &nbsp ';
                        $arrwithmale = $array_arg;
                        $arrwithmale['gender'] = 'male';
                        $depLocResShiftUserListWithMale = $this->MpmModel->getMpmAssetsListDashboard($arrwithmale);
                        $maleCount = ($depLocResShiftUserListWithMale) ? count($depLocResShiftUserListWithMale) : 0;
                        echo '<b>Male:</b> ('.$maleCount.') &nbsp ';

                        $arrwithfemale = $array_arg;
                        $arrwithfemale['gender'] = 'female';
                        $depLocResShiftUserListWithFeMale = $this->MpmModel->getMpmAssetsListDashboard($arrwithfemale);
                        $femaleCount = ($depLocResShiftUserListWithFeMale) ? count($depLocResShiftUserListWithFeMale) : 0;
                        echo '<b>Female:</b> ('.$femaleCount.') &nbsp ';
                            echo '<div class="toogle-part">
                                    <span class="humberg"></span>
                                    <span class="humberg"></span>
                                    <span class="humberg"></span>
                                </div>';
                        echo '</div>';

                        echo '<div class="locationSection">';
                        $i = 0;
                        foreach ($depLocShiftUserList as $dlskey => $dlsvalue) { 
                            $todaysAttend = 0;
                            $parameters = array("user_id"=>$dlsvalue->user_id,"attendance_date"=>date('Y-m-d'));
                            $attendanceData = $this->Sitefunction->fetchData('user_attendance',$parameters);
                            if(count($attendanceData) > 0){
                                $todaysAttend = 1;
                            }?>
                            <li data-draggable="item" value="" change_type="resource" location_id="<?=$value;?>" id="<?=$dlsvalue->user_id;?>">
                                <a href="<?=site_url();?>admin/mpm/assets/users/detail/<?=$dlsvalue->user_id;?>">
                                    <div class="box btn <?= ($todaysAttend == 1) ? 'btn-success' : 'btn-warning';?>">
                                        <p><b> <?= $dlsvalue->firstname. ' ' . $dlsvalue->lastname;?> <?= ($dlsvalue->gender) ? '('.ucfirst($dlsvalue->gender).')' : ''?></b></p>

                                        <?php 
                                        /*if($dlsvalue->subresource_id){
                                            $subres = explode(',',$dlsvalue->subresource_id);
                                            $subdata = array();
                                            foreach ($subres as $subkey => $subvalue) {
                                                $subresource = $this->Sitefunction->getIdWiseData("subresources","subresource_id",$subvalue);
                                                $subdata[] = $subresource->subresource_name;
                                            }
                                            echo '<p>'. implode(',', $subdata).'</p>';
                                        }*/
                                        ?>
                                    </div>
                                </a>
                                
                            </li>
                        <?php
                            $i++;
                        }
                        echo '</div>';
                    }else{
                        echo '<strong>Total: </strong> (0) &nbsp ';
                        echo '<b>Male:</b> (0) &nbsp ';
                        echo '<b>Female:</b> (0) &nbsp ';
                    }
                    echo '</div>';
                echo '</ol>';  
            echo '</div>';
        }
        
        ?>
    </div>
</div>


<script type="text/javascript">

    (function() {
        
        if(!document.querySelectorAll || !('draggable' in document.createElement('span')) || window.opera) 
        { return; }
        
        //get the collection of draggable items and add their draggable attribute
        for(var 
            items = document.querySelectorAll('[data-draggable="item"]'), 
            len = items.length, 
            i = 0; i < len; i ++) {
            items[i].setAttribute('draggable', 'true');
        }

        var item = null;

        document.addEventListener('dragstart', function(e){
            item = e.target;
            e.dataTransfer.setData('text', '');
        }, false);

        document.addEventListener('dragover', function(e) {
            if(item){
                e.preventDefault();
            }
        }, false);  

        document.addEventListener('drop', function(e) {
            if(e.target.getAttribute('data-draggable') == 'target') {

                e.target.appendChild(item);
                e.preventDefault();
                e.stopImmediatePropagation();

                /*var location_id = e.target.id;
                var user_id = item.id;
                var old_location_id = item.value;

                var data_ar = {location_id:location_id,user_id:user_id,old_location_id:old_location_id};*/

                var sub_resource_id = e.target.getAttribute('id'),
                    location_id = e.target.getAttribute('location_id');

                var old_sub_resource_id = item.getAttribute('value'),
                    old_location_id = item.getAttribute('location_id'),
                    user_id = item.getAttribute('id');

                if(e.target.getAttribute('change_type') == 'resource'){
                    sub_resource_id = '';
                }

                if(item.getAttribute('value') == 'resource'){
                    old_sub_resource_id = '';
                }



                var data_ar = {location_id:location_id,user_id:user_id,old_location_id:old_location_id,sub_resource:sub_resource_id,old_sub_resource:old_sub_resource_id};
                updateUserLocation(data_ar);
            }
        }, false);
        
        //which fires whether or not the drop target was valid
        document.addEventListener('dragend', function(e){
            item = null;
        }, false);

    })();
    
    function updateUserLocation(data)
    {
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';
        data.csrf_token = csrf_token;
        
        $.ajax({
            url : site_url+"admin/manpower/ManPowerManagementController/updateAssetsLocation",
            type : 'GET',
            data : data,
            cache: false,
            timeout: 20000,
            success : function(data) { 

                ajaxDepartmentLocationFilter();
            },
            error : function(request,error) {
                $("#loading_ajax").hide();
                return;
            }
        });
        return false;   
    }  

    
</script>