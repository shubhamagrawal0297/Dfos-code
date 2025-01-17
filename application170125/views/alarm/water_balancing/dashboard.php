<?php  $this->load->view("layout/header"); ?>
<style type="text/css">
	div#dashboard_body{
		background-image: url(<?=site_url('assets/image_used/water_balancing_img.png');?>);
		background-size: cover;
	    height: 652px;
	    background-position: center;
	    background-repeat: no-repeat;
	    width: 100%;
	}
	label#tagdata{
		margin-bottom: 0;
		font-size: 10px !important;
		font-weight: bold !important;
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--tab">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<span class="m-portlet__head-icon m--hide">
						<i class="la la-gear"></i>
					</span>
					<h3 class="m-portlet__head-text">
						Balancing Dashboard
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body" id="dashboard_body">
			<div class="row">
				<div class="col-md-1 text-right pr-0">
					<label id="tagdata"><?=!empty($datalist->tag227) ? $datalist->tag227 : 0;?></label>
				</div>
				<div class="col-md-1 pl-4">
					<label id="tagdata"><?=!empty($datalist->tag227) ? $datalist->tag228 : 0;?></label>
				</div>
				<div class="col-md-10"></div>
			</div>
			<div class="row mt-2" >
				<div class="col-md-3"></div>
				<div class="col-md-1 text-right pr-0 ">
					<label id="tagdata" class="mt-2" ><?=!empty($datalist->tag887) ? $datalist->tag887 : 0;?></label>
				</div>
				<div class="col-md-1 pl-4">
					<label id="tagdata" class="mt-2" ><?=!empty($datalist->tag888) ? $datalist->tag888 : 0;?></label>
				</div>
				<div class="col-md-7"></div>
			</div>
			<div class="row">
				<div class="col-md-8"></div>
				<div class="col-md-2 text-center">
					<label id="tagdata" style="font-size: 10px !important;margin-left: -50px;padding-top: 6px;" class="mr-2 mb-0" ><?=!empty($datalist->tag1084) ? $datalist->tag1084 : 0;?></label>
					<label id="tagdata" style="font-size: 10px !important;" class="mb-0" ><?=!empty($datalist->tag1085) ? $datalist->tag1085 : 0;?></label>
				</div>
				<div class="col-md-2"></div>
			</div>
			<div class="row">
				<div class="col-md-5"></div>
				<div class="col-md-2">
					<label id="tagdata" style="font-size: 10px !important;margin-left: 30px;padding-left: 1px;" class="mr-2 mb-0" ><?=!empty($datalist->tag1078) ? $datalist->tag1078 : 0;?></label>
					<label id="tagdata" style="font-size: 10px !important;" class="mb-0" ><?=!empty($datalist->tag1079) ? $datalist->tag1079 : 0;?></label>
				</div>
				<div class="col-md-1"></div>
				<div class="col-md-2 text-center">
					<label id="tagdata" style="font-size: 10px !important;margin-left: -50px;" class="mr-2 mb-0" ><?=!empty($datalist->tag1080) ? $datalist->tag1080 : 0;?></label>
					<label id="tagdata" style="font-size: 10px !important;" class="mb-0" ><?=!empty($datalist->tag1081) ? $datalist->tag1081 : 0;?></label>
				</div>
				<div class="col-md-2"></div>
			</div>
			<div class="row">
				<div class="col-md-2 text-center">
					<label id="tagdata" style="position: relative;top: -3px;font-size: 10px !important; margin-left: 48px;" ><?=!empty($datalist->tag229) ? $datalist->tag229 : 0;?></label>
					<label id="tagdata" style="position: relative;top: -3px;font-size: 10px !important;margin-left: 36px;" ><?=!empty($datalist->tag230) ? $datalist->tag230 : 0;?></label>
				</div>
				<div class="col-md-4">
					<label id="tagdata" style="position: relative;top: -3px;font-size: 10px !important; margin-left: 20px;" ><?=!empty($datalist->tag883) ? $datalist->tag883 : 0;?></label>
					<label id="tagdata" style="position: relative;top: -3px;font-size: 10px !important;margin-left: 14px;" ><?=!empty($datalist->tag884) ? $datalist->tag884 : 0;?></label>
					<label id="tagdata" style="font-size: 10px !important; margin-left: 27px;" ><?=!empty($datalist->tag889) ? $datalist->tag889 : 0;?></label>
					<label id="tagdata" style="font-size: 10px !important;margin-left: 12px;" ><?=!empty($datalist->tag890) ? $datalist->tag890 : 0;?></label>
					<label id="tagdata" style="font-size: 10px !important; margin-left: 27px;" ><?=!empty($datalist->tag891) ? $datalist->tag891 : 0;?></label>
					<label id="tagdata" style="font-size: 10px !important;margin-left: 14px;" ><?=!empty($datalist->tag892) ? $datalist->tag892 : 0;?></label>
				</div>
				<div class="col-md-2"></div>
				<div class="col-md-2 text-center">
					<label id="tagdata" style="margin-left: -50px;position: relative;top: -5px;font-size: 10px !important;" class="mr-2 mb-0" ><?=!empty($datalist->tag1086) ? $datalist->tag1086 : 0;?></label>
					<label id="tagdata" style="font-size: 10px !important;position: relative;top: -5px;" class="mb-0" ><?=!empty($datalist->tag1087) ? $datalist->tag1087 : 0;?></label>
				</div>
				<div class="col-md-2"></div>
			</div>
			<div class="row">
				<div class="col-md-8"></div>
				<div class="col-md-2 text-center">
					<label id="tagdata" style="position: relative;top: -6px;margin-left: -50px; font-size: 10px !important;" class="mr-2 mb-0" ><?=!empty($datalist->tag1082) ? $datalist->tag1082 : 0;?></label>
					<label id="tagdata" style="position: relative;top: -6px;font-size: 10px !important;" class="mb-0" ><?=!empty($datalist->tag1083) ? $datalist->tag1083 : 0;?></label>
				</div>
				<div class="col-md-2"></div>
			</div>
			<div class="row">
				<div class="col-md-8"></div>
				<div class="col-md-2 text-center">
					<label id="tagdata" style="margin-left: -28px; font-size: 10px !important;" class="mr-2 mb-0" ><?=!empty($datalist->tag1088) ? $datalist->tag1088 : 0;?></label>
					<label id="tagdata" style="font-size: 10px !important;" class="mb-0" ><?=!empty($datalist->tag1089) ? $datalist->tag1089 : 0;?></label>
				</div>
				<div class="col-md-2"></div>
			</div>
			<div class="row">
				<div class="col-md-3"></div>
				<div class="col-md-2 text-center mt-4">
					<label id="tagdata" style="margin-left: 92px;font-size: 10px !important;" class="mb-0" ><?=!empty($datalist->tag893) ? $datalist->tag893 : 0;?></label>
					<label id="tagdata" style="font-size: 10px !important;" class="mb-0" ><?=!empty($datalist->tag894) ? $datalist->tag894 : 0;?></label>
				</div>
				<div class="col-md-7"></div>
			</div>
			<div class="row mt-4">
				<div class="col-md-4"></div>
				<div class="col-md-2 text-center mt-4">
					<label id="tagdata" style="font-size: 10px !important;margin-left: 58px;" class="mb-0 mt-4" ><?=!empty($datalist->tag895) ? $datalist->tag895 : 0;?></label>
					<label id="tagdata" style="font-size: 10px !important;" class="mb-0 mt-4" ><?=!empty($datalist->tag896) ? $datalist->tag896 : 0;?></label>
				</div>
				<div class="col-md-2"></div>
				<div class="col-md-2 mt-2">
					<label id="tagdata" style="font-size: 10px !important;margin-left: 39px;" class="mb-0 mt-4" ><?=!empty($datalist->tag903) ? $datalist->tag903 : 0;?></label>
					<label id="tagdata" style="font-size: 10px !important;" class="mb-0 mt-4" ><?=!empty($datalist->tag904) ? $datalist->tag904 : 0;?></label>
				</div>
				<div class="col-md-2"></div>
			</div>
			<div class="row mt-2">
				<div class="col-md-2"></div>
				<div class="col-md-4">
					<label id="tagdata" style="font-size: 10px !important; margin-left: 30px;" ><?=!empty($datalist->tag885) ? $datalist->tag885 : 0;?></label>
					<label id="tagdata" style="font-size: 10px !important;margin-left: 14px;" ><?=!empty($datalist->tag886) ? $datalist->tag886 : 0;?></label>
					<label id="tagdata" style="font-size: 10px !important; margin-left: 40px;" ><?=!empty($datalist->tag901) ? $datalist->tag901 : 0;?></label>
					<label id="tagdata" style="font-size: 10px !important;margin-left: 12px;" ><?=!empty($datalist->tag902) ? $datalist->tag902 : 0;?></label>
					<label id="tagdata" style="font-size: 10px !important; margin-left: 32px;" ><?=!empty($datalist->tag897) ? $datalist->tag897 : 0;?></label>
					<label id="tagdata" style="font-size: 10px !important;margin-left: 14px;" ><?=!empty($datalist->tag898) ? $datalist->tag898 : 0;?></label>
				</div>
				<div class="col-md-2"></div>
				<div class="col-md-2"></div>
				<div class="col-md-2 text-center">
					<label id="tagdata" style="margin-left: -26px;position: relative;top: 7px;font-size: 10px !important;" class="mr-2 mb-0" ><?=!empty($datalist->tag905) ? $datalist->tag905 : 0;?></label>
					<label id="tagdata" style="font-size: 10px !important;position: relative;top: 7px;margin-left: 4px;" class="mb-0" ><?=!empty($datalist->tag906) ? $datalist->tag906 : 0;?></label>
				</div>
			</div>
			<div class="row mt-4">
				<div class="col-md-10"></div>
				<div class="col-md-2 text-right mt-2">
					<label id="tagdata" style="margin-left: -26px;font-size: 10px !important;" class="mr-2 mb-0" ><?=!empty($datalist->tag909) ? $datalist->tag909 : 0;?></label>
					<label id="tagdata" style="font-size: 10px !important;margin-left: 4px;" class="mb-0" ><?=!empty($datalist->tag910) ? $datalist->tag910 : 0;?></label>
				</div>
			</div>
			<div class="row ">
				<div class="col-md-9"></div>
				<div class="col-md-3 text-center mt-4">
					<label id="tagdata" style="font-size: 10px !important;margin-left: 135px;" class="mb-0" ><?=!empty($datalist->tag1074) ? $datalist->tag1074 : 0;?></label>
					<label id="tagdata" style="font-size: 10px !important; margin-left: 25px;" class="mb-0" ><?=!empty($datalist->tag1075) ? $datalist->tag1075 : 0;?></label>
				</div>
			</div>
			<div class="row">
				<div class="col-md-10"></div>
				<div class="col-md-2 text-right">
					<label id="tagdata" style="margin-left: -26px;font-size: 10px !important;" class="mr-2 mb-0" ><?=!empty($datalist->tag1074) ? $datalist->tag1074 : 0;?></label>
					<label id="tagdata" style="font-size: 10px !important;margin-left: 4px;" class="mb-0" ><?=!empty($datalist->tag1075) ? $datalist->tag1075 : 0;?></label>
				</div>
			</div>
			<br><br>
			<div class="row mt-2">
				<div class="col-md-2"></div>
				<div class="col-md-4">
					<label id="tagdata" style="font-size: 10px !important; margin-left: 18px;" ><?=!empty($datalist->tag885) ? $datalist->tag885 : 0;?></label>
					<label id="tagdata" style="font-size: 10px !important;margin-left: 14px;" ><?=!empty($datalist->tag886) ? $datalist->tag886 : 0;?></label>
				</div>
				<div class="col-md-6"></div>
			</div><br><br>
			<div class="row">
				<div class="col-md-8"></div>
				<div class="col-md-2">
					<label id="tagdata" style="font-size: 10px !important; margin-left: -5px;" ><?=!empty($datalist->tag879) ? $datalist->tag879 : 0;?></label>
					<label id="tagdata" style="font-size: 10px !important;margin-left: 14px;" ><?=!empty($datalist->tag880) ? $datalist->tag880 : 0;?></label>
				</div>
				<div class="col-md-2"></div>
			</div>
			<br>
			<div class="row mt-3">
				<div class="col-md-6"></div>
				<div class="col-md-2">
					<label id="tagdata" style="font-size: 10px !important; margin-left: 3px;" ><?=!empty($datalist->tag873) ? $datalist->tag873 : 0;?></label>
					<label id="tagdata" style="font-size: 10px !important;margin-left: 14px;" ><?=!empty($datalist->tag874) ? $datalist->tag874 : 0;?></label>
				</div>
				<div class="col-md-4"></div>
			</div>
			<br>
			<div class="row mt-2">
				<div class="col-md-6"></div>
				<div class="col-md-2">
					<label id="tagdata" style="font-size: 10px !important; margin-left: 3px;" ><?=!empty($datalist->tag875) ? $datalist->tag875 : 0;?></label>
					<label id="tagdata" style="font-size: 10px !important;margin-left: 14px;" ><?=!empty($datalist->tag876) ? $datalist->tag876 : 0;?></label>
				</div>
				<div class="col-md-4"></div>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
