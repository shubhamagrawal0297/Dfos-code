<?php $this->load->view("layout/header");
$dylabels = $this->Sitefunction->getDynamicLables();
 ?>
<style type="text/css">
   ._table th, ._table td{
   padding: 0px !important;
   }
   .m-section__content {
   width: 120px;
   height: 120px;
   text-align: center;
   }
   .m-section__content div{ width: 100px; height: 100px; }
   .m-section__content div img{ width: 60px; height: 60px; vertical-align: middle; margin-top: 25px;}
   .elementIcon{ width: 40px; cursor: pointer; }
   .modal {
   display: none; 
   position: fixed;
   z-index: 1;
   left: 0;
   top: 0;
   width: 100%;
   height: 100%;
   overflow: auto; 
   background-color: rgb(0,0,0);
   background-color: rgba(0,0,0,0.4); 
   }
   .modal-content {
   background-color: #fefefe;
   margin: 15% auto;
   padding: 20px;
   border: 1px solid #888;
   width: 30%;
   margin-left: 40%;
   }
   .close {
   color: #aaa;
   float: right;
   font-size: 28px;
   font-weight: bold;
   }
   .close:hover,
   .close:focus {
   color: black;
   text-decoration: none;
   cursor: pointer;
   }
   #error_messages{
   color: red;
   font-size: 16px;
   margin-bottom: 15px;
   }
   .fade{
   opacity: inherit !important;
   }
   #obj_data{
   padding: 18px;
   background-color: #A0D0EA;
   border: 1px solid #A0D0EA;
   border-radius: 35px;
   }
   .dragDiv{
   border: 1px solid #E9EAEE;
   box-shadow: 3px 3px rgba(69, 65, 78, 0.1);   
   }
</style>
<div class="m-content">
   	<div class="row">
      <div class="col-md-12  col-sm-12">
         <div class="m-portlet m-portlet--tab">
            <div class="m-portlet__head" style="display: none;">
               <div class="m-portlet__head-caption">
                  <div class="m-portlet__head-title">
                     <span class="m-portlet__head-icon m--hide">
                     <i class="la la-gear"></i>
                     </span>
                     <h3 class="m-portlet__head-text">
                        Alarm Flow
                     </h3>
                  </div>
               </div>
            </div>
            <?php $this->load->view("layout/flash_messages"); ?>
            
            <?php
               $objectArr = array('drag1'=>'alarm.png', 'drag2'=>'users.png', 'drag3'=>'resource.png');
            ?>
            <div class="m-portlet__body">
               <div class="row">
                  <div class="col-md-12  col-sm-12">
                     <div class="object" id="obj_data">
                        <img src="<?= site_url();?>assets/image_used/alarm.png" id="drag1" data-id="drag1" draggable="true" ondragstart="drag(event)" class="elementIcon" />&nbsp; | &nbsp;
                        <img src="<?= site_url();?>assets/image_used/users.png" id="drag2" data-id="drag2" draggable="false" ondragstart="drag(event)" class="elementIcon" />&nbsp; | &nbsp;
                        <img src="<?= site_url();?>assets/image_used/resource.png" id="drag3" data-id="drag3" draggable="false" ondragstart="drag(event)" class="elementIcon" />&nbsp;
                     </div>
                  </div>
               </div>
               <hr/>
               <div id="error_messages"></div>
               <div class="table-responsive">
                  <form id="createFlow" action="<?= site_url()?>admin/alarm/create/gui/store" method="post" />

                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    
                    <input type="hidden" name="alarm_workflow_thumb" id="alarm_workflow_thumb" value="">

					<?php 
					if($module_flow){
						$element = json_decode($module_flow[0]->flow_data);
						foreach ($element as $key => $value) {
							$exp = explode('__seperator__', $value);
							$ele[$exp[0]] = $exp[1];

							echo '<input type="hidden" name="object[]" value="'.$exp[0].'__seperator__'.$exp[1].'" />';
						}
						echo '<input type="hidden" name="alarm_id" value="'.$alarm_id.'">';
					}
					?>
                    <input type="hidden" name="alarm_name" value="<?= $alarmdata ? $alarmdata->alarm_name : "";?>">
                    <input type="hidden" name="module_id" value="<?= $module_id?>">
                    <input type="hidden" name="module_flow_id" value="<?= ($module_flow) ? $module_flow[0]->module_flow_id : '';?>">
                    <input type="hidden" name="alarm_users[]" id="users" value="<?=(!empty($alarmdata->alarm_users) ? $alarmdata->alarm_users : '');?>">
                    <input type="hidden" name="resource_id" id="location_id_input" value="<?=$alarmdata ? $alarmdata->resource_id : "";?>">

                    <input type="hidden" name="parameter_id" id="parameter_id_input" value="<?=$alarmdata ? $alarmdata->parameter_id : "";?>">
                    
                    <input type="submit" name="submit" value="Commit" class="btn btn-primary" />

                  </form>
                  <br>
                  <table class="_table" id="dragTable" cellpadding="0" cellspacing="0">
                     <?php for ($j = 1; $j <= 10; $j++) : ?>
                     <tr class="disabled">
                        <?php for ($i = 1; $i <= 10; $i++) : 
                           $div = $j.'_'.$i;
                           $objectName = $ele[$div];?>
                        <td  >
                           <div class="m-section__content" id="master_content" >
                              <a href="javascrip:void(0)" data-container="body" data-toggle="m-popover" data-placement="right" class="<?= ($objectName == 'drag1') ? 'AlarmPopup' : ($objectName == 'drag2' ? 'AlarmUserPopup' : ($objectName == 'drag3' ? 'ResourcePopup' : ''));?>">
                                 <div id="<?=$j.'_'.$i?>"  class="dragDiv" ondrop="drop(event,this.id,<?=$j;?>,<?=$i;?>)" ondragover="allowDrop(event)">
                                    <?php 
                                       if($module_flow){
                                         if($ele[$div]){?>
                                    <img src="<?= site_url();?>assets/image_used/<?=$objectArr[$objectName]?>" id="<?=$div?>__seperator__<?=$objectName?>" class="elementIcon" />
                                    <?php
                                       }
                                    }
                                    ?>
                                 </div>
                              </a>
                           </div>
                        </td>
                        <?php endfor; ?>
                     </tr>
                     <?php endfor; ?>
                  </table>
               </div>
            </div>
         </div>
      </div>
   	</div>

   	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
			<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
				<thead>
					<tr>
						<th style="width: 20%;">Controls</th>
						<th>Mapping</th>
						<th>Workflow thumb</th>
						<th>Alarm Name</th>
						<th>Parameter</th>
						<th>Parameter Type</th>
						<th><?=$dylabels->resource_label;?></th>
						<th>Users</th>
						<th>Created</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if($alarm_list){
							foreach ($alarm_list as $key => $value) {
					?>
					<tr>
						<td style="width: 20%;">
							<a class="btn action_btn" href="<?=site_url();?>admin/alarm/create/gui?alarm_id=<?=$value->alarm_id;?>&module_flow_id=<?=$value->module_flow_id;?>"><i class="flaticon-edit-1 editIcon" title="Edit"></i></a>
							<a class="btn action_btn" href="<?=site_url();?>admin/alarm/delete/<?=$value->alarm_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon" title="Delete"></i></a>
						</td>
						<td style="text-align: center;">
							<?php
								if($value->parameter_type == 'boolean'){ ?>
									<a href="<?=site_url();?>admin/booleanList/<?=$value->parameter_id;?>"><i class="fa fa-exchange" style="color:#000"></i></a>
								<?php }else if($value->parameter_type == 'counter') { ?>
									<a href="<?=site_url();?>admin/counterList/<?=$value->parameter_id;?>" ><i class="fa fa-calculator" style="color:#000"></i></a>
							<?php }else if($value->parameter_type == 'analog'){ ?>
									<a href="<?=site_url();?>admin/temperatureList/<?=$value->parameter_id;?>"><i class="fa fa-clock-o" style="color:#000"></i></a>
							<?php } ?>
                        </td>
                        <td>
                          <?php if($value->alarm_workflow_thumb):?>
                            <a href="<?=site_url();?>uploads/alarms/gui/<?=$value->alarm_workflow_thumb;?>" target="_blank"><img src="<?=site_url();?>uploads/alarms/gui/<?=$value->alarm_workflow_thumb;?>" style="width: 50px;height: 50px;border: 1px solid black;"></a>
                            <?php endif;?>
                        </td>
						<td><?=$value->alarm_name;?></td>
						<td><?=$value->parameter_name;?></td>
						<td><?=strtoupper($value->parameter_type);?></td>
						<td><?=$value->resource_name;?></td>
						<td><?=$value->user_name;?></td>
						<td><?=$value->created_at;?></td>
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

<div id="alarmModel" class="modal">
   <div class="modal-content">
      <span class="close">&times;</span>
      <hr/>
      <div class="">
        <label class="form-label">Alarm Name</label>
        <input type="text" name="alarm_name_popup" value="<?=$alarmdata ? $alarmdata->alarm_name : ""?>" class="form-control" />
        <input type="button" name="btn" value="Add" class="btn btn-primary addAlarm" style="margin-top: 15px;" />
      </div>
   </div>
</div>

<div id="users_model" class="modal">
   	<div class="modal-content">
      <span class="close">&times;</span>
      <hr/>
      <div class="model-body">
        <div class="form-group m-form__group">
        	<label class="form-label">User</label>
            <select class="form-control m-select2" id="alarm_users" name="alarm_users[]" multiple style="width: 100%;" >
               	<option value="">---Select User---</option>
               	<?php
                  	foreach ($user_list as $key => $value) {
						if($alarmdata && $alarmdata->alarm_users && in_array($value->user_id, explode(',', $alarmdata->alarm_users))) {
							$selected = "selected";
						}else{
							$selected = "";
						}
                ?>
               	<option value="<?=$value->user_id;?>" <?=$selected;?>><?=$value->name;?></option>
               	<?php } ?>
            </select>
        </div>
        <input type="button" name="btn" value="Add" class="btn btn-primary addUser" style="margin-top: 15px;" />
      </div>
   </div>
</div>

<div id="resource_model" class="modal">
	<div class="modal-content">
      <span class="close">&times;</span>
      <hr/>
      <div class="model-body">
        <div class="form-group m-form__group">
        	<label class="form-label"><?=$dylabels->resource_label;?></label>
			<select class="form-control m-select2" id="location_id" name="resource_id" required style="width: 100%;" >
				<option value="">---Select <?=$dylabels->resource_label;?>---</option>
				<?php
					foreach ($resource_list as $key => $value) {
				?>
					<option value="<?=$value->location_id;?>" <?=$alarmdata && $alarmdata->resource_id == $value->location_id ? "selected" : "";?>><?=$value->location_name;?></option>
				<?php
					}
				?>
			</select>
        </div>
        <div class="form-group m-form__group">
        	<label class="form-label">Parameter</label>
			<select class="form-control m-select2" id="parameter_id" name="parameter_id" required="" style="width: 100%;" >
				<option value="">---Select Parameter---</option>
			</select>
        </div>
        <input type="button" name="btn" value="Add" class="btn btn-primary addResource" style="margin-top: 15px;" />
      </div>
   	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<style type="text/css">
   #sample_1 tbody td {
   max-width: 400px;
   white-space: nowrap;
   }
</style>
<script type="text/javascript">
   $('#sample_1').dataTable({
       dom: 'Bfrtip',
       order: [],
       buttons: [
           {extend: 'excel', text: 'Export to Excel'}	//'excel'
       ],
       "drawCallback": function( settings ) {
        $(".checksheet_status_change").bootstrapSwitch();
    },
       aoColumnDefs: [
           {
               bSortable: false,
               aTargets: [ 0 ]
           }
       ]
   });
   $(document).on('click', '.resetFilter', function(){
   	$('#sample_1').DataTable().destroy();
   
   	$("#sample_1").DataTable({
      	dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        "drawCallback": function( settings ) {
         $(".checksheet_status_change").bootstrapSwitch();
     },
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ 0 ]
            }
        ]
    });
   });
</script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
  	var resource_label = "<?=$dylabels->resource_label;?>";
  	$('#alarm_users').select2({
		placeholder:"Select User"
  	});
  	$('#parameter_id').select2({
		placeholder:"Select Paramter"
  	});
  	$('#location_id').select2({
		placeholder:"Select "+resource_label
 	});
</script>

<script type="text/javascript">
	
	var parameter_id = "<?=$alarmdata ? $alarmdata->parameter_id : '';?>";
	$("#location_id").on("change",function(e){
		var resource_id = $(this).val();
		if(resource_id){
			getParameterList(resource_id);
		}
	}).trigger("change");
   
   function getParameterList(resource_id)
   {
   	$.ajax({
   	    url : site_url+"admin/alarms/alarm/AlarmController/getParametersFromResource",
   	    type : 'GET',
   	    timeout: 20000,
   	    cache: false,
   	    data : {resource_id:resource_id},
   	    success : function(data) { 
   	    	$('#parameter_id').find('option').remove(); 
   	        if(data){
   	        	var data = JSON.parse(data);
   	        	$.each(data, function(key, value) {   
   				     $('#parameter_id').append($("<option></option>").attr("value",value.tag_id).text(value.tag_type));
   				});
   				/* edit code */
   	        	if(typeof parameter_id !='undefined'){
   					$('#parameter_id option[value="'+parameter_id+'"]').attr("selected","selected");
   				}
   				/* end */
   	        }
   	    },
   	    error : function(request,error){
   	        $("#loading_ajax").hide();
   	        return;
   	    }
   	});
   }
</script>
<script type="text/javascript">
   var ids = [];
   var dataIds = [];
   
   function allowDrop(ev) {
   	ev.preventDefault();
   }
   
   function drag(ev) {
   	ev.dataTransfer.setData("text", ev.target.id);
   }
   
    	function drop(ev,id,j=0,ij=0) {
      
       var id_dta=ev.dataTransfer.getData("text");
       
       if(id_dta == 'drag1'){
           dataIds.push(id);
           if(id != dataIds[0]){
               return false;
           }
       }else if(id_dta == 'drag2'){
           if(id != dataIds[1]){
               return false;
           }
       }else if(id_dta == 'drag3'){
           if(dataIds[2] == id){dataIds[5] = ''; }
           if(dataIds[3] == id){dataIds[4] = ''; }
           if(id != dataIds[2] && id != dataIds[3]){
               return false;
           }
       }else if(id_dta == 'drag4'){
           if(id != dataIds[4] && id != dataIds[5]){
               return false;
           }
       }
       ids.push(id);
       ev.preventDefault();
       var data=ev.dataTransfer.getData("text");
       var nodeCopy = document.getElementById(data).cloneNode(true);
       nodeCopy.id = id+'__seperator__'+data; /* We cannot use the same ID */
       ev.target.appendChild(nodeCopy);
   
       if(data == 'drag1'){
   
           $("div#"+id).removeAttr("ondrop");
           $("div#"+id).removeAttr("ondragover");
           
           $('#'+id).parent().addClass('AlarmPopup');
           
           j = j + 1;
           var div_id = j+"_"+ij;
           
           var g = j - 2;
           var i_g = ij;
           var div_2 = g+"_"+i_g;
   
           i_g = i_g + 1;
           var div_3 = g+"_"+(i_g++);
           g = g + 1;
           var div_4 = g+"_"+i_g; 
           var div_5 = g+"_"+(--i_g);
   
           
           dataIds.push(div_id);
           dataIds.push(div_2);
           dataIds.push(div_5); 
           dataIds.push(div_3);
           dataIds.push(div_4); 
   
           $('div.dragDiv').css('background-color','#f2f3f8');
           for (var p = 1; p <= 10; p++) {
               for (var q = 1; q <= 10; q++) {
                   var new_ids = p+'_'+q;
                   if(new_ids != div_id && new_ids != div_2 && new_ids != div_3 && new_ids != div_4 && new_ids != div_5){
                       $("div#"+new_ids).removeAttr("ondrop");
                       $("div#"+new_ids).removeAttr("ondragover");
                   }else{
   
                   }
   
               }
           }
   
           for (var i = 0; i < ids.length; i++) {
               $('div#'+ids[i]).css('background-color','#ffffff');
           }
   
           $('div#'+div_id).css('background-color','#ffffff');
           $('div#'+div_id).removeAttr('disabled');
           $("#drag2").attr('draggable','true');
           $("#drag1").attr('draggable','false');
           $("#drag3").attr('draggable','false');
           $("#drag4").attr('draggable','false');
       }else if(data == 'drag2'){
           $('#'+id).parent().addClass('AlarmUserPopup');
           $("div#"+id).removeAttr("ondrop");
           $("div#"+id).removeAttr("ondragover");
           var g = j - 2;
           var i_g = ij;
           j = j - 1;
           ij++;
           var div_id = "#"+j+"_"+ij;
           var div_id_ = "#"+g+"_"+i_g;
           $('div.dragDiv').css('background-color','#f2f3f8');
           for (var i = 0; i < ids.length; i++) {
               $('div#'+ids[i]).css('background-color','#ffffff');
           }       
           $('div'+div_id).css('background-color','#ffffff');
           $('div'+div_id_).css('background-color','#ffffff');
           $("#drag3").attr('draggable','true');   
           $("#drag1").attr('draggable','false');
           $("#drag2").attr('draggable','false');
           $("#drag4").attr('draggable','false');
       }else if(data == 'drag3'){
       	   $('#'+id).parent().addClass('ResourcePopup');
           $("div#"+id).removeAttr("ondrop");
           $("div#"+id).removeAttr("ondragover");
           ij = ij + 1;
           var div_id = "#"+j+"_"+ij;
           $('div.dragDiv').css('background-color','#f2f3f8');
           for (var i = 0; i < ids.length; i++) {
               $('div#'+ids[i]).css('background-color','#ffffff');
           }
           $('div'+div_id).css('background-color','#ffffff');
   
   
           $("#drag4").attr('draggable','true');
           $("#drag1").attr('draggable','false');
           $("#drag2").attr('draggable','false');
           $("#drag3").attr('draggable','false');
   
       }else if(data == 'drag4'){
         $('#'+id).parent().addClass('CheckSheetApprovedPopup');
           $("div#"+id).removeAttr("ondrop");
           $("div#"+id).removeAttr("ondragover");
           for (var i = 0; i < ids.length; i++) {
               $('div#'+ids[i]).css('background-color','#ffffff');
           }
           $("#drag1").attr('draggable','true');
           $("#drag2").attr('draggable','false');
           $("#drag3").attr('draggable','false');
           $("#drag4").attr('draggable','false');
       }
   
   
       $('#'+id).find('img').removeAttr('draggable');
       $('#'+id).find('img').removeAttr('ondragstart');
       
       $('#createFlow').prepend('<input type="hidden" name="object[]" value="'+id+'__seperator__'+data+'" />');
    	}
   
	$(document).on('click', '.AlarmPopup', function(){
		$('#alarmModel').show();
	});

	$(document).on('click','.AlarmUserPopup',function(){
		$('#users_model').show();
	});

	$(document).on('click','.ResourcePopup',function(){
		$('#resource_model').show();
	});

	$(document).on('click','.CheckSheetApprovedPopup',function(){
		$("#ApproversModal").show();
	});
   
	$(document).on('click', '.close', function(){
		$('#alarmModel').hide();
		$('#users_model').hide();
		$("#resource_model").hide();
	});
   	
	$(document).on('click', '.addAlarm', function(){
		var alarm_name = $('[name="alarm_name_popup"]').val();
		$('[name="alarm_name"]').val(alarm_name);
		$('#alarmModel').hide();
	});
	$(document).on('click', '.addUser',function(){
		var alarm_users = $("#alarm_users").val();
		$('[name="alarm_users[]"]').val(alarm_users);
		$('#users_model').hide();
	});
	$(document).on('click', '.addResource',function(){
		
		var location_id = $("#location_id").val();
		$('[name="resource_id"]').val(location_id);

		var parameter_id = $("#parameter_id").val();
		$('[name="parameter_id"]').val(parameter_id);

		if(location_id && parameter_id){
			$('#resource_model').hide();
		}else{
			alert("Please select all fields");
		}

	});
</script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.js"></script>
<script type="text/javascript">
   $("form").on('submit', function(e) {
       	e.preventDefault(); // prevent form submission
       	console.log('Submit Prevented...');
       	if($("#users").val() == ''){
         	$("#error_messages").text("Users field is required!");
         	e.preventDefault();
         	return false;
       	}
       	if($("#parameter_id_input").val() == ''){
         	$("#error_messages").text("Parameter field is required!");
         	e.preventDefault();
         	return false;
       	}
       // do stuf, i.e.
       html2canvas($('#dragTable'), {
           onrendered : function(canvas) {
               var img = canvas.toDataURL("image/png");
               $('#alarm_workflow_thumb').val(img);
               $("#error_messages").text("");
               var formdata = $('form').serialize();

               var csrf_token = '<?=$this->security->get_csrf_hash();?>';
               formdata += '&csrf_token='+csrf_token;
               
               var url = $("#createFlow").attr("action");
               $.ajax({
                   type : 'post',
                   url  : 	url,
                   data : formdata,
                   success : function(data){
                       window.location.href = data;
                   }
               });
           }
       });
   });
</script>