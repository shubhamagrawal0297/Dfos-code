<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$this->load->view("layout/header");
$this->load->view("dashboard/dashboardmodule.css");

$user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];
$fromdate = date("Y-m-d", strtotime("-1 months"));
$todate =  date("Y-m-d");

$decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
?>

<style type="text/css">
	.tabs-style-bar nav{
		background: none !important;
	}
	.tabs-style-bar nav ul li a {
		margin: 0 2px;
		padding-left: 30px;
		padding-right: 30px;
		line-height: 30px;
		border-radius: 4px;
		box-shadow: 2px 2px 4px 1px #ccc;
	}
	.tabs nav ul li{
		margin-top: 8px !important;
		flex: 0 !important;
		min-width: 24.5%;
	}
	.tabs nav ul{
		justify-content: inherit !important;
	}
	.tabs-style-bar nav ul li a span{
		font-weight: 400;
	}
	.tabs-style-bar nav ul li a{
		text-decoration: none;
	}
	div.wec-text{
	    border: 1px solid #f7f7f7;
	    border-radius: 10px;
	    background-color: #f7f7f7;
	    padding: 10px;
	    max-width: 1200px !important;
	    margin-left: auto;
	    margin-right: auto;
	  }
	.resourceImg img {
	    /*background-color: orange;*/
	    padding: 10px;
	    border-radius: 10px;
	}
	td.resourceImg {
	    width: 250px;
	    text-align: center;
	    width: 35%;
	}
	td.moduleName {
	    line-height: 40px;
	    width: 50%;
	    text-align: left;
	}
	tbody {
	    border: 1px solid cornflowerblue;
	    padding: 20px 0;
	    width: 100%;
	    display: inline-block;
	    margin-bottom: 30px;
	    border-radius: 25px;
	    box-shadow: 2px 2px 5px 0px rgba(50,50,50,0.2);
	}
	.resouceBody{
		border: 1px solid #ccc;
	    padding: 20px 0;
	    width: 100%;
	    display: inline-block;
	    margin-bottom: 30px;
	    border-radius: 15px;
	    box-shadow: 5px 5px 15px 0px rgba(50,50,50,0.1);
	}
	td.action{
		width: 18%;
	}
	.action span i.fa {
	    font-size: 18px;
	    margin: 0 5px;
	}
	.inner-cards {
	    display: inline-block;
	    text-align: center;
	    padding: 10px;
	    border: 1px solid #ccc;
	    border-radius: 10px;
	    box-shadow: 1px 1px 10px -5px;
	    margin: 10px;
	    width: 23.1%;
	    float: left;
	}
	.title {
	    line-height: 30px;
	    font-size: 13px;
	    font-weight: 600;
	}
	.options span i.fa {
	    font-size: 22px;
	    margin: 10px;
	}
	.card-body{ padding: 10px 3px; }
	.card-title { text-align: left; margin-bottom: 0px !important; }
	.card{ font-family: 'Avenir'; box-shadow: 1px 1px 10px -2px; }
	.fa-exclamation-triangle:before{ color: rgb(240,56,48); }
	.fa-pencil:before{ color: rgb(0,129,200); }
	.fa-bell:before{ color: rgb(0,169,98); }
	.options a:hover { color: #2CC185;}
	h3 { margin-bottom: 0px !important; }
	count {
	    background-color: brown;
	    color: #fff;
	    font-size: 10px;
	    border-radius: 50px;
	    width: 18px;
	    height: 18px;
	    display: inline-block;
	    text-align: center;
	    line-height: 18px;
	    margin-left: -22px;
	    position: absolute;
	}
</style>

<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/normalize.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/demo.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/tabs.css" />
<link rel="stylesheet" type="text/css" href="<?=site_url();?>assets/js/TabStylesInspiration/css/tabstyles.css" />

<div class="m-content" style="padding: 15px 15px;">
	<div class="row">
		<div class="tabDiv mt-0">
			<div class="tabs tabs-style-bar">
		        <!-- <div class="text-left wec-text">
		          <strong>Welcome <?=ucfirst($user_name);?> to Techfiles</strong>
		        </div> -->
		        <nav>
		          <?php if(count($module_groups_data) < 3){ ?>
		            <style type="text/css">
		              .tabs nav ul{
		                width:100%;
		                margin: 0;
		              }
		              .tabs nav ul li{
		                flex: 0 !important;
		                min-width: 30%;
		              }
		            </style>
		          <?php } ?>
		          <ul>
		            <?php
		              $arrar_icon = array("home","box","display","upload","tools","gift","config","box","display","upload","home","tools","gift","config","box","display","upload","home");
		              foreach ($module_groups_data as $key => $value) {
		            ?>
		              <li><a href="#section-bar-<?=$key;?>" class="icon icon-<?=$arrar_icon[$key];?>">
		                  <span><?=$value->module_group_name;?></span>
		                </a>
		              </li>
		            <?php
		              }
		            ?>
		          </ul>
		        </nav>
		        <div class="content-wrap">
		          <?php
		          foreach ($module_groups_data as $key => $value) {
		            //$array_arg = array("company_id"=>$company_id,"module_group_id"=>$value->module_group_id,"user_type"=>$user_data->user_type,"user_modules"=>$user_data->user_modules);
		            $resource_list = $this->ResourceModel->getResourceListFromModuleGroupID($value->module_group_id);
		          ?>
		            <section id="section-bar-<?=$key;?>">
		              	
		                <?php
		                  	$color_array = array("#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1","#75CB80","#F7A667","#53A5D3","#C369B1");
		                  	$random_keys=array_rand($color_array,1);
		                  	foreach ($resource_list as $key => $value) {
		                    //$url = site_url()."admin/module/dashboard/selection?module_id=".$value->module_id;
		                    $image_url = site_url().IMAGES_UPLOAD_DISPLAY_PATH."dashboard/resources/".$value->resource_photo;?>
		                    <div class="col-md-12 row" <?= ($key != 0) ? 'style="margin-top: 5%;"' : ''?>>
		                  		<div class="card" style="width: 100%;">
					   				<div class="card-header">
					   					<div class="card-title">
					   						<h3><?= $value->location_name;?></h3>
					   					</div>
					   				</div>
						   			<div class="card-body">	
		                  			<?php 
            						$decodedToken->module_id = $value->module_id;
            						$decodedToken->location_id = $value->location_id;
            						$decodedToken->user_id = $user_id;
            						$decodedToken->today = date('Y-m-d');
                    				$audit_list = $this->ChecksheetAuditTaskModel->getChecksheetTaskToMeList($decodedToken);
                    				//print_r($audit_list);die();

		                  			$module_list = $this->ResourceModel->getResourceModuleFromLocation($value->location_id);
		                  			//print_r($module_list);die();
		                  			foreach ($module_list as $mkey => $mvalue) {
		                  				$array_arg = array("module_id"=>$mvalue->module_id,"plant_id"=>$plant_id,"fromdate"=>$fromdate,"todate"=>$todate, "location_name"=>$value->location_name, "company_id"=>$company_id, "user_id"=>$user_id, "location_id"=>$value->location_id);
            							$audit_report_list = $this->ChecksheetAuditModel->getAuditNotOkQuestionListNCReport($array_arg);

            							$mom_list = $this->MomModel->getMomTaskTomeListApi($array_arg);

            							$mom_audit = $this->MomModel->getMomListApi($array_arg);

            							$tags_list = $this->TagsFormAuditModel->getTagsTagAuditListApiDashboard($user_id,"task",$mvalue->module_id,$todate);

            							$tags_audit = $this->TagsFormAuditModel->tagsAuditListReportDatabase($user_id,$value->location_name);

            							$records_list = $this->RecordsModel->RecordsCheckSheetList($company_id, $mvalue->module_id);

            							$array_arg1 = (object) array("plant_id"=>$plant_id,"module_id"=>$mvalue->module_id);
        								$records_audit = $this->RecordReportModel->getRecordAuditList($array_arg1);

					                    $question_list = $this->QuestionAuditTaskModel->getChecksheetTaskToMeList($decodedToken);

                    					$training_list = $this->TrainingVideoModel->getTrainingVideoListApi($array_arg);

                    					$training_audit = $this->TrainingVideoModel->getVideoSeencountUserListReport($array_arg);
            							//print_r($mom_list);die();

		                  				$url = site_url()."admin/module/dashboard/selection?module_id=".$mvalue->module_id;?>
					   					<div class="inner-cards">
					   						<div class="title"><?= $mvalue->module_name;?></div>
					   						<div class="options">
					   							<a href="<?= $url;?>"><span><i class="fa fa-eye"></i></span></a>
					        					<span><i class="fa fa-pencil"></i></span>

					        					<?php 
					        					if($mvalue->module_type == 'audit'):
				        							$count = ($audit_report_list) ? count($audit_report_list) : 0;
				        							$ncount = ($audit_list) ? count($audit_list) : 0;
				        							$url = site_url().'admin/audit/ncreport';
				        							$nurl = site_url().'admin/audit/tasktome/list';
				        						endif;

				        						if($mvalue->module_type == 'mom'):
				        							$count = ($mom_audit) ? count($mom_audit) : 0;
				        							$ncount = ($mom_list) ? count($mom_list) : 0;
				        							$url = site_url().'admin/mom/list';
				        							$nurl = site_url().'admin/mom/task/tome/list?module_id='.$mvalue->module_id;
				        						endif;

				        						if($mvalue->module_type == 'tags'):
				        							$count = ($tags_audit) ? count($tags_audit) : 0;
				        							$ncount = ($tags_list) ? count($tags_list) : 0;
				        							$url = site_url().'admin/tags/form/audit/report';
				        							$nurl = site_url().'admin/tags/task/list?module_id='.$mvalue->module_id;
				        						endif;

				        						if($mvalue->module_type == 'question_audit'):
				        							$count = 0;
				        							$ncount = ($question_list) ? count($question_list) : 0;
				        							$url = 'javascript:void()';
				        							$nurl = site_url().'admin/questionaudit/tasktome/list';
				        						endif;

				        						if($mvalue->module_type == 'records'):
				        							$count = ($records_audit) ? count($records_audit) : 0;
				        							$ncount = 0;
				        							$url = site_url().'admin/records/audit/report';
				        							$nurl = 'javascript:void()';
				        						endif;

				        						if($mvalue->module_type == 'training_videos'):
				        							$count = ($training_audit) ? count($training_audit) : 0;
				        							$ncount = ($training_list) ? count($training_list) : 0;
				        							$url = site_url().'admin/training_video/report';
				        							$nurl = site_url().'admin/training_video/list';
				        						endif;

				        						if($mvalue->module_type == 'material_management'):
				        							$count = 0;
				        							$ncount = 0;
				        							$url = 'javascript:void()';
				        							$nurl = 'javascript:void()';
				        						endif;

				        						if($mvalue->module_type == 'assets_management'):
				        							$count = 0;
				        							$ncount = 0;
				        							$url = 'javascript:void()';
				        							$nurl = 'javascript:void()';
				        						endif;

				        						if($mvalue->module_type == 'man_power_management'):
				        							$count = 0;
				        							$ncount = 0;
				        							$url = 'javascript:void()';
				        							$nurl = 'javascript:void()';
				        						endif;?>

				        						<a href="<?= $url;?>">
						        					<span title="NC Report" rel="<?= $mvalue->module_type;?>">
						        						<i class="fa fa-exclamation-triangle"></i>
						        						<?= ($count != 0) ? '<count>'.$count.'</count>' : '';?>
						        					</span>
						        				</a>
						        				<a href="<?= $nurl;?>">
						        					<span title="Notification">
						        						<i class="fa fa-bell"></i>
						        						<?= ($ncount != 0) ? '<count>'.$ncount.'</count>' : '';?>
						        					</span>
						        				</a>
					   						</div>
					   					</div><?php
		                  			}?>
		                  			</div>
			            		</div>
		              		</div>
		                  	<?php
		                  	}
		                ?>
		            </section>
		          <?php
		            }
		          ?>
		        </div><!-- /content -->
		      </div><!-- /tabs -->
		</div>
	</div>
	
    <?php /*<div class="row">
   		<div class="col-md-12">
   			<div class="card">
   				<div class="card-header">
   					<div class="card-title">
   						<h3>General Locations</h3>
   					</div>
   				</div>
   				<div class="card-body">
   					<div class="inner-cards">
   						<div class="title">Shop Floor Audit</div>
   						<div class="options">
   							<span><i class="fa fa-eye"></i></span>
        					<span><i class="fa fa-pencil"></i></span>
        					<span><i class="fa fa-exclamation-triangle"></i></span>
        					<span><i class="fa fa-bell"></i></span>
   						</div>
   					</div>
   				</div>
   			</div>
   		</div>
   	</div>*/?>

</div>
<?php $this->load->view("layout/footer");?>

<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/modernizr.custom.js"></script>
<script src="<?=site_url();?>assets/js/TabStylesInspiration/js/cbpFWTabs.js"></script>
<script>
  (function() {

    [].slice.call( document.querySelectorAll( '.tabs' ) ).forEach( function( el ) {
      new CBPFWTabs( el );
    });

  })();
</script>

