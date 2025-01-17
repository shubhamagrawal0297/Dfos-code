<style type="text/css">
    .dataTables_scroll{
        display: none;
    }

    #html_table_filter, #html_table_info{
        display: none;
    }
    .dt-buttons{
        margin-bottom: 30px;
    }
</style>
<?php 
$dylabels = $this->Sitefunction->getDynamicLables(); 
$this->load->model('MpmModel');
$company_id = $this->session->userdata('company_data')['company_id'];
$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
?>

<div id="TableData" class="table-responsive">
    <table id="sample_1" class=" table-bordered display nowrap" style="width:100%">
        <thead>
            <tr><?php
                $location_id = explode(',', $location_id);
                foreach ($location_id as $key => $value) {
                    $location_data = $this->Sitefunction->getIdWiseData("locations","location_id",$value);
                    $subResource_data = $this->Sitefunction->getIdWiseDataAllData("subresources","resource_id",$value);
                    $h = 1;
                    foreach ($subResource_data as $skey => $svalue) {
                        if($h == 1){?>
                            <th><?=$dylabels->resource_label;?></th><?php
                        }else{?>
                            <th><?php echo '';?></th><?php
                        }
                        if($h == count($subResource_data)){?>
                            <th><?php echo '';?></th>
                            <?php
                        }
                        $h++;
                    }
                }?>
                
            </tr>
        </thead>
        <!-- <tbody> -->
            <?php
                $maxLoopCount = $this->MpmModel->getHighestUserCount($department_id, implode(',',$location_id), $shift);
                if(isset($location_id) && $location_id !=''){?>
                    <tr><?php
                    foreach ($location_id as $key => $value) {
                        $location_data = $this->Sitefunction->getIdWiseData("locations","location_id",$value);
                        $subResource_data = $this->Sitefunction->getIdWiseDataAllData("subresources","resource_id",$value);
                        

                        $s = 1;
                        foreach ($subResource_data as $skey => $svalue) {
                            # code...
                            if($s == 1){?>
                                <td><?= $location_data->location_name;?></td>        
                                <?php
                            }else{?>
                                <td><?php echo '';?></td><?php 
                            }

                            if($s == count($subResource_data)){?>
                                <td><?php echo '';?></td>
                                <?php
                            }
                            $s++;
                        }
                    } ?>    
                    </tr>
                    <tr><?php

                    foreach ($location_id as $key => $value) {
                        $location_data = $this->Sitefunction->getIdWiseData("locations","location_id",$value);
                        $subResource_data = $this->Sitefunction->getIdWiseDataAllData("subresources","resource_id",$value);
                        
                        $sub = 1;
                        foreach ($subResource_data as $subkey => $subvalue) {?>
                            <td>
                                <?= $subvalue->subresource_name;?>
                            </td>
                            <?php
                            if($sub == count($subResource_data)){?>
                                <td>Others</td>
                                <?php
                            }

                            $sub++;
                        }
                    }?>
                    </tr><?php 

                    for ($i=0; $i < $maxLoopCount; $i++) { ?>
                        <tr>
                        <?php
                        foreach ($location_id as $key => $value) {
                            $location_data = $this->Sitefunction->getIdWiseData("locations","location_id",$value);
                            $subResource_data = $this->Sitefunction->getIdWiseDataAllData("subresources","resource_id",$value);
                            $array_arg = array("shift"=>$shift,"module_id"=>$module_id,"company_id"=>$company_id, "department_id"=>$department_id, "location_id"=>$value);
                            $o = 1;
                            foreach ($subResource_data as $subkey => $subvalue) {
                                $arrwithsubres = $array_arg;
                                $arrwithsubres['subresource_id'] = $subvalue->subresource_id;
                                $depLocResShiftUserList = $this->MpmModel->getMpmAssetsListDashboard($arrwithsubres);
                                if($depLocResShiftUserList){?>
                                    <td><?= $depLocResShiftUserList[$i]->firstname. ' ' . $depLocResShiftUserList[$i]->lastname;?></td>
                                    <?php
                                }else{?>
                                    <td><?php echo '';?></td>
                                    <?php
                                }


                                if($o == count($subResource_data)){
                                    $array_arg['subresource_id'] = '';
                                    $depLocResShiftOtherUserList = $this->MpmModel->getMpmAssetsListDashboard($array_arg);
                                    if($depLocResShiftOtherUserList){?>
                                        <td><?= $depLocResShiftOtherUserList[$i]->firstname. ' ' . $depLocResShiftOtherUserList[$i]->lastname;?></td>
                                        <?php
                                    }else{?>
                                        <td><?php echo '';?></td>
                                        <?php
                                    }
                                }
                                $o++;
                            }
                        }?>
                        </tr>
                        <?php
                    }
                }
                //}
            ?>
        <!-- </tbody> -->
    </table>
</div>

<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ]
    });
</script>