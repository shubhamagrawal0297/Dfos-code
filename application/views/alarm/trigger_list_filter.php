
<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
    <thead>
		<tr>
			<th>Action</th>
			<th width="20%">Alarm Name</th>
			<th>Parameter Name</th>
			<th>Parameter Value</th>
			<th>Parameter Type</th>
			
			<th>User Name</th>
			<!--<th>Email</th>-->
			<th>Date Time</th>
			<!--<th>Notification Title</th>-->
			<th>Notification</th>
      <th><input type="checkbox" name="alarmCheckboxAll"> All</th>
      <th>Closure Action</th>
		</tr>
	</thead>
	<tbody>
		<?php
			if($trigger_list_filter){
				foreach ($trigger_list_filter as $key => $value) {
          $chkClosure = $this->Sitefunction->getIdWiseData('alarm_closure', 'alarm_trigger_id', $value->id);
				//print_r($value); exit;	
				
		?>
		<tr>
			<td>
        <?php if($chkClosure) {
            $audit_data = $this->Sitefunction->fetchData("form_via_form_main_audits",array("alarm_notification_id"=>$value->id,"alarm_type"=>"alarm_audit"),"fvf_main_audit_id")[0] ?? "";
            $value->fvf_main_audit_id = $audit_data->fvf_main_audit_id ?? "";
          ?>
            <?php if($value->fvf_main_audit_id):?>
              <a href="<?=site_url();?>admin/web/formviaform/main/auditedform/detail/<?=$value->fvf_main_audit_id;?>?alarm_id=<?=$value->alarm_id?>" class="btn action_btn">
                <i class="fa fa-eye" style="color: <?= ($chkClosure->closure_by) ? 'limegreen' : '#000'?>" title="View"></i>
              </a>
            <?php else:?>
              <a class="btn action_btn">
                <i class="fa fa-eye" style="color: <?= ($chkClosure->closure_by) ? 'limegreen' : '#000'?>" title="View" <?php if($chkClosure->closure_by):?>data-toggle="modal" data-target="#alarmClosureViewModal<?=$value->id?>"<?php endif;?> ></i>
              </a>
            <?php endif;?>
            <div class="modal fade" id="alarmClosureViewModal<?=$value->id?>" tabindex="-1" role="dialog" aria-hidden="true" data-rel="<?=$value->id?>">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">
                    Alarm Closure
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">
                      &times;
                      </span>
                    </button>
                  </div>

                  <div class="modal-body">
                    <div class="addLimitDiv">
                      <div class="row col-md-12">
                        <div class="form-group col-md-12">
                          <label for="min" class="form-label">
                            Remark
                          </label>
                          <textarea name="remark" class="form-control" rows="3"><?= $chkClosure->remark?></textarea>
                        </div>
                        <div class="form-group col-md-6">
                          <label for="max" class="form-label">
                            Date
                          </label>
                          <!-- <input type="date" name="date" class="form-control" placeholder="Enter Date" value="<?= $chkClosure->date?>" /> -->
                          <div class='input-group date' id='datefilternew'>
                              <input type='text' class="form-control m-input" name="date" id="formdate" value="<?=(!empty($chkClosure->date) ? date('d-m-Y',strtotime($chkClosure->date)) : date('d-m-Y'));?>" readonly  placeholder="DD-MM-YYYY"/>
                              <span class="input-group-addon">
                                <i class="la la-calendar"></i>
                              </span>
                            </div>
                        </div>
                        < class="form-group col-md-12">
                          <label for="control-limit-3" class="form-label">
                            Upload Image
                          </label>
                          <a href="<?= site_url(); ?>uploads/alarmClosure/<?= $chkClosure->image ?>" target="_blank" rel="noopener">
                            <img src="<?=site_url();?>uploads/alarmClosure/<?= $chkClosure->image?>" alt="" style="object-fit: contain; width: 150px; margin-top: 10px;" />
                          </a>
                        </div>
                                  </div>
                    </div>
                  </div>
                  <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                          </div>
                </div>
              </div>
            </div>
          <?php }?>
      </td>
			<td><?=$value->alarm_name;?></td>
			<td><?=$value->tag_type;?></td>
			<td><?=$value->tag_value;?></td>
			<td><?=strtoupper($value->parameter_name);?></td>
			
			<td><?=$value->user_name;?></td>
			<!--<td><?=$value->email;?></td>-->
			<td><?=$value->created_at;?></td>
			<!--<td><?=$value->title;?></td>-->
			<td><?=$value->description;?></td>
			<td><?php if(!$chkClosure) {?><input type="checkbox" name="alarmCheckbox" value="<?=$value->id?>"><?php }?></td>
      <td><?php 
        if(!$chkClosure) {?>

          <!-- Alarm Closure -->
                  
          <?php if($value->closure_form_id):
            set_audit_previous_url_cookie(current_url().'?'.$_SERVER['QUERY_STRING']);
            ?>
            <a href="<?=site_url();?>admin/web/formviaform/main/formfields/<?=$value->closure_form_id;?>?closure_module_id=<?=$value->closure_module_id;?>&alarm_notification_id=<?=$value->id;?>&alarm_type=alarm_audit&alarm_id=<?=$alarm_id;?>" class="btn btn-primary">Alarm Closure</a>
          <?php else: ?>
            <button type="button" name="alarmClosure" class="btn btn-blueButton" data-toggle="modal" data-target="#alarmClosureModal<?=$value->id?>">Alarm Closure</button>
          <?php endif;?>  

          <!-- end Alarm -->

        <!-- <button type="button" name="alarmClosure" class="btn btn-blueButton" data-toggle="modal" data-target="#alarmClosureModal<?=$value->id?>">Alarm Closure</button> -->
        <div class="modal fade" id="alarmClosureModal<?=$value->id?>" tabindex="-1" role="dialog" aria-hidden="true" data-rel="<?=$value->id?>">
          <div class="modal-dialog">
            <div class="modal-content">
              <form method="post" action="<?=site_url();?>admin/alarms/alarm/AlarmController/alarmClosure" enctype="multipart/form-data" >

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                
                <div class="modal-header">
                  <h5 class="modal-title">
                  Alarm Closure
                  </h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                    &times;
                    </span>
                  </button>
                </div>
              
              
                <input type="hidden" name="id" value="<?=$value->id;?>" />
                <div class="modal-body">
                  <div class="addLimitDiv">
                    <div class="row col-md-12">
                      <div class="form-group col-md-12">
                        <label for="min" class="form-label">
                          Remark
                        </label>
                        <textarea name="remark" class="form-control" required="" rows="3"></textarea>
                      </div>
                      <div class="form-group col-md-6">
                        <label for="max" class="form-label">
                          Date
                        </label>
                        <!-- <input type="date" name="date" class="form-control" placeholder="Enter Date" value="" required="" /> -->
                        <div class='input-group date' id='datefilternew1'>
                          <input type='text' class="form-control m-input" name="date" id="formdate" value="<?=(date('d-m-Y'));?>" readonly  placeholder="DD-MM-YYYY"/>
                          <span class="input-group-addon">
                            <i class="la la-calendar"></i>
                          </span>
                        </div>
                      </div>
                      <div class="form-group col-md-12">
                        <label for="control-limit-3" class="form-label">
                          Upload Image
                        </label>
                        <input type="file" accept="image/*" name="alarmClosureImage" class="form-control" onchange="readImageUpload(this);" />
                        <img id="imagepreview" src="" alt="" />
                      </div>
                                </div>
                  </div>
                </div>
                <div class="modal-footer">
                    <button type="Submit" class="btn btn-success">Submit</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
              </form>
            </div>
          </div>
        </div>  
        <?php }?>
      </td>
		</tr>
		<?php
				}
			}
		?>
	</tbody>
</table>
<?php $this->load->view("layout/DatatableJsCss");?>

<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/modernizr.custom.js"></script>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/cbpFWTabs.js"></script>
<script type="text/javascript">
  $('#sample_1').dataTable({
    dom: 'Bfrtip',
    order: [],
    "drawCallback": function( settings ) {
          $(".user_status_change").bootstrapSwitch();
      },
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
      }
    ]
  });
  $(document).on('click', '.resetFilter', function(){
	 
      $('#sample_1').DataTable().destroy();
      $("#sample_1").DataTable({
          dom: 'Bfrtip',
      order: [],
      "drawCallback": function( settings ) {
            $(".user_status_change").bootstrapSwitch();
        },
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
        }
      ]
      });
    });
	
  $('#datefilternew1').datepicker({
      format: 'dd-mm-yyyy',
      todayBtn: "linked",
      clearBtn: true,
        todayHighlight: true,
        orientation: "bottom left",
        templates: {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
    });

  $('#datefilternew').datepicker({
      format: 'dd-mm-yyyy',
      todayBtn: "linked",
      clearBtn: true,
        todayHighlight: true,
        orientation: "bottom left",
        templates: {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
    });

	
</script>