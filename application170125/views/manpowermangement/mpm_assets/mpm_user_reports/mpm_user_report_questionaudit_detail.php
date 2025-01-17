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
                                    Answer answer
                                </th>
                                <th>
                                    Remark
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                if(isset($questionaudit_detail) && $questionaudit_detail !=''){
                                    foreach ($questionaudit_detail as $key => $value) {
                            ?>
                            <tr>
                                <td>
                                    <?=$value->question_name;?>
                                </td>
                                <td>
                                    <?=$value->answer;?>
                                </td>
                                <td>
                                    <?=$value->answer_remark;?>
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