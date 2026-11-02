<?php $this->load->view("layout/header");?>
<style type="text/css">
    th { border: 1px solid #ccc; background-color: rgb(30,62,158); color: #fff; }
    th, td { text-align: center; min-width: 70px; padding: 10px 5px; }
    tr { border: 1px solid #ccc; }
    td.borderPart { border: 1px solid #ccc; }
</style>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Performance Schedule View
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
            </div>
        </div>
    </div>
    
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <table class="" style="width:100%; display: inline-block; overflow: auto;"> <!-- table-bordered display nowrap -->
                <thead>
                    <tr>
                        <th style="border-right: 1px solid #ccc; min-width: 150px;">Machine / Date</th>
                    <?php
                    $start_date = date('Y-m-d');
                    $end_date = date('Y-m-d', strtotime('+30 days'));
                    while (strtotime($start_date) <= strtotime($end_date)) {
                        echo '<th>'.date('d-M',strtotime($start_date)).'</th>';
                        $start_date = date ("Y-m-d", strtotime("+1 days", strtotime($start_date)));
                    }
                    ?>    
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if(!empty($location_list)) {
                        foreach ($location_list as $key => $value) {
                            echo '<tr>';
                            echo '<td style="border-right: 1px solid #ccc; background-color: rgb(30,62,158); color: #fff;"><a href="'.site_url().'admin/things/connect/schedule/detail/view?location_id='.$value->location_id.'">'.$value->location_name.'</a></td>';
                            $start_date_b = date('Y-m-d');
                            $end_date_b = date('Y-m-d', strtotime('+30 days'));
                            while (strtotime($start_date_b) <= strtotime($end_date_b)) {
                                $scheduleData = $this->Sitefunction->fetchData("performance_schedule",array("module_id"=>$module_id, "resource_id"=>$value->location_id, "deleted_at"=>"0000-00-00 00:00:00", "start_date <=" => $start_date_b, "end_date >=" => $start_date_b) );

                                $no_of_days = "+1 days";
                                $col_span = '';
                                $part_name = '';
                                $url = '';
                                if(count($scheduleData) > 0) {
                                    $diff_query = $this->db->query("SELECT datediff('".$scheduleData[0]->end_date."', '".$start_date_b."') as diff FROM `performance_schedule` ");
                                    $diff_days = $diff_query->row()->diff;
                                    $total_days_skip = $diff_days + 1;
                                    $no_of_days = "+".$total_days_skip." days";
                                    $col_span = ' colspan="'.$total_days_skip.'" class="borderPart"';
                                    $part_name = $scheduleData[0]->part_name;

                                    $skuData = $this->Sitefunction->fetchData("sku",array("module_id"=>$module_id, "part_name"=>$part_name, "deleted_at"=>"0000-00-00 00:00:00"));
                                    if(count($skuData) > 0) {
                                        $url = ($skuData[0]->attach_program) ? site_url().'uploads/thingsConnect/'.$skuData[0]->attach_program : '';    
                                    }
                                    
                                }                                
                                
                                //echo '<pre>';print_r($scheduleData);
                                echo '<td '.$col_span.'>'. (($url) ? '<a href="'.$url.'" download="'.$part_name.'">' : "") . $part_name . (($url) ? '</a>' : "") .'</td>';
                                $start_date_b = date ("Y-m-d", strtotime($no_of_days, strtotime($start_date_b)));
                            }        
                            echo '</tr>';
                        }
                    }
                    ?>
                
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}      //'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
</script>