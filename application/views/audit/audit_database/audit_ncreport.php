<?php $this->load->view("layout/header");
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/externaljscss/datatable/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="<?= site_url(); ?>assets/externaljscss/datatable/buttons.dataTables.min.css">
<link rel="stylesheet" href="<?=site_url();?>assets/css/multiselect.css">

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
            
            .Pending{
               color: orange;
            }
            .Approved{
               color:green;
            }
            .Rejected{
               color:red;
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
                  Audit NCs List
               </h3>
            </div>
         </div>
      </div>
      <div class="m-portlet__body">
        <div class="row col-md-12" style="margin-top: 20px;">
          <div class="col-md-6">
            <table class="table table-striped table-bordered table-hover" id="" style="width:100%">
            <thead>
               <tr>
                  <th colspan="4">Sorting Panel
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
                        <input class="form-control form-control-inline datepicker" size="16" type="text" id="datepicker_todate" name="todate" placeholder="Date" required="required" value="<?=$todate;?>" />
                     </div>
                  </div>
               </td>
            </tr>
            <tbody></tbody>
         </table>
         </div>
         <div class="col-md-6">
            <form class="m-form m-form--fit m-form--label-align-right" method="post" id="emailSendForm"  enctype="multipart/form-data" novalidate>
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <div class="col-md-12">
                    <div class="form-group m-form__group" id="selectUserDiv">
                      <label for="example-text-input" class="form-label">
                        User (To Send Mail)
                      </label>
                      <select class="form-control m-select2" id="userlist" name="email[]" multiple required>
                        <?php
                          foreach ($user_list as $key => $value) {
                        ?>
                          <option value="<?=$value->email;?>"><?=$value->firstname." ".$value->lastname;?></option>
                        <?php 
                          } 
                        ?>
                      </select>
                    </div>
                </div>
                <div class="col-md-12" style="margin-top: 10px;">
                    <div class="form-group m-form__group row">
                        <button type="Submit" class="btn btn-success">
                            Submit
                        </button>
                    </div>
                </div>
            </form>
         </div>
         </div>
         <?php $this->load->view("layout/flash_messages"); ?>
         <div id="filter_div">
            <?php 
              $argar = array("audit_notok_list"=>$audit_notok_list,"user_list"=>$user_list);
              $this->load->view("audit/audit_database/audit_ncreport_filter",$argar);
            ?>
         </div>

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
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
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
              {extend: 'excel', text: 'Export to Excel'}  //'excel'
          ],
          aoColumnDefs: [
              {
                  bSortable: false,
                  aTargets: [ 0 ]
              }
          ]
        });
    });
</script>
<?php
  $passarg = array("load_type"=>"script","resource_field"=>4,"checksheet_field"=>2);
  $this->load->view("layout/table_dropdown_filter",$passarg);
?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/bootstrap-datepicker.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/js/multiselect.js" type="text/javascript"></script>

<script type="text/javascript">
    $('#userlist').multiselect({
        columns: 1,
        placeholder: 'Select User',
        search: true,
        searchOptions: {
            'default': 'Search User'
        },
        selectAll: true,
    }); 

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
                url: site_url+"admin/audit/AuditDatabaseController/audit_NCReport_Filter",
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

   $("form#emailSendForm").on("submit", function (e) {
      e.preventDefault();
      
      if($('#userlist').val() != ''){
        var csrf_token = '<?=$this->security->get_csrf_hash();?>';
        var data_send = $("#emailSendForm").serialize();
        data_send += '&csrf_token='+csrf_token;
        $.ajax({
              type: 'POST',
              url: site_url+"admin/audit/webaudit/AuditReportController/SendNCAuditReport",
              data : data_send,
              success: function ()
              {
                $('#userlist').prop('selected', false);
                $('#userlist').val('');
                $('#selectUserDiv ul li').removeClass('selected');
                $('input[type="checkbox"]').prop('checked', false);
                $('#selectUserDiv').find('.ms-options-wrap > button > span').html('Select User');
                  alert('Email sent successfully!');
                  location.reload();
              }
           });
      }else{
        alert('Please select user!');
      }
      
   });     
</script>

