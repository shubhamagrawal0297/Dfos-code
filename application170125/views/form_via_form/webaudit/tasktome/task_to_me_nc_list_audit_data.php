<?php
if ($nc_list) {
    foreach ($nc_list as $data) { ?>
        <div class="col-md-6 mt-2 ">
            <a href="<?= site_url(); ?>admin/web/formviaform/tasktome/nc-audit-list-detail/<?= $data->audit_id ?>" class="card-link">
                <div class="card">
                    <?php
                    //@kiran@30072024#ncsecondaryclosure
                    $statusClass = "";
                    if ($data->task_status == 2) {
                        $statusClass = "completed";
                    } elseif ($data->task_status == 1 || $data->task_status == 0) {
                        $statusClass = "pending";
                    } elseif ($data->task_status == 3) {
                        $statusClass = "disable";
                    }
                    //end//@kiran@30072024#ncsecondaryclosure
                    ?>
                    <div class="card-body <?= $statusClass ?>" style='<?= ($data->process_cate_auditcolor != "" ? "background-color:$data->process_cate_auditcolor;" : "") ?>'>
                        <h4 class="card-title"><?= $data->form_name ?></h4>
                        <p class="card-text">
                            <?php if ($data->resource_name) { ?>
                                <strong><?= $data->resource_label ?></strong> <?= $data->resource_name ?><br>
                            <?php } ?>

                            <?php if ($data->sku_name) { ?>
                                <strong><?= $data->sku_label ?></strong> <?= $data->sku_name ?><br>
                            <?php } ?>

                            <?php if (isset($dynamic_labels->proxy_date_list) && $data->proxyDate) { #@mitesh@04092024 ?>
                                <strong><?= $dynamic_labels->proxy_date_list ?></strong> <?= $data->proxyDate ?><br>
                            <?php } ?>

                            <?php if ($data->answer) { ?>
                                <strong><?= $dynamic_labels->app_answer ?></strong> <?= $data->answer ?><br>
                            <?php } ?>

                            <?php if (isset($dynamic_labels->ticket_no_list)) { ?>
                                <strong><?= $dynamic_labels->ticket_no_list ?></strong> <?= $data->fvf_main_audit_id ?> <br>
                            <?php } ?>

                            <?php if (isset($dynamic_labels->submitted_by_list)) { ?>
                                <strong><?= $dynamic_labels->submitted_by_list ?></strong> <?= $data->audited_by ?> <br>
                            <?php } ?>

                            <?php if (isset($dynamic_labels->audit_date_list)) { ?>
                                <strong><?= $dynamic_labels->audit_date_list ?></strong> <?= (new DateTime($data->audit_date))->format('d F Y \a\t h:i a') ?>
                            <?php } ?>
                        </p>
                    </div>
                </div>
            </a>
        </div>
    <?php }
} else {
    ?>
    <div class="col-md-12">
        <p>
        <h4>No record found</h4>
        </p>
    </div>
<?php } ?>