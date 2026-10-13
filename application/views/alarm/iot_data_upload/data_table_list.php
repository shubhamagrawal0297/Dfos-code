<?php $this->load->view("layout/header");?>
<div class="m-content">
    
    <?php if($column_list == '')
          { ?>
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
                                Table List
                            </h3>
                            <div style="text-align: right;margin: 10px;">
                                <a class="btn btn-secondary" href="">Back</a>
                            </div>
                        </div>
                    </div>
                    
                </div>
                
                <!--begin::Form-->
                <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/data_upload/createtable">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <div class="m-portlet__body">
                       <div class="row col-md-12">
                            <div class="col-md-3"> 
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        Table Name <span id="alert">*</span>
                                    </label>
                                    <input class="form-control m-input" type="text" value="" id="example-email-input" name="Table_name" required="">
                                </div>
                            </div> 
                            <div class="col-md-3"> 
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                       Table For <span id="alert">*</span>
                                    </label>
                                    <input class="form-control m-input" type="text" value="" id="example-email-input" name="table_for" required="">
                                </div>
                            </div> 
                            <div class="col-md-2"> 
                                <div class="form-group m-form__group row">
                                    <label for="example-email-input" class="form-label">
                                        No. of Column <span id="alert">*</span>
                                    </label>
                                    <input class="form-control m-input" type="text" min="0" id="example-email-input" name="column" required="">
                                </div>
                            </div>
                            
                            <div class="col-md-4"> 
                                <div class="form-group m-form__group">
                                    <label for="example-email-input" class="form-label">
                                        Button Permission <span id="alert">*</span>
                                    </label><br>
                                    <input type="checkbox" name="allow_button[]" value="2" required="" checked>
                                    <label for="example-email-input"> Allow Replace</label> &nbsp; &nbsp;&nbsp;&nbsp;
                                    <input type="checkbox" name="allow_button[]" value="1">
                                    <label for="example-email-input"> Allow Delete </label>
                                </div>
                            </div>
                        </div>    
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-2"></div>
                                <div class="col-10">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <button type="reset" class="btn btn-secondary">
                                        Cancel
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php } 
          else
            {  ?>
    <div class="m-portlet m-portlet--mobile">
        <?php $this->load->view("layout/flash_messages"); ?>
        <div class="m-portlet__body">
            <!--begin: Search Form -->
            <div class="m-form m-form--label-align-right m--margin-top-20 m--margin-bottom-30">
                <div class="row align-items-center">
                    <div class="col-xl-8 order-2 order-xl-1">
                        <div class="form-group m-form__group row align-items-center">
                            <div class="col-md-4">
                                <div class="m-input-icon m-input-icon--left">
                                    <input type="text" class="form-control m-input m-input--solid" placeholder="Search..." id="generalSearch">
                                    <span class="m-input-icon__icon m-input-icon__icon--left">
                                        <span>
                                            <i class="la la-search"></i>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div style="text-align: left;color:white;margin-bottom: 10px;" class="col-md-4">
                        <a data-toggle="modal" data-target="#momurlModel" class="btn btn-primary">Add More Column</a>
                   </div>
                </div>
            </div>
            <!--end: Search Form -->
            <!--begin: Datatable -->
            <table class="m-datatable" id="html_table" width="100%">
                <thead>
                    <tr>
                        <th title="Field #2">
                            Column Name
                        </th>
                        <th title="Field #2">
                            Column Type
                        </th>
                    </tr>
                </thead>
                <tbody>
                   <?php 
                        foreach ($column_list as $key => $value) { 

                            if($value->Field == 'id' || $value->Field == 'created_at' || $value->Field == 'updated_at' || $value->Field == 'deleted_at')
                             {
                    
                             }
                             else
                             {
                                $column_name = $value->Field;
                               $col_name = (explode("c_", $column_name));
                               //print_r($col_name);
                           ?>
                         
                    <tr>
                        <td>
                            <?php echo ucfirst($col_name[1]); ?>
                        </td>
                        <td>
                            <?=$value->Type;?>
                        </td>
                    </tr>  
                    <?php } } ?> 
                </tbody>
            </table>
            <!--end: Datatable -->
        </div>
    </div>
<?php } ?>
</div>

<div class="modal fade" id="momurlModel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Add More Field
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>
            <form action="<?=site_url();?>admin/alter/column" method="post">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                <div class="modal-body">
                    <div class="form-group m-form__group row">
                        <table class="table table-bordered" id="EmailListTable" style="width: 100%;">
                            <thead>
                                <th>Column Name</th>
                                <th>Type</th>
                                <th>Comments</th>

                            </thead>
                            <tbody id="tabbody">
                                </tr>
                              <tr>
                                <td><input class="form-control m-input" type="text" value="" id="example-email-input" name="column_name[]" required=""></td>
                                <td><select class="form-control" name="field_type[]" required>
                                        <option value="">---Select Data Type---</option>
                                            <option value="INT">Numeric</option>
                                            <option value="VARCHAR" selected>Alpha Numeric</option>
                                            <option value="DECIMAL" >Decimal</option>
                                            <option value="DATE" >Date (YYYY-MM-DD)</option>
                                    </select></td>
                                <td>
                                    <input class="form-control m-input" type="text" value="" id="example-email-input" name="comment[]">
                                </td>

                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td  style="text-align: center" colspan="3"><a href="#" class="addRow"><i class="glyphicon glyphicon-plus"></i><h1>+</h1></a></td>
                                </tr>
                            </tfoot>
                        </table>
                        
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">
                        Send
                    </button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        Close
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
            
<?php $this->load->view("layout/footer");?>

<script src="<?=site_url();?>assets/demo/demo3/custom/components/datatables/base/html-table.js" type="text/javascript"></script>
<script type="text/javascript">

    $('.addRow').on('click',function(){

         

        addRow();

    });

  

  function addRow()

 {
    var tr = '<tr>'+    

                 '<td>'+

                 '<input class="form-control m-input" type="text" name="column_name[]" required="">'+

                 '</td>'+

                 '<td>'+

                 '<select class="form-control" name="field_type[]" required>'+
                        '<option value="">---Select Data Type---</option>'+
                        '<option value="INT">Numeric</option>'+
                        '<option value="VARCHAR" selected>Alpha Numeric</option>'+
                        '<option value="DECIMAL" >Decimal</option>'+
                        '<option value="DATE" >Date (YYYY-MM-DD)</option>'+
                        '</select>'+
                 '</td>'+

                 '<td>'+
                 '<input class="form-control m-input" type="text" name="comment[]">'+
                 '</td>'+

                 '</tr>';

        $('#tabbody').append(tr);

 };

</script>