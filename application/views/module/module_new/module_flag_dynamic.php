<!-- By Maulik 13Mar2024 Created for module flag -->
<?php
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$this->load->view("layout/header");
?>
<style>
    #sample_1 thead tr th {
        width: 20% !important;
        background-color: #f2f3f8;
        color: #4d4949;
    }

    #sample_1 thead tr th,
    #sample_1 tbody tr td {
        font-size: 15px;
        padding: 10px;
    }
</style>
<link href="<?= site_url(); ?>assets/externaljscss/jquery/jquery-ui.css" rel="stylesheet">

<div class="m-content">
    <a href="<?= site_url() ?>admin/module/list/controls/<?= $module_id ?>" class="btn btn-secondary mb-2">Back</a>
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <span class="m-portlet__head-icon m--hide"><i class="la la-gear"></i></span>
                    <h3 class="m-portlet__head-text">Module Flag</h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <?php $this->load->view("layout/flash_messages"); ?>
            <form method="post" action="<?= site_url(); ?>admin/module/dynamiclabelstore">
                <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                <input type="hidden" name="module_id" value="<?= $module_id; ?>">
                <input type="hidden" name="label_type" value="2">

                <div class="table-responsive" style="overflow: hidden;">
                    <table class="table table-bordered display nowrap" id="sample_1" style="width:100%;">
                        <thead>
                            <tr>
                                <th>Label Name</th>
                                <!-- <th>Web Name</th> -->
                                <th>App Name</th>
                                <th class="isvisible">Is Display</th>
                                <!-- <th>Edit Row</th> -->
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dynamic_labels as $key => $value) : ?>
                                <tr>
                                    <input type="hidden" name="id[]" value="<?= $value->id; ?>">
                                    <td><?= $value->label_name ?> (<?= $value->label_description ?>)</td>
                                    <!-- <td>
                                        <input type="text" class="form-control" name="web_name[<?= $value->id; ?>]" value="<?= $value->web_name ? $value->web_name : $value->label_name; ?>">
                                    </td> -->
                                    <td>
                                        <!-- <input type="text" class="form-control" name="app_name[<?= $value->id; ?>]" value="<?= $value->app_name ? $value->app_name : $value->label_name; ?>"> -->
                                        <input type="text" class="form-control" name="app_name[<?= $value->id ?? 'new'; ?>]" value="<?= isset($value->dynamic_label_modulwise_id) ? $value->app_name : $value->label_name; ?>"> <!-- @maulik@19092924 - ##show blank values if text is removed and when new module is created then default text will show -->
                                    </td>
                                    <td class="isvisible">
                                        <?php if ($value->is_on_off == 1) : ?>
                                            <?php
                                            //@kiran@22072025#areainActivityTTm
                                            $defaultOffSlugArray = array("area_activity_ttm_list");
                                            ?>
                                            <input data-switch="true" class="toggle-switch" type="checkbox" data-on-text="On" data-off-text="Off" name="is_column_display[<?= $value->id; ?>]" value="1" <?= 
                                                $value->is_column_display || (!$value->dynamic_label_modulwise_id && !in_array($value->label_slug,$defaultOffSlugArray)) ? "checked" : "";
                                            ?> style="width: 20px;height: 20px;" data-on-color="brand">

                                            <!-- <input type="checkbox" name="is_column_display[<?= $value->id; ?>]" value="1" <?= $value->is_column_display || !$value->dynamic_label_modulwise_id ? "checked" : ""; ?> style="width: 20px;height: 20px;"> -->
                                        <?php else : ?>
                                            <input type="hidden" name="is_column_display[<?= $value->id; ?>]" value="1">
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($dynamic_labels)) : ?>
                                <tr>
                                    <td colspan="5" style="text-align: center;">No data found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php if (!empty($dynamic_labels)) : ?>
                    <button type="submit" class="btn btn-primary">Submit</button>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>


<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>

<script type="text/javascript">
    $(document).ready(function() {
        $(".toggle-switch").bootstrapSwitch();
    });
</script>