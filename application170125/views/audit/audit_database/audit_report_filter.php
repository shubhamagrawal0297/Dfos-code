<div class="form-group">
  <span class="btn btn-blueButton resetFilter">Reset</span>
</div>
<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
   <thead>
               <tr>
                  <th>Audit Date</th>
                  <th>Checksheet Name</th>
                  <th>Audited By</th>
                  <th>Auditor Signature</th>
                  <th>Audit Duration</th>
                  <th>Approval Status</th>
                  <th>NC Status</th>
               </tr>
            </thead>
            <tbody>
               <?php
               
                  if(isset($audit_report_list) && $audit_report_list !=''){
                     foreach ($audit_report_list as $key => $value) {
               ?>
               <tr>
                  <td><?=date("d M, Y",strtotime($value->audit_created_at));?> | <?=date("h:i A",strtotime($value->audit_created_at));?></td>
                  <td><a href="<?=site_url();?>admin/audit/view/<?=$value->audit_unique_id;?>"  style="color: #1B7EBC;"><?=$value->checksheet_name;?></a></td>
                  <td><?=$value->firstname." ".$value->lastname;?></td>
                  <td>
                    <?php if($value->auditor_signature){ ?>
                      <img style="border: 1px solid black;" src="<?=$value->auditor_signature;?>" width="100" height="100">
                    <?php } ?>
                  </td>
                  <td><?=$value->audit_duration;?></td>
                  <?php 
                     if($value->approve_status == 0){
                             $value->approve_status = "Pending";
                         }else if($value->approve_status == 1){
                             $value->approve_status = "Approved";
                         }else{
                             $value->approve_status = "Rejected";
                         }
                         ?>
                  <td><strong class="<?=$value->approve_status;?>"><?=$value->approve_status;?></strong></td>
                  <?php 
                       $audit_unique_id = $value->audit_unique_id;
                       $nc = $this->ChecksheetAuditModel->getNCStatus($audit_unique_id);

                          if($nc)
                           {
                                  $status =  'Contains_NC';
                                  $NC_status = 'Pending';
                            }
                           else
                            {
                             $status = 'All Ok';
                             $NC_status = 'Approved';
                            } 
                              ?>
                  <td><span class="<?=$NC_status;?>"><?=$status;?></span></td>
               </tr>
               <?php
                     }
                  }
               ?>
            </tbody>
</table>

<script type="text/javascript">
  $('#sample_1').dataTable({
      dom: 'Bfrtip',
      order: [],
      buttons: [
          {extend: 'excel', text: 'Export to Excel'}  //'excel'
      ],
  });

  $(document).on('click', '.resetFilter', function(){
      $('#sample_1').DataTable().destroy();

      $("#sample_1").DataTable({
          dom: 'Bfrtip',
          order: [],
          buttons: [
              {extend: 'excel', text: 'Export to Excel'}  //'excel'
          ],
        });
    });
</script>