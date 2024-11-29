<?php $this->load->view("layout/header");
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.2/css/buttons.dataTables.min.css">

<div class="m-content">
   <div class="row">
      <div class="col-md-12">
         <style type="text/css">
            .AuditView{
               background: white;
               padding: 16px;
               border-radius: 14px;
               margin-bottom: 15px;
               border-radius: 0;
            }
            .AuditView > strong{
               text-align: center;font-size: 15px;
            }
         </style>
      </div>
   </div>
  	<!-- end  -->

   <style type="text/css">
      .countBox {
          height: 125px;
          padding: 20px;
          border-radius: 10px;
      }
      .text-right > span{
         color: #fff;
         font-size: 16px;
         display: block;
         height: 45px;
      }
   </style>
   <div class="m-portlet m-portlet--mobile" style="margin-top: 20px;">
      <div class="m-portlet__head">
         <div class="m-portlet__head-caption">
            <div class="m-portlet__head-title">
               <span class="m-portlet__head-icon m--hide">
               <i class="la la-gear"></i>
               </span>
               <h3 class="m-portlet__head-text">
                  Audit List
               </h3>
            </div>
         </div>
      </div>
      <div class="m-portlet__body">
         <table class="table table-striped table-bordered table-hover" id="" style="width:30%">
            <thead>
               <tr>
                  <th colspan="2">Sorting Panel
                     <button class="btn default sorting_btn_table_notokaudit" style="float: right;line-height: 17px;">Apply</button>
                  </th>
               </tr>
            </thead>
            <tr>
               <td>From Date:</td>
               <td>
                  <div class="form-group">
                     <div class="col-md-12">
                        <input class="form-control form-control-inline datepicker" size="16" type="text" id="datepicker_fromdate" name="fromdate" placeholder="Date" required="required" value="<?=$fromdate;?>" />
                     </div>
                  </div>
               </td>
            </tr>
            <tr>
               <td>To Date:</td>
               <td>
                  <div class="form-group">
                     <div class="col-md-12">
                        <input class="form-control form-control-inline date-picker" size="16" type="text" id="datepicker_todate" name="todate" placeholder="Date" required="required" value="<?=$todate;?>" />
                     </div>
                  </div>
               </td>
            </tr>
            <tbody></tbody>
         </table>
         <div id="filter_div">
            <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
            <table class="table table-striped table-bordered table-hover" id="sample_1" style="width: 100%;">
               <thead>
                  <tr>
                     <th>Audit date</th>
                     <th>Auditor Name</th>
                     <th>Section Name</th>
                     <th>Location Name</th>
                     <th>Checksheet</th>
                     <th>Task Completion Date</th>
                     <th>Task Status</th>
                     <th>Approve Status</th>
                     <th>Approve Date</th>
                  </tr>
               </thead>
               <tbody>
                  <?php if($audit_notok_list !='' ){ foreach ($audit_notok_list as $key=>$value) { 
                     ?>
                  <tr>
                     <td>
                        <?=date( "d/m/Y",strtotime($value->created_at));?>
                     </td>
                     
                     <td>
                        <?=$value->firstname." ".$value->lastname;?>
                     </td>
                     <td>
                        <?=$value->section_name;?>
                     </td>
                     <td>
                        <?=$value->location_name;?>
                     </td>
                     <td>
                        <?=$value->checksheet_name;?>
                     </td>
                     <td>
                        <?=$value->task_completion_date !='0000-00-00' ? $value->task_completion_date : "";?>
                     </td>
                     <td>
                        <?=$value->task_status_display;?>
                     </td>
                     <td>
                        <?=$value->approve_status_display;?>
                     </td>
                     <td>
                        <?=$value->approve_date;?>
                     </td>
                  </tr>
                  <?php } } ?>
               </tbody>
            </table>
         </div>
         <!--end: Datatable -->
      </div>
   </div>
</div>
<?php $this->load->view("layout/footer");?>

<!-- datatable export -->
<script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js "></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js "></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.html5.min.js"></script>

<!-- datatable old required js -->
<script type="text/javascript" src="<?=site_url();?>assets/demo/demo3/custom/components/datatables_4/extensions/TableTools/js/dataTables.tableTools.min.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/demo/demo3/custom/components/datatables_4/extensions/ColReorder/js/dataTables.colReorder.min.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/demo/demo3/custom/components/datatables_4/extensions/Scroller/js/dataTables.scroller.min.js"></script>
<script type="text/javascript" src="<?=site_url();?>assets/demo/demo3/custom/components/datatables_4/plugins/bootstrap/dataTables.bootstrap.js"></script>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<!--  end  -->
<script type="text/javascript">
   $('#sample_1').dataTable( {
      order: [],
      dom: 'lBfrtip',
      "scrollX": true,
      buttons: [
         {
            extend: 'excel',
            text: 'Export to excel',
            key: {
                key: 'p',
                altkey: true
            }
         }
      ]
   } );
   
   $(document).on('click', '.resetFilter', function(){
      $('#sample_1').DataTable().destroy();

      $("#sample_1").DataTable({
            order: [],
            dom: 'lBfrtip',
            "scrollX": true,
            buttons: [
               {
                  extend: 'excel',
                  text: 'Export to excel',
                  key: {
                      key: 'p',
                      altkey: true
                  }
               }
            ]
         });
    });
</script>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-datepicker.js" type="text/javascript"></script>

<script type="text/javascript">
    $('#datepicker_fromdate').datepicker();
    $('#datepicker_todate').datepicker();
</script>

<script type="text/javascript">
   $('.sorting_btn_table_notokaudit').on('click',function(e){
       e.preventDefault();
       var fromdate = jQuery('input[name=fromdate').val();
       var todate = jQuery('input[name=todate]').val();
       if(fromdate !='' && todate !='')
       {
         $.ajax({
            type: 'GET',
            url: site_url+"admin/audit/AuditDatabaseController/audit_Report_Filter",
            data : {fromdate:fromdate,todate:todate},
            success: function (data)
            {
               $("#filter_div").html(data);
            }
         });
      }
      else{
           alert("Please Select Date");
      }
   });    
</script>

