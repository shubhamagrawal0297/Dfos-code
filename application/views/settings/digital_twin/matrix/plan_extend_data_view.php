<style>
    .m-portlet .m-portlet__body{
        color: #212529 !important;
    }
</style>

<div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12" style="margin: 20px !important;" >
    <div class="m-portlet__head pl-0 border-bottom-0">
        <div class="m-portlet__head-caption">
            <div class="m-portlet__head-title">
                <h3 class="m-portlet__head-text">Plan Extended</h3>
            </div>
        </div>
    </div>
    <div class="m-portlet__body">
        <table id="sample_7" class="table table-bordered resourceTbl table-responsive" style="width:100%">
            <thead>
                <tr>
                    <th>Old End Date</th>
                    <th>Old End Time</th>
                    <th>New End Date</th>
                    <th>New End Time</th>
                    <th>Extended Created</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?=($plan_extend_data->old_end_date ?? '');?></td>
                    <td><?=($plan_extend_data->old_end_time ?? '');?></td>
                    <td><?=($plan_extend_data->new_end_date ?? '');?></td>
                    <td><?=($plan_extend_data->new_end_time ?? '');?></td>
                    <td><?=($plan_extend_data->created_at ?? '');?></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>