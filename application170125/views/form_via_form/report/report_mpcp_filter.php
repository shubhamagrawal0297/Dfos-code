<?php
	$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
	
?>
<style type="text/css">.editAnswer{text-decoration: underline;cursor: pointer;}</style>


   <table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
	<thead>
		<tr>
            <!-- <th>S. No.</th> -->
			<th>MP/CP</th>
			<th>Points</th>
			<th>From</th>
			<th>To</th>
			<th>P/A</th>
			<th>Apr</th>
			<th>May</th>
			<th>Jun</th>
			<th>Jul</th>
			<th>Aug</th>
			<th>Sep</th>
            <th>Oct</th>
            <th>Nov</th>
            <th>Dec</th>
            <th>Jan</th>
            <th>Feb</th>
            <th>Mar</th>
      
        </tr>
    </thead>

        <?php 
         
         
         foreach ($form_list as $key => $value) { ?>
		 
         <?php 
         //$area_data = $this->Sitefunction->fetchData("departments",array("department_id"=>$value->area_id),"department_name");
         $this->db->select("fvf_section_id,fvf_main_field_id,fvf_main_field_name,fvf_main_form_id,(SELECT is_mpcp_tag_id FROM form_via_form_main_forms WHERE form_via_form_main_fields.fvf_main_form_id = fvf_main_form_id) as is_mpcp_tag_id, (SELECT nc_form_id FROM form_via_form_main_forms WHERE form_via_form_main_fields.fvf_main_form_id = fvf_main_form_id) as nc_form_id");
         $this->db->where('fvf_main_form_id', $value['fvf_main_form_id']);
         $this->db->where('deleted_at', '0000-00-00 00:00:00');
         $query = $this->db->get('form_via_form_main_fields');
         $counter = 1;   
         foreach ($query->result() as $key => $row) { 
                   if($row->is_mpcp_tag_id !== '0'){
         ?>
                         <tr>
                              <!-- <td rowspan="2"><?php //echo $counter++; ?></td> -->
                              <td rowspan="2"><?php 
                              if($row->is_mpcp_tag_id === '1'){ echo "MP"; }
                              if($row->is_mpcp_tag_id === '2'){ echo "CP"; }
                              ?></td>
                              <td rowspan="2"><?php echo $row->fvf_main_field_name; ?></td>
                              <td rowspan="2"><?php 
                              $question_id = $row->fvf_main_field_id; 
                              $monthly_planned_data = $this->FormViaFormMainModel->getMonthlyPlannedQuestionWise($question_id,$current_year);
                              $this->db->select("plan_minimim,plan_maximum");
                              $this->db->where('question_id', $question_id);
                              $this->db->where('monthyear',$requireYearMonth);
                              $detail_query = $this->db->get('form_via_form_main_field_plannedvalues');  
                              $monthly_planned = $detail_query->result();
                              echo $monthly_planned[0]->plan_minimim; ?>
                              </td>
                              <td rowspan="2"><?php echo $monthly_planned[0]->plan_maximum; ?></td>
                              <td>P</td>
                              <?php foreach ($monthly_planned_data as $detail) { ?>
                              <td><?= $detail->planned_value; ?></td>
                              <?php  } ?>
                         </tr>
                         <tr>
                             <td>A</td>
                        
                              <?php 
                              if($current_year == '2022-2023'){
                                $arrFinancialYear = array('2022-04','2022-05','2022-06','2022-07','2022-08','2022-09','2022-10','2022-11','2022-12','2022-01','2022-02','2022-03'); 
                              }
                              if($current_year == '2023-2024'){
                                $arrFinancialYear = array('2023-04','2023-05','2023-06','2023-07','2023-08','2023-09','2023-10','2023-11','2023-12','2024-01','2024-02','2024-03'); 
                              }
                              ?>
                              <?php foreach ($arrFinancialYear as $detail) { ?>
                              <td><?php 
                              $this->db->select("answer as actual_value ,'monthyear', is_nc_marked,fvf_main_field_type");
                              $this->db->where('fvf_main_field_id', $question_id);
                              $this->db->where('fvf_main_field_type',"Number");
                              $this->db->where('monthyear', $detail);
                              $this->db->order_by("fvf_main_ans_id", "desc");
                              $detail_actual_query = $this->db->get('form_via_form_main_audit_answers');  
                              $actual_planned = $detail_actual_query->result(); 
                              //print_r($this->db->last_query());
                              echo $actual_planned[0]->actual_value; 
                              ?></td>
                              <?php  } ?>
                            
                         </tr>
		                 <?php } } }  ?>
		                 <!--  end total row  -->

	

	</table>
<!-- Edit model -->
<div class="modal fade" id="auditEdit" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Audit Answer</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="auditEditData"></div>
            </div>
        </div>
    </div>
</div>
<!-- End edit model -->

<script type="text/javascript">
    
    $('#sample_1').dataTable({
       
    });
</script>