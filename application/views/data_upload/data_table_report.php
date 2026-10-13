<?php $this->load->view("layout/header");?>
<link rel="stylesheet" href="<?=site_url();?>assets/css/email/email.multiple.css">
<link rel="stylesheet" href="<?=site_url();?>assets/css/multiselect.css">
<div class="m-content">
    
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title" style="width: 100%;">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Report
                            </h3>
                            <div style="text-align: right;margin: 10px;">
                                <a class="btn btn-secondary" href="">Back</a>
                            </div>
                        </div>
                    </div> 
                </div>
            </div>
        </div>
    </div>
    
    <div class="m-portlet m-portlet--mobile">
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__body">    
            <form class="m-form m-form--fit m-form--label-align-right" method="post" id="emailSendForm" enctype="multipart/form-data" novalidate>

              <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

              <div class="row col-md-12" style="margin-bottom: 25px;">
                <div class="col-md-9">
                    <div class="form-group m-form__group" id="selectUserDiv">
                      <label for="example-text-input" class="form-label">
                        User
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
                <div class="col-md-3" style="margin-top: 20px;">
                    <div class="form-group m-form__group row">
                        <button type="Submit" class="btn btn-success">
                            Submit
                        </button>
                    </div>
                </div>
              </div>
            </form>
            
            <div class="form-group">
                <span class="btn btn-blueButton resetFilter">Reset</span>
            </div>
            <table class="table table-striped table-bordered table-hover" id="html_table" width="100%" style="margin-top: 30px;">
                <thead>
                    <tr>
                    <?php 
                     $all_column = array();
                     if($column_list)
                     {
                        foreach ($column_list as $key => $value) {
                           $field = $value->Field; 

                           if($field == 'id' || $field == 'updated_at' || $field == 'deleted_at')
                           {
                    
                           }
                           else
                           { 
                              ?>
                              <th> 
                              <?php if($field  == 'created_at')
                                    {
                                        echo 'Uploaded On';
                                    }
                                    else
                                    {
                                       $col_name = (explode("c_", $field));
                                       echo ucfirst($col_name[1]);
                                    }
                               $all_column[] = $field;?>
                             </th>
                         <?php  
                           }
                         }
                       } ?>

                    </tr> 
                </thead>
                <tbody>
                   <?php 
                      if($data_list)
                      {
                        foreach ($data_list as $key => $value) { 
                           ?>   
                    <tr>
                       <?php foreach ($all_column as $i => $val) {  
                        //echo $val;?>
                        <td>
                            <?=$value->$val;?>
                        </td>
                        
                    <?php } ?>
                    </tr>  
                    <?php } }?> 
                </tbody>
            </table>
            <!--end: Datatable -->
        </div>
    </div>
</div>
            
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script>
<script src="<?=site_url();?>assets/css/email/jquery.email.multiple.js" type="text/javascript"></script>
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
            url: site_url+"admin/audit/webaudit/AuditReportController/audit_Report_Filter",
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
              url: site_url+"admin/dataupload/DataUploadController/SendDataUploadReport",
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
<script type="text/javascript">
    var oTable = $('#html_table').dataTable({
        stateSave: true,
        order: [],
        dom: 'lBfrtip',
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
    });
    $(document).on('click', '.resetFilter', function(){
      $('#html_table').DataTable().destroy();

      $("#html_table").DataTable({
          stateSave: true,
          order: [],
          dom: 'lBfrtip',
          buttons: [
              {extend: 'excel', text: 'Export to Excel'}  //'excel'
          ],
      });
    });
</script>