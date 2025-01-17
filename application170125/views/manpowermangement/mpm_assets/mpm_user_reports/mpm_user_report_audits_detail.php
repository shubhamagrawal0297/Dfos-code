<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>
<?php $this->load->view("layout/header");?>
<style type="text/css">
    .NotokPoint{
        color:red;
    }
    .OkNAPoint{
        color:green;
    }
</style>
<div class="m-content">
        <div class="m-portlet m-portlet--mobile">
            <div class="m-portlet__body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <a href="<?=$_SERVER['HTTP_REFERER'];?>" class="btn btn-default">Back</a>
                    </div>
                </div>
                <div id="divAudits" class="table-responsive">
                    <div class="form-group">
                        <span class="btn btn-blueButton resetFilter">Reset</span>
                    </div>
                    <table class="table table-striped table-bordered table-hover" id="html_table" width="100%">
                        <thead>
                            <tr>
                                <th title="Field #2">
                                    Question
                                </th>
                                <th>
                                    Answer
                                </th>
                                <th>
                                    Remark
                                </th>
                                <th>
                                    Description
                                </th>
                                <th>
                                    Score
                                </th>
                                <th>
                                    Answer Image
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                if(isset($audits_detail) && $audits_detail !=''){
                                    foreach ($audits_detail as $key => $value) {
                                        $tr_color_class = $value->ans_option_note == 'NotOk' ? 'NotokPoint' : 'OkNAPoint';
                            ?>
                            <tr>
                                <td class="<?=$tr_color_class;?>">
                                    <?=$value->question_name;?>
                                </td>
                                <td>
                                    <?=$value->answer;?>
                                </td>
                                <td>
                                    <?=$value->answer_remark;?>
                                </td>
                                <td>
                                    <?=$value->answer_description;?>
                                </td>
                                <td>
                                    <?=$value->is_scoring_value_comment;?>
                                </td>
                                <td>
                                    <?php if($value->answer_image !=''){ ?>
                                        <img style="border: 1px solid black;" src="<?=$value->answer_image;?>" width="100" height="100">
                                    <?php } ?>
                                </td>
                            </tr>
                            <?php
                                    }
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
    var myTable;
    $(document).ready(function() {
      myTable = $("#html_table").DataTable();
    });
    $(document).on('click', '.resetFilter', function(){
        $('#html_table').DataTable().destroy();

        $("#html_table").DataTable({
            order: [],
          });
    });
</script>