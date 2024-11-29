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

<script type="text/javascript">
  $('#sample_1').dataTable({
      dom: 'Bfrtip',
      order: [],
      buttons: [
          {extend: 'excel', text: 'Export to Excel'}  //'excel'
      ]
  });
</script>