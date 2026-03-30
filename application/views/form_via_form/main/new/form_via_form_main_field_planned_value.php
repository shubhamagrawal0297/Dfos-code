<?php 
$this->load->view("layout/header");
?>
<style type="text/css">
    .alert-danger{
        font-size: 15px;
    }
</style>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <a class="btn btn-secondary mb-2" href="<?=site_url();?>admin/formviaform/main/field/sections-questions/<?=$question_data->fvf_main_form_id;?>/<?=$question_data->fvf_section_id;?>">Back</a>
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Question Monthly Planned Value : <?=$question_data->fvf_main_field_name;?>
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <div class="col-md-4">
                        <label>Year</label>
                        <select class="form-control" id="FilterYear">
                            <?php foreach($years as $year): ?>
                                <option value="<?=$year;?>" <?=$current_year == $year ? "selected" : "";?>><?=$year;?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="reportColumns col-md-12 mt-3">
                        <form method="post" action="<?=site_url();?>admin/formviaform/main/field/planned-value-store">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                            <input type="hidden" name="question_id" value="<?=$question_data->fvf_main_field_id;?>">
                            <style type="text/css">.table th{font-weight: bold;}</style>
                            <table class="table table-bordered" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Month</th>
                                        <th>Planned Value</th> 
                                        <th>Plan Minimum</th>
                                        <th>Plan Maximum</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        foreach($monthly_planned as $key => $value):
                                    ?>
                                    <tr>
                                        <td><?=$value->month_name;?></td>
                                        <td>
                                            <input type="number" class="form-control" name="planned_value[<?=$value->month_year;?>]" value="<?=$value->planned_value ? $value->planned_value : "";?>" step="any">
                                        </td> 
                                         
                                         <td>
                                            <input type="number" class="form-control" name="plan_minimim[<?=$value->month_year;?>]" value="<?=$value->plan_minimim ? $value->plan_minimim : "";?>" min="0" step="0.001">
                                        </td>

                                        <td>
                                            <input type="number" class="form-control" name="plan_maximum[<?=$value->month_year;?>]" value="<?=$value->plan_maximum ? $value->plan_maximum : "";?>" min="0" step="0.001">
                                        </td>
                                    </tr>
                                <?php endforeach;?>
                                </tbody>
                            </table>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        order: [],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });
</script>
    
<script type="text/javascript">
    $('#report_name_id').select2({
        placeholder:"Select Report"
    });
</script>
<script type="text/javascript">
    $("#FilterYear").on("change",function(e){
        var year = $(this).find(":selected").val();
        window.location.href = site_url+"admin/formviaform/main/field/planned-value/<?=$question_id;?>"+"?filteryear="+year;
    });
</script>