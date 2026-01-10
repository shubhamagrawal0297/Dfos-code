<?php
$user_id = $this->session->userdata("is_user_logged_in")['USER_ID']; 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>
<?php $this->load->view("layout/header");?>

<style type="text/css">
 /* input[type=text] {
  float: right;
  padding: 6px;
  border: none;
  margin-top: 8px;
  margin-right: 16px;
  font-size: 17px;
} */
	.main-row-div{
		box-shadow: 1px 1px 4px 1px black;
		padding: 5px 5px;
		border-radius: 5px;
		margin-bottom: 15px;
		display: flex;
	}
	.search_filter {
		float: right;
		text-align: right;
		color: #333;
	}	
	.search_filter input {
		border: 1px solid #aaa;
		border-radius: 3px;
		padding: 5px;
		background-color: transparent;
		margin-left: 0px;
	}
	.fa-cubes {
		content: "\f1b3";
	    font-size: 25px;
	    border-radius: 50%;
	    padding: 10px;
	    background-color: #75CB80;
	    color: white;
	    margin-top: 15px;
	    line-height: 30px;
	}
	.text-mainform{
		font-size: 18px;
	    color: black;
	    display: inline-block;
	    padding: 20px 0px;
		/* #M01@maulik@01072024 - prevent text overflow in main form title */
		word-wrap: break-word;
	}
	#sample_1 tbody td {
    max-width: 500px;
    white-space: normal;
    /* padding: 0; */
    padding-bottom: 0px;
}
/*.dataTables_filter {
   display: none;
}*/
.search_btn {
    height: 33px;
    width: 	14%;
    padding-top: 12px;
    padding-bottom: -1px;
    fontSize: 14pt;
}

</style>

<?php 
foreach ($form_list as $key => $value_f) {
	if($value_f->fvf_main_form_style == 4)
	{
		$url = site_url().'admin/web/formviaform/main/auditformfields/'.$value_f->fvf_main_form_id;
		if($form_unique_number){
			$url .= "?form_unique_number=".$form_unique_number;
		}
	}
	else
	{
		$url = site_url().'admin/web/formviaform/main/formfields/'.$value_f->fvf_main_form_id;
		if($form_unique_number){
			$url .= "?form_unique_number=".$form_unique_number;
		}

		/* @kiran@10-5-23 Dynamic option for shift wise section audit (Is section show) */
		if ($value_f->is_section_wise_audit) {
			if ($value_f->is_section_wise_audit == 1 && $value_f->is_section_show == 1) {
				$url = site_url() . 'admin/web/formviaform/main/section/' . $value_f->fvf_main_form_id . '?fvf_main_audit_id=' . $value_f->fvf_main_audit_id.'&form_unique_number='.$form_unique_number;

				//@kiran@14082025- line added
				if($value_f->fvf_main_audit_id){
					$url = site_url() . 'admin/web/formviaform/main/draft/section/list/' . $value_f->fvf_main_form_id . '/' . $value_f->fvf_main_audit_id . '?form_unique_number=' . $form_unique_number;
				}
				//end@kiran

			} else if ($value_f->is_section_wise_audit == 1 && $value_f->is_section_show == 0) {
				$url = site_url() . 'admin/web/formviaform/main/formfields/' . $value_f->fvf_main_form_id . '?fvf_section_id=' . $value_f->fvf_section_id . '&fvf_main_audit_id=' . $value_f->fvf_main_audit_id.'&form_unique_number='.$form_unique_number;
			} else if ($value_f->is_section_wise_audit == 0 && $value_f->is_section_show == 1) {
				$url = site_url() . 'admin/web/formviaform/main/section/' . $value_f->fvf_main_form_id.'?form_unique_number='.$form_unique_number;
			} else if ($value_f->is_section_wise_audit == 0 && $value_f->is_section_show == 0) {
				$url = site_url() . 'admin/web/formviaform/main/formfields/' . $value_f->fvf_main_form_id . '?fvf_section_id=' . $value_f->fvf_section_id.'&form_unique_number='.$form_unique_number;
			}
		}

		if ($url) {
			// Check if $url already contains a query string
			if (strpos($url, '?') !== false) {
				$url .= "&backbtn=" . base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);
			} else {
				$url .= "?backbtn=" . base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);
			}
		}
	}

	/* end*/

	/*@kiran@9-5-23 Deep-linking web*/
	$is_tblank = "";
	if($value_f->is_enable_deep_link == 1 && $value_f->web_package):
		$url = $value_f->web_package;
		$is_tblank = "target='_blank'";
	endif;
	/*end*/

	$req_data[] = array(
		'url' => $url, 
		'is_tblank' => $is_tblank, 
		'fvf_main_form_name' => $value_f->fvf_main_form_name, 
		'last_audited_date' => $value_f->last_audited_date, 
		'is_lastsubmitdate_show' => $value_f->is_lastsubmitdate_show, 
		'last_audited_date' => $value_f->last_audited_date,
	);
} ?>

<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title" style="float:left;">
                    <h3 class="m-portlet__head-text">
                        Main forms
                    </h3>
                </div>
                <div style="text-align:right;">
                	<!-- #vipin@12Apr2023 -->
                	<a href="<?=site_url();?>admin/web/formviaform/main/scan-unique-number"><i class="fa fa-qrcode mt-3" style="font-size: 30px;border: 1px solid;padding:5px;cursor: pointer;color:black;"></i></a>
                </div>
            </div>
        </div>
		<?php $this->load->view("layout/flash_messages"); ?>
		<div class="m-portlet__body">
		<?php if($dashboard_style == 4): ?>
			<div class="form-group">
			  	<!-- <label for="sel1">Select list:</label> -->
			  	<select class="form-control" id="redirectSelect" onchange="redirectSelect(this)">
					<option value="">Select Form</option>
				<?php foreach ($req_data as $key => $value) { ?>
					<option value="<?=$value['url']?>"><?=$value['fvf_main_form_name'];?></option>
				<?php } ?>    
			  	</select>
			</div>
		<?php else : ?>

			<div class="search_filter"><label>Search:<input type="search" class="form-control input-small input-inline" placeholder="" aria-controls="sample_1" id="formFilter" onkeyup ='searchFilter()'></label></div>
			<table id="sample_1" style="width: 100%;">
                <thead style="display:none;">
                    <tr>
                        <th></th>
                    </tr>
                </thead>
                <tbody>

			<?php
				//@kiran@11052025 - Show message on form list page
				if(empty($req_data)){ ?>
					<!-- @kiran@16092025 - No record found image in task to me  -->
					<div class="col-md-12">
						<div class="no-record-div">
							<img src="<?=site_url();?>assets/image_used/No_record_found.jpg" />
						</div> 
					</div>
					<!-- end -->
				<?php }
				//end
				$color_array = array("#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1"); ?>
	            <?php foreach ($req_data as $key => $value) { ?>
	          		<tr>
                		<td>
                        	
							<a href="<?=$value['url'];?>" <?=$value['is_tblank'];?> style="text-decoration: none;">
								<div class="main-row-div col-md-12">
									<div class="col-md-1 col-sm-12">
										<p class="fa fa-cubes" style="background: <?=$color_array[$key];?>" aria-hidden="true"></p>
									</div>
									<div class="col-md-11 col-sm-12 text-mainform main-form-list">
										<strong><?=$value['fvf_main_form_name'];?></strong>
										<?php if($value['last_audited_date'] && $value['is_lastsubmitdate_show'] == 1):?>
										<br><span style="color: grey;font-size: 15px;">
											<strong>Last Submitted On :</strong> <?=date("d/m/Y, h:i A",strtotime($value['last_audited_date']));?>
										</span>
										<?php endif;?>
									</div>
								</div>
							</a>
						</td>
					</tr>
				<?php } ?>
				</tbody>
			</table>
			<div class="dt-more-container">
				<center><button class="loadMore btn btn-primary" style="<?=(!$is_more_data)?'display:none;':''?>"  onclick ='formList()' rel = <?=$offset?>>Load More</button></center>
			</div>
		<?php endif; ?>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript" src="//gyrocode.github.io/jquery-datatables-pageLoadMore/1.0.0/js/dataTables.pageLoadMore.min.js"></script>
<script type="text/javascript">
	var form_unique_number = '';
	<?php if(!empty($form_unique_number)){ ?>
		form_unique_number = <?=$form_unique_number?>;
	<?php } ?>

	function searchFilter(){
		var filter_search = $('#formFilter').val();
		if(filter_search != undefined || filter_search != ''){
			var offset = 0;
		}
		$('.loadMore').attr('rel',0)
		formList();
	}
	let xhr;
	function formList(){
		if (xhr && xhr.readyState !== 4) {
			// If so, abort it
			xhr.abort();
		}
		var filter_search = $('#formFilter').val();
		var offset = $('.loadMore').attr('rel');
		if(offset == 0){
			document.querySelector('tbody').innerHTML = '';
		}
		$('.loadMore').hide();
		xhr =  $.ajax({
			type: 'POST',
			url: site_url+'admin/form_via_form/webaudit/FormViaFormWebController/formViaFormMainListFilter',
			data:{offset:offset, filter_search:filter_search},   
			success:function(data){
				const color_array = ["#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1"];
				data = JSON.parse(data);
				if(data && data.Root)
				{
					data.Root.forEach((value, key) => {
						
						let url = site_url + 'admin/web/formviaform/main/formfields/' + value.fvf_main_form_id;
						if(value.fvf_main_form_style == 4) //Style 4
						{
							url = site_url +'admin/web/formviaform/main/auditformfields/'+value.fvf_main_form_id;
						}
						
						if (form_unique_number !='') {
							url += "?form_unique_number=" + form_unique_number;
						}

						// Dynamic option for shift wise section audit (Is section show)
						if (value.is_section_wise_audit && value.fvf_main_form_style != 4) { 
							if (value.is_section_wise_audit == 1 && value.is_section_show == 1) {
								//url = site_url + 'admin/web/formviaform/main/section/' + value.fvf_main_form_id + '?fvf_main_audit_id=' + value.fvf_main_audit_id + '&form_unique_number=' + form_unique_number;//@kiran@14082025-line commented
								//@kiran@14082025- line added
								if(value.fvf_main_audit_id){
									url = `${site_url}admin/web/formviaform/main/draft/section/list/${value.fvf_main_form_id}/${value.fvf_main_audit_id}?form_unique_number=${form_unique_number}`;
								}else{
									url = site_url + 'admin/web/formviaform/main/section/' + value.fvf_main_form_id + '?fvf_main_audit_id=' + value.fvf_main_audit_id + '&form_unique_number=' + form_unique_number;
								}
								//end@kiran
							} else if (value.is_section_wise_audit == 1 && value.is_section_show == 0) {
							url = site_url + 'admin/web/formviaform/main/formfields/' + value.fvf_main_form_id + '?fvf_section_id=' + value.fvf_section_id + '&fvf_main_audit_id=' + value.fvf_main_audit_id + '&form_unique_number=' + form_unique_number;
							} else if (value.is_section_wise_audit == 0 && value.is_section_show == 1) {
							url = site_url + 'admin/web/formviaform/main/section/' + value.fvf_main_form_id + '?form_unique_number=' + form_unique_number;
							} else if (value.is_section_wise_audit == 0 && value.is_section_show == 0) {
							url = site_url + 'admin/web/formviaform/main/formfields/' + value.fvf_main_form_id + '?fvf_section_id=' + value.fvf_section_id + '&form_unique_number=' + form_unique_number;
							}
						}

						document.querySelector('tbody').insertAdjacentHTML('beforeend', `<tr><td><a href="${url}" ${value.is_tblank} style="text-decoration: none;"><div class="main-row-div col-md-12"><div class="col-md-1 col-sm-12"><p class="fa fa-cubes" style="background: ${color_array[key]};" aria-hidden="true"></p></div><div class="col-md-11 col-sm-12 text-mainform main-form-list"><strong>${value.fvf_main_form_name}</strong>${value.last_audited_date && value.is_lastsubmitdate_show == 1 ? `<br><span style="color: grey;font-size: 15px;"><strong>Last Submitted On :</strong> ${new Date(value.last_audited_date).toLocaleString('en-IN', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' })} </span>` : ''}</div></div></a></td></tr>`);

							//@kiran@24062024 - Bug :- It shows time twice in checksheet list
							//${new Date(value.last_audited_date).toLocaleString('en-US', { hour: 'numeric', minute: 'numeric', hour12: true })}
							//end
						

					});

					$('.loadMore').attr('rel',data.offset);
					
					if(!data.is_more_data){
						$('.loadMore').hide()
					}
					else {
						$('.loadMore').show()
					}
				}
				else {
					$('.loadMore').hide();
				}
			}
		});

	}
	// formList();
 
    $(document).on('click', '.resetFilter', function(){
        $('#sample_1').DataTable().destroy();

        $("#sample_1").DataTable({
            order: [],
          });
    });
</script>

<script>
	$('#redirectSelect').select2();
	function redirectSelect(thiselement) {
		var selectedValue = $(thiselement).val();
		var target = $(thiselement).attr('target');
		if (selectedValue) {
			if(target == '_blank'){
            	window.open(selectedValue, '_blank');
			}
			else
			{
            	window.location.href = selectedValue;
			}
        }
	}
</script>