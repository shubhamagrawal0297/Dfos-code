<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$dylabels = $this->Sitefunction->getDynamicLables();
?>
<?php $this->load->view("layout/header");?>
<style type="text/css">
    .editIcon, .deleteIcon{
        font-size: 16px !important;
        margin-left: 0px !important;
    }
    .action_btn{
        display: initial !important;
        background: rgba(239,239,239) !important;
    }
    .action_btn:hover{
        text-decoration: none;
    }
    #sample_1 tbody td {
        white-space: nowrap;
        overflow: auto;
    }
    .form-control {
        border-radius: 20px;
    }
    .addLocations{
        border: 1px solid;
        text-align: center;
        width: 30px;
        height: 30px;
        line-height: 30px;
        border-radius: 20px;
        background-color: darkgray;
        color: #fff;
        cursor: pointer;
        margin-top: 2px;
        margin-left: 10px;
    }
    .multiLoc.col-md-12{ margin-bottom: 10px; }
    .removeLoc{ font-size: 20px; margin-top: 5px; }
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
                            <h3 class="m-portlet__head-text" >
                                Shift Add
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <form class="m-form m-form--fit m-form--label-align-right" id="location_form" method="post" action="<?=site_url();?>admin/shift/insert">

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    
                    <?php if(isset($shift_id)) { ?>
                        <input type="hidden" name="shift_id" value="<?=$shift_id;?>">
                    <?php } ?>                      
                    <div class="m-portlet__body">
                        <div class="col-md-12 m-form__group row">
							<div class="col-md-12 m-form__group row locCreate">
							<?php
								if($_GET['lid'] != ''){
								$l_id = $_GET['lid']; ?>
								<input type="hidden" name="location_id_no" value="<?= htmlspecialchars((string) $l_id, ENT_QUOTES, 'UTF-8'); ?>">
							<?php }else{ ?>
									<input type="hidden" name="location_id_no" value="<?php echo $this->uri->segment(5); ?>">
							<?php } ?>
								
								<div class="form-group col-md-2">
								<label>Shift Hours</label>
									<input class="form-control m-input" type="number" value="<?=isset($shift_id) ? $edit_data->shift_hr : '';?>" min="1" name="shift_hr[]" required="" placeholder="Shift Hours*">
								</div>
								
								<div class="form-group col-md-2">
								<label>Start Time</label>
									<input class="form-control m-input" id="kt_timepicker_1_validate" value="<?=isset($shift_id) ? $edit_data->start_time : '';?>" name="start_time[]" required="" placeholder="Shift Name *">
								</div>
								
								<div class="form-group col-md-2">
								<label>End Time</label>
									<input class="form-control m-input" id="kt_timepicker_2_validate" value="<?=isset($shift_id) ? $edit_data->end_time : '';?>" name="end_time[]" required="" placeholder="Shift Name *">
								</div>
								
								<div class="form-group  col-md-2">
								<label>Shift Name</label>
									<input class="form-control m-input" type="text" value="<?=isset($shift_id) ? $edit_data->shift_name : '';?>" name="shift_name[]" required="" placeholder="Shift Name *">
								</div>
								
								
							<?php if(!isset($shift_id)) { ?>	
								<div class="form-group col-md-2">
									<label></label>
									<div class="fa fa-plus addLocations" style="margin-top: 28px;margin-left: -10px;"></div> 
								</div> 
							<?php } ?>	
                            </div>  
                        </div>
                        <div class="newCreate col-md-12 m-form__group row"></div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-12">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <a  href="#" type="reset" class="btn btn-secondary">
                                        Cancel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
            <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th>Controls</th>
                        <th>Shift Name</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Shift Hours</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if($shift_list){
							if($_GET['lid'] != ''){
								$l_id = $_GET['lid'];
							}else{
								$l_id = $this->uri->segment(5);
							}
                            foreach ($shift_list as $key => $value) {
                    ?>
                    <tr>
                        <td width="15%">
							<a class="btn action_btn" title="Edit" href="<?=site_url();?>admin/shift/list/edit?id=<?= htmlspecialchars((string) $value->shift_id, ENT_QUOTES, 'UTF-8'); ?>&lid=<?= htmlspecialchars((string) $l_id, ENT_QUOTES, 'UTF-8'); ?>"><i class="flaticon-edit-1 editIcon"></i></a>
							<a class="btn action_btn" href="<?=site_url();?>admin/shift/delete/<?=$value->shift_id;?>" data-confirm-badge="Delete" data-confirm-message="Are you sure want to delete?" data-confirm-button="Yes, Delete"><i class="fa fa-trash-o deleteIcon"></i></a>
						</td>
                        <td><?=$value->shift_name;?></td>
                        <td><?=$value->start_time;?></td>
                        <td><?=$value->end_time;?></td>
                        <td><?=$value->shift_hr;?></td>
                    </tr>
                    <?php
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

<style type="text/css">
    #sample_1 tbody td {
        white-space: nowrap;
    }
</style>

<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            },
            {
                bSortable: false,
                aTargets: [ -2 ]
            },
            {
                bSortable: false,
                aTargets: [ -3 ]
            }
        ]
    });
    $(document).on('click', '.resetFilter', function(){
        $('#sample_1').DataTable().destroy();

        $("#sample_1").DataTable({
            dom: 'Bfrtip',
            order: [],
            buttons: [
                {extend: 'excel', text: 'Export to Excel'}  //'excel'
            ],
            aoColumnDefs: [
                {
                    bSortable: false,
                    aTargets: [ -1 ]
                },
                {
                    bSortable: false,
                    aTargets: [ -2 ]
                },
                {
                    bSortable: false,
                    aTargets: [ -3 ]
                }
            ]
        });
    });

    $(document).on('click', '.addLocations', function(){
		
        $('.newCreate').append('<div class="locDiv col-md-12"><div class="multiLoc col-md-12 row">'+$('.locCreate').html()+'<div class="form-group col-md-2" style="margin-top: 28px;margin-left: -126px;"><label></label><span class="removeLoc fa fa-trash-o"></span></div></div></div>');

        //var length = $('.multiUser').length;

        $('.multiLoc').find(':input').addClass('col-md-11');

        //$('.locDiv').last().append('<div class=""><span class="removeLoc fa fa-trash-o"></span></div>');
        
    });

    $(document).on('click', '.removeLoc', function(){
        $(this).parent().parent().remove();
    })
</script>

<script>
      // Class definition
      var KTBootstrapTimepicker = function () {

       // Private functions
       var demos = function () {
        // validation state demos
        // minimum setup
        $('#kt_timepicker_1_validate, #kt_timepicker_2_validate').timepicker({
         minuteStep: 1,
         showSeconds: true,
         showMeridian: false,
         snapToStep: true
        });
       }

       return {
        // public functions
        init: function() {
         demos();
        }
       };
      }();

      jQuery(document).ready(function() {
       KTBootstrapTimepicker.init();
      });
</script>
<?php //@Nilesh@16102026##-Shared Digital Twin confirm popup ?>
<?php $this->load->view('digital_twin_new/confirm_popup_assets'); ?>
