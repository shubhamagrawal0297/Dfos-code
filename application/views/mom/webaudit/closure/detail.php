<?php 
$this->load->view("layout/header");
?>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head row">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Meeting Closure Detail
                            </h3>
                        </div>
                    </div>
                </div>

                <div class="m-portlet__body">
                    <div class="row col-md-12">
                        <div class="col-md-12">
                            <div class="closure-detail">
                                <div>
                                    <p><strong>Meeting Name</strong> : <?=$meeting_data->meeting_name;?></p>
                                </div>
                                <div>
                                    <p><strong>Project Name : </strong> <?=$meeting_data->project_name;?></p>
                                </div>
                                <div>
                                    <p><strong>Meeting Closed By : </strong> <?=$meeting_data->meeting_closed_by;?></p>
                                </div>
                                <div>
                                    <p><strong>Remark : </strong> <?=$meeting_data->remark;?></p>
                                </div>
                                <div>
                                    <p><strong>Document : </strong>
                                        <?php if($meeting_data->closure_document):?>
                                        <a href="<?=$meeting_data->closure_document;?>">Click here to view</a>
                                        <?php endif;?>
                                </div>
                                <div class="attendance">
                                    <label><strong>Meeting Attendance</strong></label>
                                    <table class="table table-bordered">
                                    <?php foreach($meeting_data->meeting_users as $mtng_user):?>
                                        <tr>
                                            <td><?=$mtng_user->name;?></td>
                                            <td><?=$mtng_user->is_present_label ?? "tset";?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>