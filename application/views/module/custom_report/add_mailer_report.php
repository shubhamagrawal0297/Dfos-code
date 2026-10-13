<?php
$this->load->view("layout/header");
?>
<style type="text/css">
    table.dynamicTable>thead {
        border: 0;
        background: rgb(17, 28, 49) !important;
        color: white;
        vertical-align: middle;
    }

    table.dynamicTable thead th {
        /*border: 0;*/
        background: rgb(17, 28, 49) !important;
        color: white;
        vertical-align: middle;
    }

    .dt-buttons {
        right: 0px !important;
    }
</style>
<div class="m-content">

    <?php $this->load->view('module/module_new/module_header'); ?>
    <?php $this->load->view('module/module_new/module_sub_header'); ?>
    <br>
    <h4 style="text-align: center;color: darkblue;"><?= (!empty($moduleData) ? $moduleData->module_name : ''); ?><div>
    </h4>
    <a href="<?= site_url(); ?>admin/module/list/controls/<?= $module_id ?>" class="btn btn-white mb-2 ml-0">Back</a>

    <!-- Mainform infra start -->
    <div class="m-portlet__body pt-0 bg-white mt-20 rounded-12">

        <div class="m-portlet m-portlet--tab">

            <div class="m-portlet__head">
                <div class="m-portlet__head-caption">
                    <div class="m-portlet__head-title">
                        <span class="m-portlet__head-icon m--hide">
                            <i class="la la-gear"></i>
                        </span>
                        <h3 class="m-portlet__head-text">
                            Auto Mailer Report
                        </h3>
                    </div>
                </div>
            </div>
            <?php $this->load->view("layout/flash_messages"); ?>

            <form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?= site_url('admin/module/ModuleController/addMailReport') ?>">

                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

                <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                <input type="hidden" name="id" value="<?= (!empty($edit_data) && $edit_data->id != '' ? $edit_data->id : ''); ?>">

                <div class="m-portlet__body  mt-5">
                    <div class="col-md-12 row">
                        <div class="form-group col-md-12">
                            <div class="m-radio-inline">
                                <label for="report_name">Report Type </label>&nbsp;&nbsp;
                                <label class="m-radio">
                                    <input type="radio" name="report_type" value="1" <?= (!empty($edit_data->report_type) && $edit_data->report_type == '1' ? 'checked' : empty($edit_data) ? 'checked' : ''); ?>>
                                    Performance Report
                                    <span></span>
                                </label>
                                <label class="m-radio">
                                    <input type="radio" name="report_type" value="2" <?= (!empty($edit_data->report_type) && $edit_data->report_type == '2' ? 'checked' : ''); ?>>
                                    SPC Report
                                    <span></span>
                                </label>
                                <label class="m-radio">
                                    <input type="radio" name="report_type" value="3" <?= (!empty($edit_data->report_type) && $edit_data->report_type == '3' ? 'checked' : ''); ?>>
                                    Boolean Report
                                    <span></span>
                                </label>
                                <label class="m-radio">
                                    <input type="radio" name="report_type" value="4" <?= (!empty($edit_data->report_type) && $edit_data->report_type == '4' ? 'checked' : ''); ?>>
                                    Live Data Report
                                    <span></span>
                                </label>
                            </div>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="report_name">Email-Subject</label>
                            <input type="text" class="form-control m-input" name="subject_name" value="<?= (!empty($edit_data) && $edit_data->subject_name != '' ? $edit_data->subject_name : ''); ?>" style="width:100%;" placeholder="Email-Subject">
                        </div>
                        <div class="form-group col-md-12">
                            <label for="body_content">Email body content</label>
                            <input type="text" class="form-control m-input" name="body_content" value="<?= (!empty($edit_data) && $edit_data->body_content != '' ? $edit_data->body_content : ''); ?>" placeholder="Email body content">
                        </div>
                        <div class="form-group col-md-12">
                            <table class="table table-bordered" id="table_dynamic">
                                <thead>
                                    <tr>
                                        <th>Resource</th>
                                        <th>Tags</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <body>
                                    <?php if (!empty($edit_data_resource)) {
                                        $icount = 0;
                                        foreach ($edit_data_resource as $rk => $rval) {
                                            $icount++;
                                            // if(!empty($condition_array)){

                                            $tagListt = $this->ModuleModel->get_data_by_id("ank_tags", "resource_id", $rval->resource_id, "", $condition_array);
                                            // echo $this->db->last_query();
                                            // }else{
                                            // $tagListt = array();
                                            // }
                                    ?>
                                            <tr>
                                                <td>
                                                    <input type="hidden" value="<?= $rval->id; ?>" name="edit_id[<?= $icount; ?>]">
                                                    <select class="form-control m-input dynamicResource" name="resource_id[<?= $icount; ?>]" id="resource_id" onchange="functionChangeTag(this,<?= $rk; ?>)" style="width: 65%;">
                                                        <option value="">Select Resource</option>
                                                        <?php if (!empty($resource_list)) : ?>
                                                            <?php foreach ($resource_list as $rkey => $rrow) : ?>
                                                                <option value="<?= $rrow->location_id; ?>" <?= (!empty($rval) && $rval->resource_id == $rrow->location_id ? 'selected' : ''); ?>><?= $rrow->location_id; ?> - <?= $rrow->location_name; ?></option>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-control m-input m-select2 DynamicSelect2" name="tag_id[<?= $icount; ?>][]" id="tag_id_<?= $icount; ?>" multiple style="width: 100%;">
                                                        <?php if (!empty($tagListt)) : ?>
                                                            <?php if (!empty($rval) && $rval->tag_ids != '') {
                                                                $tagids = explode(",", $rval->tag_ids);
                                                            } else {
                                                                $tagids = array();
                                                            } ?>
                                                            <?php foreach ($tagListt as $tag_key => $tag_row) : ?>
                                                                <option value="<?= $tag_row->tag_id; ?>" <?= (!empty($edit_data) && in_array($tag_row->tag_id, $tagids) ? 'selected' : ''); ?>><?= $tag_row->tag_type; ?></option>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    </select>
                                                </td>
                                                <td>
                                                    <img src="<?= site_url(); ?>assets/image_used/module_control/trash.png" class="remove_kpi" data-id="<?= (!empty($rval->id) ? $rval->id : ''); ?>" data-rel="checkboxOptionTable" width="16px" style="margin-right: 4px;">

                                                    <!-- <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 remove_kpi" data-id="<?= (!empty($rval->id) ? $rval->id : ''); ?>" data-rel="checkboxOptionTable"></i> -->
                                                </td>
                                            </tr>
                                        <?php
                                        }
                                    } else { ?>
                                        <tr>
                                            <td>
                                                <select class="form-control m-input dynamicResource" name="resource_id[]" id="resource_id" onchange="functionChangeTag(this,0)" style="width: 65%;">
                                                    <option value="">Select Resource</option>
                                                    <?php if (!empty($resource_list)) : ?>
                                                        <?php foreach ($resource_list as $rkey => $rrow) : ?>
                                                            <option value="<?= $rrow->location_id; ?>" <?= (!empty($edit_data->resource_id) && $edit_data->resource_id == $rrow->location_id ? 'selected' : ''); ?>><?= $rrow->location_id; ?> - <?= $rrow->location_name; ?></option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-control m-input m-select2 DynamicSelect2" name="tag_id[0][]" id="tag_id_0" multiple style="width: 100%;">
                                                    <?php if (!empty($tagList)) : ?>
                                                        <?php if (!empty($edit_data) && $edit_data->tag_ids != '') {
                                                            $tagids = explode(",", $edit_data->tag_ids);
                                                        } else {
                                                            $tagids = array();
                                                        } ?>
                                                        <?php foreach ($tagList as $tag_key => $tag_row) : ?>
                                                            <option value="<?= $tag_row->tag_id; ?>" <?= (!empty($edit_data) && in_array($tag_row->tag_id, $tagids) ? 'selected' : ''); ?>><?= $tag_row->tag_type; ?></option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                            </td>
                                            <td>

                                                <img src="<?= site_url(); ?>assets/image_used/module_control/trash.png" class="remove_kpi" data-rel="checkboxOptionTable" width="16px" style="margin-right: 4px;">

                                                <!-- <i style="float: left;cursor: pointer;" class="fa fa-close ml-3 " ></i> -->
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </body>
                            </table>
                            <div class="group-btn" style="text-align: right;margin-top: 15px;">
                                <button type="button" class="btn btn-white addNewKpiRow" data-rel="checkboxOptionTable" style="border: 1px solid #6C7D91; border-radius: 6px;"><img src="<?= site_url(); ?>assets/image_used/Group 1182.svg" width="16px" style="margin-right: 4px;">Add New Value</button>
                            </div>
                        </div>

                        <!--   <div class="form-group col-md-12">
                                <label for="resource_id">Select Resource</label>
                                <select class="form-control m-input m-select2 resource_id" name="resource_id" id="resource_id" >
                                    <?php if (!empty($resource_list)) : ?>
                                        <?php foreach ($resource_list as $rkey => $rrow) : ?>
                                            <option value="<?= $rrow->location_id; ?>" <?= (!empty($edit_data->resource_id) && $edit_data->resource_id == $rrow->location_id ? 'selected' : ''); ?> ><?= $rrow->location_id; ?> - <?= $rrow->location_name; ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div> -->
                        <div class="form-group col-md-12" id="mainTag" style="display:<?= (!empty($edit_data->report_type) && $edit_data->report_type == '3' ? 'none' : 'block'); ?>">
                            <!--    <label for="tag_id">Select Tags</label>
                                <select class="form-control m-input m-select2 tag_id" name="tag_id[]" id="tag_id" multiple >
                                    <?php if (!empty($tagList)) : ?>
                                        <?php if (!empty($edit_data) && $edit_data->tag_ids != '') {
                                            $tagids = explode(",", $edit_data->tag_ids);
                                        } else {
                                            $tagids = array();
                                        } ?>
                                        <?php foreach ($tagList as $tag_key => $tag_row) : ?>
                                            <option value="<?= $tag_row->tag_id; ?>" <?= (!empty($edit_data) && in_array($tag_row->tag_id, $tagids) ? 'selected' : ''); ?> ><?= $tag_row->tag_type; ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select> -->
                        </div>
                        <div class="form-group col-md-12" id="replaceTag" style="display:<?= (!empty($edit_data->report_type) && $edit_data->report_type == '3' ? 'block' : 'none'); ?>">
                            <label for="tag_id">Select Tags</label>
                            <select class="form-control m-input" name="tag_id_new" id="tag_id_new">
                                <option value="">---Select Tag---</option>
                                <?php if (!empty($tagList)) : ?>
                                    <?php foreach ($tagList as $tag_key => $tag_row) : ?>
                                        <option value="<?= $tag_row->tag_id; ?>" <?= (!empty($edit_data) && $edit_data->tag_ids  == $tag_row->tag_id ? 'selected' : ''); ?>><?= $tag_row->tag_type; ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="form-group col-md-12">
                            <label for="user_ids">Select Users</label>
                            <select class="form-control m-input m-select2" name="user_ids[]" id="user_ids" multiple>
                                <?php if (!empty($userlist)) : ?>
                                    <?php if (!empty($edit_data) && $edit_data->user_ids != '') {
                                        $userids = explode(",", $edit_data->user_ids);
                                    } else {
                                        $userids = array();
                                    } ?>
                                    <?php foreach ($userlist as $ukey => $uval) : ?>
                                        <option value="<?= $uval->user_id; ?>" <?= (!empty($edit_data) && in_array($uval->user_id, $userids) ? 'selected' : ''); ?>><?= $uval->firstname; ?> <?= $uval->lastname; ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                    </div>
                    <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                            <div class="row">
                                <div class="col-md-12 mt-3">
                                    <button type="Submit" class="btn btn-success ">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

    </div>
    <!-- infat end -->
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <div id="questionListFilter" class="table-responsive">
                <div class="form-group">
                    <span class="btn btn-white  resetFilter" style="margin-top:10px;">Reset</span>
                </div>
                <div class="table-responsive">
                    <table id="sample_1" class="table table-bordered display nowrap" style="width:100%;">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Subject</th>
                                <th>Resource Name</th>
                                <th>body content</th>
                                <th>Users</th>
                                <!-- <th>Tags</th> -->
                                <th width="15%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($dataList)) : $i_counter = 0; ?>
                                <?php foreach ($dataList as $key => $row) : ?>
                                    <?php
                                    $resourceList = $this->Sitefunction->getIdWiseDataAllData("tbl_auto_mailer_tag", "report_id", $row->id);
                                    $location_name = "";
                                    if ($resourceList) {
                                        $iindex = 0;
                                        foreach ($resourceList as $rkey => $rvalue) {
                                            $iindex++;
                                            $resource_data = $this->Sitefunction->getIdWiseData("locations", "location_id", $rvalue->resource_id);
                                            if ($iindex >= count($resourceList)) {
                                                $location_name .= $resource_data->location_name;
                                            } else {
                                                $location_name .= $resource_data->location_name . ',';
                                            }
                                        }
                                    }
                                    $i_counter++;
                                    $userids = !empty($row->user_ids) ? explode(",", $row->user_ids) : array();
                                    // $tagids = !empty($row->tag_ids) ? explode(",",$row->tag_ids) : array();
                                    // $tagname_list = "";
                                    $username_list = "";
                                    if (!empty($userids)) {
                                        $tot_users = count($userids);
                                        $iuser = 1;
                                        foreach ($userids as $uk => $uv) {
                                            $user = $this->Sitefunction->getIdWiseData("users", "user_id", $uv);
                                            if (!empty($user)) {
                                                if ($tot_users == $iuser) {
                                                    $username_list .= $user->firstname . ' ' . $user->$user->firstname;
                                                } else {
                                                    $username_list .= $user->firstname . ' ' . $user->$user->firstname . ',';
                                                }
                                            }
                                            $iuser++;
                                        }
                                    }
                                    // if(!empty($tagids)){
                                    //     $tot_tag = count($tagids);
                                    //     $itag = 1;
                                    //     foreach ($tagids as $tk => $tv) {
                                    //         $tags = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$tv);
                                    //         if(!empty($tags)){
                                    //             if($tot_tag == $itag){
                                    //                 $tagname_list .= $tags->tag_type;
                                    //             }else{
                                    //                 $tagname_list .= $tags->tag_type.',';
                                    //             }
                                    //         }
                                    //         $itag++;
                                    //     }
                                    // }
                                    ?>
                                    <tr>
                                        <td><?= $row->id; ?></td>
                                        <td><?= $row->subject_name; ?></td>
                                        <td><?= $location_name; ?></td>
                                        <td><?= $row->body_content; ?></td>
                                        <td><?= $username_list; ?></td>
                                        <td width="15%">
                                            <a class="btn action_btn" href="<?= site_url(); ?>admin/module/auto/mailer/report/send/<?= $row->module_id; ?>?report_id=<?= $row->id; ?>"><i class="flaticon-edit-1"></i></a>
                                            <a class="btn action_btn" href="<?= site_url('admin/module/ModuleController/deleteMailReport'); ?>?report_id=<?= $row->id; ?>" onclick="return confirm('Are you sure want to delete?')"><i class="fa fa-trash-o"></i></a>
                                            <a class="btn action_btn" title="Send Mail" href="<?= site_url('cronjob/auto/mail/report/send'); ?>?report_id=<?= $row->id; ?>&action=webview"><i class="fa fa-envelope" aria-hidden="true"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <!--end: Datatable -->
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<?php $this->load->view("layout/newDesignJsCss"); ?>
<script type="text/javascript" src="<?= site_url(); ?>assets/externaljscss/jquery/jquery.serializejson.min.js"> </script>
<script src="<?= site_url(); ?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    $('#tag_id').select2({
        placeholder: "Select Tags"
    });
    $(".DynamicSelect2").select2({
        placeholder: "Select Tags"
    });

    // $('#tag_id_new').select2({
    //     placeholder:"Select Tag"
    // });
    $('#user_ids').select2({
        placeholder: "Select Users"
    });
    // $('.resource_id').select2({
    //     placeholder:"Select Resource"
    // });
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [{
                extend: 'excel',
                text: 'Export'
            } //'excel'
        ],
        "language": {
            "search": '<img src="<?= site_url(); ?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
        aoColumnDefs: [{
            bSortable: false,
            aTargets: [-1]
        }]
    });
    $(document).on('click', '.resetFilter', function() {
        $('#sample_1').DataTable().destroy();

        $("#sample_1").DataTable({
            dom: 'Bfrtip',
            order: [],
            buttons: [{
                    extend: 'excel',
                    text: 'Export'
                } //'excel'
            ],
            aoColumnDefs: [{
                bSortable: false,
                aTargets: [-1]
            }]
        });
    });
</script>
<script type="text/javascript">
    <?php if (!empty($edit_data_resource)) { ?>
        var q_countar = "<?= count($edit_data_resource); ?>";
    <?php } else { ?>
        var q_countar = 0;
    <?php } ?>
    $(".addNewKpiRow").click(function() {
        q_countar++;
        var row_html = '<tr>' +
            '<td>' +
            '<select class="form-control m-input dynamicResource" name="resource_id[]" id="resource_id" style="width: 65%;" onchange="functionChangeTag(this,' + q_countar + ')">' +
            '<option value="">Select Resource</option>' +
            '<?php if (!empty($resource_list)) : ?><?php foreach ($resource_list as $rkey => $rrow) : ?>' +
            '<option value="<?= $rrow->location_id; ?>" <?= (!empty($edit_data->resource_id) && $edit_data->resource_id == $rrow->location_id ? "selected" : ""); ?> ><?= $rrow->location_id; ?> - <?= $rrow->location_name; ?></option>' +
            '<?php endforeach; ?><?php endif; ?>' +
            '</select>' +
            '</td>' +
            '<td>' +
            '<select class="form-control m-input m-select2 DynamicSelect2" name="tag_id[' + q_countar + '][]" id="tag_id_' + q_countar + '" multiple style="width: 100%;"></select>' +
            '</td>' +
            '<td>' +
            '<img src="<?= site_url(); ?>assets/image_used/module_control/trash.png" class="remove_kpi" data-rel="checkboxOptionTable" width="16px" style="margin-right: 4px;">' +
            '</td>' +
            '</tr>';

        $("#table_dynamic").append(row_html);
        $(".DynamicSelect2").select2();
    });
    $("#table_dynamic").on('click', '.remove_kpi', function() {
        var id = $(this).attr("data-id");
        if (typeof id != 'undefined' && id != '') {
            var confirm_action = confirm("Are you sure to delete!");
            if (confirm_action == true) {
                $(this).parent().parent().remove();
                removeResourceTag(id);
            } else {
                return false;
            }
        } else {
            $(this).parent().parent().remove();
        }
    });

    function removeResourceTag(id) {
        $.ajax({
            type: 'get',
            url: site_url + "admin/module/ModuleController/removeResourcesTagList",
            data: {
                id: id
            },
            success: function(data) {

            }
        });
    }

    function functionChangeTag(item, index_count = 0) {
        var resource_id = $(item).val();
        var tgId = "#tag_id_" + index_count;
        var report_type = $('input[name=report_type]:checked').val();
        $.ajax({
            url: site_url + "admin/module/ModuleController/resourceWisecounterTagList",
            type: 'GET',
            data: {
                resource_id: resource_id,
                report_type: report_type
            },
            cache: false,
            timeout: 20000,
            success: function(data) {
                $(tgId).find('option').remove();
                // $(tgId).append($("<option></option>").attr("value",'').text("---Select Tag---"));                        
                if (data && data != '' && data != 'false') {
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) {
                        $(tgId).append($("<option></option>").attr("value", value.tag_id).text(value.tag_type));
                    });
                }
            },
            error: function(request, error) {
                $("#loading_ajax").hide();
                return;
            }
        });
        return false;
    }
</script>
<!-- end -->
<script type="text/javascript">
    // $("#resource_id").on("change",function(){
    // var resource_id = $(this).val();
    // alert(resource_id);
    // functionGetResourceWiseTagList(resource_id);

    // });
    function functionGetResourceWiseTagList(resource_id = 0) {
        var report_type = $('input[name=report_type]:checked').val();
        $.ajax({
            url: site_url + "admin/module/ModuleController/resourceWisecounterTagList",
            type: 'GET',
            data: {
                resource_id: resource_id,
                report_type: report_type
            },
            cache: false,
            timeout: 20000,
            success: function(data) {
                $("#tag_id").find('option').remove();
                $("#tag_id_new").find('option').remove();
                $("#tag_id").append($("<option></option>").attr("value", '').text("---Select Tag---"));
                $("#tag_id_new").append($("<option></option>").attr("value", '').text("---Select Tag---"));
                if (data && data != '' && data != 'false') {
                    var data = JSON.parse(data);
                    $.each(data, function(key, value) {
                        $("#tag_id").append($("<option></option>").attr("value", value.tag_id).text(value.tag_type));
                        $("#tag_id_new").append($("<option></option>").attr("value", value.tag_id).text(value.tag_type));
                    });
                }
            },
            error: function(request, error) {
                $("#loading_ajax").hide();
                return;
            }
        });
        return false;
    }
    $('input[type=radio][name=report_type]').change(function() {
        var reporttype = $(this).val();
        $(".DynamicSelect2").find('option').remove();
        $(".dynamicResource").val("");
        // if(reporttype == "3"){
        //     $("#replaceTag").show();
        //     $("#mainTag").hide();
        // }else{
        //     $("#replaceTag").hide();
        //     $("#mainTag").show();
        // }
        // $.ajax({
        //     url : site_url+"admin/module/ModuleController/getResourceListcompanywisee",
        //     type : 'GET',
        //     data : {},
        //     cache: false,
        //     timeout: 20000,
        //     success : function(data) { 
        //         $("#tag_id").find('option').remove();
        //         $("#tag_id_new").find('option').remove();
        //         $("#tag_id").append($("<option></option>").attr("value",'').text("---Select Tag---"));              
        //         $("#tag_id_new").append($("<option></option>").attr("value",'').text("---Select Tag---"));  
        //         $(".dynamicResource").find('option').remove();
        //         $(".dynamicResource").append($("<option></option>").attr("value",'').text("---Select Resource---"));
        //         if(data && data !='' && data !='false'){
        //             var data = JSON.parse(data);
        //             $.each(data, function(key, value) {   
        //                 $("dynamicResource").append($("<option></option>").attr("value",value.location_id).text(value.location_name)); 
        //             });
        //         }
        //     },
        //     error : function(request,error)
        //     {
        //         $("#loading_ajax").hide();
        //         return;
        //     }
        // });
        // return false;
    });
</script>