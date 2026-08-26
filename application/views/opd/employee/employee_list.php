<?php $this->load->view("layout/header");?>
<style type="text/css">
	span.validate{
		color: red;
	}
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
                                Employee Add
                            </h3>
                            <a href="<?=site_url('admin/opd/employee/bulk/upload');?>" class="btn" style="margin-top: 15px;"><b><img src="<?=site_url();?>assets/image_used/excel_img.png" width="20px"> Bulk Upload</b></a>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
                <form class="m-form m-form--fit m-form--label-align-right" id="location_form" method="post" action="<?=site_url('admin/opd/OPDDashboardController/addEmployee')?>" enctype="multipart/form-data" >  
                  <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                  <input type="hidden" name="module_id" value="<?=$module_id;?>">       
                  <input type="hidden" name="emp_id" value="<?=(!empty($emp_edit) ? $emp_edit->emp_id : '');?>">           
                    <div class="m-portlet__body">
                        <div class="row col-md-12">
                          <div class="col-md-2">
                            <div class="form-group m-form__group row">
                              <label for="example-email-input" class="form-label"> First Name <span class="validate">*</span> </label>
                              <input class="form-control m-input" type="text" value="<?=(!empty($emp_edit) ? $emp_edit->firstname : '');?>" name="firstname" required="required" />
                            </div>
                          </div>
                          <div class="col-md-2">
                            <div class="form-group m-form__group row">
                              <label for="example-email-input" class="form-label"> Last Name </label>
                              <input class="form-control m-input" type="text" value="<?=(!empty($emp_edit) ? $emp_edit->lastname : '');?>" name="lastname" />
                            </div>
                          </div>
                          <div class="col-md-2">
                            <div class="form-group m-form__group row">
                            <label class="form-label"> Father's Name </label>
                            <input class="form-control m-input" type="father_name" value="<?=(!empty($emp_edit) ? $emp_edit->father_name : '');?>" name="father_name" />
                            </div>
                          </div>
                          <div class="col-md-2">
                            <div class="form-group m-form__group row">
                              <label class="form-label">
                                Email
                              </label>
                              <input class="form-control m-input" type="email"  value="<?=(!empty($emp_edit) ? $emp_edit->employee_email : '');?>" name="employee_email"/>
                            </div>
                          </div>
                          <div class="col-md-2">
                            <div class="form-group m-form__group row">
                              <label class="form-label">
                                Mobile No.
                              </label>
                              <input class="form-control m-input" type="text"  maxlength="10"  value="<?=(!empty($emp_edit) ? $emp_edit->mobile : '');?>" name="mobile" />
                            </div>
                          </div>
                          <div class="col-md-2">
                            <div class="form-group m-form__group row">
                              <label for="example-text-input" class="form-label">
                                Blood Group
                              </label>
                              <select class="form-control" id="blood_group" name="blood_group">
                                <option value="">---Select---</option>
                                <option value="O-" <?php if(isset($emp_edit)){if($emp_edit->blood_group == 'O-'){ ?> selected="selected"<?php }} ?>>O-</option>
                                <option value="O+" <?php if(isset($emp_edit)){if($emp_edit->blood_group == 'O+'){ ?> selected="selected"<?php }} ?>>O+</option>
                                <option value="A-" <?php if(isset($emp_edit)){if($emp_edit->blood_group == 'A-'){ ?> selected="selected"<?php }} ?> >A-</option>
                                <option value="A+" <?php if(isset($emp_edit)){if($emp_edit->blood_group == 'A+'){ ?> selected="selected"<?php }} ?>>A+</option>
                                <option value="B-" <?php if(isset($emp_edit)){if($emp_edit->blood_group == 'B-'){ ?> selected="selected"<?php }} ?>>B-</option>
                                <option value="B+" <?php if(isset($emp_edit)){if($emp_edit->blood_group == 'B+'){ ?> selected="selected"<?php }} ?>>B+</option>
                                <option value="AB-" <?php if(isset($emp_edit)){if($emp_edit->blood_group == 'AB-'){ ?> selected="selected"<?php }} ?>>AB-</option>
                                <option value="AB+" <?php if(isset($emp_edit)){if($emp_edit->blood_group == 'AB+'){ ?> selected="selected"<?php }} ?>>AB+</option>
                              </select>
                            </div>
                          </div>
                        </div>
                        <br>
                        <div class="row col-md-12">
                          <div class="col-md-2">
                            <div class="form-group m-form__group row" id="plantListDiv">
                              <label for="example-text-input" class="form-label">
                                Gender <span class="validate">*</span>
                              </label>
                              <select class="form-control" id="genderList" name="gender" required>
                              <option value="">---Select---</option>
                                <option value="Male" <?php if(isset($emp_edit)){if($emp_edit->gender == 'Male'){ ?> selected="selected"<?php }} ?>>Male</option>
                                <option value="Female" <?php if(isset($emp_edit)){if($emp_edit->gender == 'Female'){ ?> selected="selected"<?php }} ?>>Female</option>              
                              </select>
                            </div>
                          </div>
                          <div class="col-md-2">
                            <div class="form-group m-form__group row">
                              <label class="form-label">
                                DOB <span class="validate">*</span>
                              </label>
                              <input class="form-control m-input" autocomplete="off" type="date" value="<?=isset($emp_edit) ? $emp_edit->emp_dob : '';?>" id="dob" name="dob" onchange="getAge()" required="required">
                            </div>
                          </div>
                          <div class="col-md-2">
                            <div class="form-group m-form__group row">
                              <label class="form-label">
                                Age In Year
                              </label>
                              <input class="form-control m-input" autocomplete="off" type="number" value="<?=isset($emp_edit) ? $emp_edit->age : '';?>" id="age" name="age" readonly style="background: #eee;">
                            </div>
                          </div>
                          <div class="col-md-3">
                            <div class="form-group m-form__group row">
                              <label for="example-text-input" class="form-label">
                                Department <span class="validate">*</span>
                              </label>
                              <select class="form-control" id="departmentList" name="department_id" required>
                                <option value="">---Select Department---</option>
                                <?php
                                  foreach ($department_list as $key => $value) { ?>
                                  <option value="<?=$value->department_id;?>" <?php if(isset($emp_edit)){if($emp_edit->department_id == $value->department_id){ ?> selected="selected"<?php }} ?>><?=$value->department_name;?></option>
                                  <?php } ?>
                              </select>
                            </div>
                          </div>
                          <div class="col-md-3">
                            <div class="form-group m-form__group row">
                            <label for="example-text-input" class="form-label">
                                Employee Photo
                              </label>
                              <input type="file" accept="image/*" onchange="ValidateSingleInput(this);" class="form-control m-input" id="employeePhoto" name="employeePhoto">
                              <?php if(!empty($emp_edit) && $emp_edit->profile_picture != '') : ?>
                              <img src="<?=site_url()?>/uploads/employee_image/<?=$emp_edit->profile_picture;?>"style="width: 100px;"  >
                              <?php endif;?>
                            </div>
                          </div>

                        </div>
                        <br>
                        <div class="row col-md-12">
                          <div class="col-md-2">
                            <div class="form-group m-form__group row">
                              <label class="form-label">
                                Employee ID <span class="validate">*</span>
                              </label>
                              <input class="form-control m-input" type="text" value="<?=isset($emp_edit) ? $emp_edit->employee_id_no : '';?>" name="employee_id_no" required >
                            </div>
                          </div>
                          <div class="col-md-2">
                            <div class="form-group m-form__group row">
                              <label class="form-label">
                                Grade
                              </label>
                              <input class="form-control m-input" type="text" value="<?=isset($emp_edit) ? $emp_edit->emp_grade : '';?>" name="emp_grade">
                            </div>
                          </div>
                          <div class="col-md-2">
                            <div class="form-group m-form__group row">
                              <label class="form-label">
                                Level
                              </label>
                              <input class="form-control m-input" type="text" value="<?=isset($emp_edit) ? $emp_edit->emp_lvl : '';?>" name="emp_lvl">
                            </div>
                          </div>
                          <div class="col-md-2">
                            <div class="form-group m-form__group row">
                              <label class="form-label">
                                Type Of Employment
                              </label>
                              <input class="form-control m-input" type="text" value="<?=isset($emp_edit) ? $emp_edit->contract_type : '';?>" name="contract_type">
                            </div>
                          </div>
                          <div class="col-md-2">
                            <div class="form-group m-form__group row">
                              <label class="form-label">
                                Designation
                              </label>
                              <input class="form-control m-input" type="text" value="<?=isset($emp_edit) ? $emp_edit->designation : '';?>" name="designation">
                            </div>
                          </div>
                          <div class="col-md-2">
                            <div class="form-group m-form__group row">
                              <label class="form-label">
                                Height
                              </label>
                              <input class="form-control m-input" type="text" value="<?=isset($emp_edit) ? $emp_edit->height : '';?>" name="height">
                            </div>
                          </div>
                        </div>
                        <div class="row col-md-12">
                          <div class="col-md-2">
                            <div class="form-group m-form__group row">
                              <label class="form-label">
                                Weight In (KG.)
                              </label>
                              <input class="form-control m-input" autocomplete="off" type="number" value="<?=isset($emp_edit) ? $emp_edit->weight : '';?>" min="0" name="weight">
                            </div>
                          </div>
                          <div class="col-md-2">
                            <div class="form-group m-form__group row">
                              <label class="form-label">
                                Contractor Name
                              </label>
                              <input class="form-control m-input" autocomplete="off" type="text" value="<?=isset($emp_edit) ? $emp_edit->contractor_name : '';?>" name="contractor_name" id="contractor_name">
                            </div>
                          </div>
                        </div>
                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions text-left">
                            <div class="row">
                                <div class="col-12">
                                    <button type="Submit" class="btn btn-success">
                                        Submit
                                    </button>
                                    <a  href="<?=site_url();?>admin/location/list" type="reset" class="btn btn-secondary">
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
			<div id="filter_div">
        <div class="table-responsive">
				<table id="sample_1" class=" table-bordered display nowrap" style="width:100%;">
          <thead>
              <tr>
              	<th>Employee Id</th>
              	<th>Department Id</th>
                <th>Employee Name</th>
                <th>Email</th>
                <th>Gender</th>
                <th>Mobile No.</th>
                <th>DOB</th>
                <th>Controls</th>
              </tr>
          </thead>
          <tbody>
              <?php
                if(!empty($users)){
                      foreach ($users as $key => $value) {
                        $department = $this->Sitefunction->getIdWiseData("departments","department_id",$value->department_id);
                        $department_name = !empty($department) && !empty($department->department_name) ? $department->department_name : ''; 

              ?>
              <tr>
              	<td><?=$value->employee_id_no;?></td>
              	<td><?=$department_name;?></td>
                <td><?=$value->firstname;?> <?=$value->lastname;?></td>
                <td>
                    <?=$value->employee_email;?>
                </td>
                <td><?=$value->gender;?></td>
                <td><?=$value->mobile;?></td>
                <td><?=$value->emp_dob;?></td>
                <td>
                    <a class="btn action_btn" title="Edit" href="<?=site_url();?>admin/opd/employee/list?employee_id=<?=$value->emp_id;?>"><i class="flaticon-edit-1 editIcon"></i></a>
                    <a class="btn action_btn" title="Delete" href="<?=site_url();?>admin/opd/OPDDashboardController/deleteEmployee/<?=$value->emp_id;?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o deleteIcon"></i></a>
                    <a class="btn action_btn" title="View" href="<?=site_url();?>admin/opd/employee/visit/<?=$value->emp_id;?>"><i class="fa fa-eye deleteIcon"></i></a>
                </td>
              </tr>
              <?php
                      }
                  }
              ?>
          </tbody>
        </table>
        </div>
        <div>
          <br />
          <button class="btn btn-success resetFilter">Refresh</button>
          <button class="btn btn-blueButton btn_filter">Lord More</button>
        </div>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ]
    });
    $(document).on('click', '.resetFilter', function(){
      $('#sample_1').DataTable().destroy();
      $('.dt-buttons').hide();
      $('#sample_1_filter').hide();
      $('#sample_1_info').hide();
      // $('#sample_1_paginate').hide();
      $("#sample_1").DataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
      });
    });
    function getAge() 
    {
	    var dateString = $("#dob").val();
	    var today = new Date();
	    var birthDate = new Date(dateString);
	    var age = today.getFullYear() - birthDate.getFullYear();
	    var m = today.getMonth() - birthDate.getMonth();
	    if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
	          age--;
	    }
	    $("#age").val(age);
  	}
    $(document).on('click', '.btn_filter',function(){
        $.ajax({
            url : site_url+"admin/opd/OPDDashboardController/employeeFilter",
            type : 'GET',
            success : function(data) { 
                $('#filter_div').html(data);
                // $('.btn_filter').hide();
            }
        });
    });
</script>

