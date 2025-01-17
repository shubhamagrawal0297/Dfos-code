<?php $this->load->view("layout/header");?>

<style type="text/css">
    .AuditView{
        background: white;
        padding: 16px;
        border-radius: 14px;
        margin-bottom: 15px;
    }
    .AuditView > p{
        font-size: 13px;
    }

    /* Status Color*/
    .Pending{
        background: orange;
    }
    .Approved{
        background:green;
        color: white;
    }
    .Rejected{
        background:red;
    }
    .contain_nc{
        background: red;
    }
    .allok{
        background: green;
        color:white;
    }
    /* end*/
    /* CSS to make the header sticky and scrollable */
    .dataTables_wrapper {
        position: relative;
    }
    .dataTables_scroll {
        position: relative;
        overflow: auto;
    }
    .dataTables_scrollHead {
        position: sticky;
        top: 0;
        z-index: 9999;
        /* background-color: white;  */
    }
    .dataTables_scrollBody {
        overflow: auto;
        height: 400px; /* Adjust as needed */
    }

    .dataTable > thead{
        background: rgb(17, 28, 49) !important;
        color: white;
    }
    /* @Maulik@05062024 format issue in IOT Processed Report */
	.dataTables_scroll {
		z-index: 1;
	}
</style>
<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        IOT Processed Report
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div class="datefilter row mb-3">
                <div class="col-md-2">
                    <div class="form-group">
                        <label>Resource</label>
                        <select class="form-control m-input" name="resource_id" id="resource_id">
                            <?php if(!empty($machine_list)) : ?>
                                <?php foreach ($machine_list as $key => $l_row)  : ?>
                                    <option value="<?=($l_row->location_id);?>" <?=(!empty($machine_list) && $machine_list[0]->location_id == $l_row->location_id ? 'selected' : '');?> ><?=($l_row->location_id);?> - <?=($l_row->location_name);?></option>
                                <?php endforeach;?>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Tag</label>
                        <select class="form-control m-input m-select2" name="tag_id[]" id="tag_id" multiple>
                            <?php if(!empty($tags_list)) : ?>
                                <?php foreach ($tags_list as $tkey => $t_row)  : ?>
                                    <option value="tag<?=($t_row->tag_id);?>" <?=(!empty($tags_list) && $tags_list[0]->tag_id == $t_row->tag_id ? 'selected' : '');?> ><?=($t_row->tag_type);?></option>
                                <?php endforeach;?>
                            <?php endif; ?>
                        </select>
                        <label><input type="checkbox" id="checkAll" name="checkAll"> Select All</label>
                    </div>
                </div>
                <div class="col-md-2">
                    <label>Quarter</label>
                    <select class="form-control m-input" id="quarter_table" style="width:100%;margin-left: 5px;" >
                        <option value="current_q" selected >Current Quarter</option>
                        <?php if(!empty($quarter_data)){
                            foreach ($quarter_data as $qtkey => $qtval) { 
                                $printQ = "";
                                if($qtval->qtr_q == 'q1'){
                                    $printQ = "Q1-January,February,March-".$qtval->qtr_year;
                                }else if($qtval->qtr_q == 'q2'){
                                    $printQ = "Q2-April,May,June-".$qtval->qtr_year;
                                }else if($qtval->qtr_q == 'q3'){
                                    $printQ = "Q3-July,August,September-".$qtval->qtr_year;
                                }else{
                                    $printQ = "Q4-October,November,December-".$qtval->qtr_year;
                                }
                             ?>
                                <option value="<?=$qtval->table_name_quarter_name;?>" data-id="<?=$qtval->qtr_q;?>" data-id2="<?=$qtval->qtr_year;?>" ><?=$printQ;?></option>
                            <?php }
                        } ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Date</label>
                    <input class="form-control form-control-inline" size="16" type="hidden" name="fromdate" id="fromdate" value="" />
                    <input class="form-control form-control-inline" size="16" type="hidden" name="todate" id="todate" value=""  />
                    <div id="datepicker_todate" style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
                        <i class="fa fa-calendar"></i>&nbsp;
                        <span></span> <i class="fa fa-caret-down"></i>
                    </div>
                </div>
                <div class="col-md-2">
                    <button class="btn default applydatefilter mt-4">Apply</button>
                </div>
            </div>
            <div id="filter_div" class="table-responsive">
                <table id="sample_1" class="table-bordered display nowrap" style="width:100%">
                    <thead>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script src="<?=site_url();?>assets/demo/demo3/custom/components/forms/widgets/select2.js" type="text/javascript"></script>
<script type="text/javascript">
    $("#resource_id").select2({placeholder:"Select Resource"});
    $("#quarter_table").select2();
        $(function(){
        var tag_id = $("#tag_id").val();
        // if(tag_id.length > 0){
           update_header(tag_id);
        // }else{
            // alert("Please Select Tags!");
        // }
        $('.applydatefilter').click(function(){
            var tag_id = $("#tag_id").val();
            // if(tag_id.length > 0){
                var html_table = '<table id="sample_1" class="table-bordered display nowrap" style="width:100%"><thead></thead></table>';
                if (typeof table != "undefined") {
                    table.destroy(true);
                    $('#sample_1').DataTable().clear().destroy();
                }
                $("#filter_div").html(html_table);
                update_header(tag_id);
               // table.ajax.reload();
            // }else{
                // alert("Please Select Tags!");
            // }
        });
        $('#btn-reset').click(function(){
            // table.ajax.reload();
        });
    });
    function newexportaction(e, dt, button, config) {
        var self = this;
        var oldStart = dt.settings()[0]._iDisplayStart;
        dt.one('preXhr', function (e, s, data) {
            // Just this once, load all data from the server...
            data.start = 0;
            data.length = 2147483647;
            dt.one('preDraw', function (e, settings) {
                // Call the original action function
                if (button[0].className.indexOf('buttons-copy') >= 0) {
                    $.fn.dataTable.ext.buttons.copyHtml5.action.call(self, e, dt, button, config);
                } else if (button[0].className.indexOf('buttons-excel') >= 0) {
                    $.fn.dataTable.ext.buttons.excelHtml5.available(dt, config) ?
                         $.fn.dataTable.ext.buttons.excelHtml5.action.call(self, e, dt, button, config) :
                         $.fn.dataTable.ext.buttons.excelFlash.action.call(self, e, dt, button, config);
                 } else if (button[0].className.indexOf('buttons-csv') >= 0) {
                     $.fn.dataTable.ext.buttons.csvHtml5.available(dt, config) ?
                         $.fn.dataTable.ext.buttons.csvHtml5.action.call(self, e, dt, button, config) :
                         $.fn.dataTable.ext.buttons.csvFlash.action.call(self, e, dt, button, config);
                 } else if (button[0].className.indexOf('buttons-pdf') >= 0) {
                     $.fn.dataTable.ext.buttons.pdfHtml5.available(dt, config) ?
                         $.fn.dataTable.ext.buttons.pdfHtml5.action.call(self, e, dt, button, config) :
                         $.fn.dataTable.ext.buttons.pdfFlash.action.call(self, e, dt, button, config);
                 } else if (button[0].className.indexOf('buttons-print') >= 0) {
                     $.fn.dataTable.ext.buttons.print.action(e, dt, button, config);
                 }
                 dt.one('preXhr', function (e, s, data) {
                     // DataTables thinks the first item displayed is index 0, but we're not drawing that.
                     // Set the property to what it was before exporting.
                     settings._iDisplayStart = oldStart;
                     data.start = oldStart;
                 });
                 // Reload the grid with the original page. Otherwise, API functions like table.cell(this) don't work properly.
                 setTimeout(dt.ajax.reload, 0);
                 // Prevent rendering of the full data to the DOM
                 return false;
             });
         });
         // Requery the server with the new one-time export settings
         dt.ajax.reload();
    }
    function update_header(tag_id){
        var columns = [];
        var quarter_table = $("#quarter_table").val();
        var resource_id = $("#resource_id").find("option:selected").val();
        $.ajax({
            type: 'get',
            url: site_url+"admin/computervision/IOTReportControllerNew/get_process_header",
            data : {tag_id:tag_id,resource_id:resource_id,quarter_table:quarter_table},
            success: function (rep){
                var header_html = JSON.parse(rep);
                columns.push({data: "id",title: "Id"});
                columns.push({data: "created_at",title: "Created At"});
                for (var i in header_html) {
                    columns.push({data: "tag"+header_html[i].tag_id, 
                    title: header_html[i].tag_type});
                }
                table = $('#sample_1').DataTable({ 
                    scrollY: '400px', /* Adjust as needed */
                    scrollX: true,
                    scrollCollapse: true,
                    "processing": true,
                    "serverSide": true, 
                    "order": [],
                    "dom": 'Blfrtip',
                    "buttons": [
                        {
                            "extend": 'excel',
                            "text": 'Export to Excel',
                            "titleAttr": 'Excel',
                            "action": newexportaction
                        },
                    ],
                    "ajax": {
                        "url": site_url+"admin/computervision/IOTReportControllerNew/process_data_filter/",
                        "type": "POST",
                        "data": function ( data ) {
                            data.resource_id = $("#resource_id").find("option:selected").val();
                            data.tag_id = $("#tag_id").val();
                            data.quarter_table = $("#quarter_table").val();
                            data.fromdate = $('input[name=fromdate').val();
                            data.todate = $('input[name=todate]').val();
                        }
                    },
                    columns: columns,
                });
            }
        });
    }

    $("#tag_id").on("change", function(){
        var tag_id = $(this).val();
        // if(tag_id.length > 0){
            var html_table = '<table id="sample_1" class="table-bordered display nowrap" style="width:100%"><thead></thead></table>';
            if (typeof table != "undefined") {
               table.destroy(true);
               $('#sample_1').DataTable().clear().destroy();
            }
            $("#filter_div").html(html_table);
            update_header(tag_id);
        // }else{
            // alert("Please Select Tags!");
        // }

    }); 
    // $('#sample_1').dataTable({
    //     dom: 'Bfrtip',
    //     order: [],
    //     buttons: [
    //         {extend: 'excel', text: 'Export to Excel'}   //'excel'
    //     ],
    // });

    $('#tag_id').select2({
        placeholder:"Select Tags"
    });

    var start = moment().set('hour', 0).set('minute',0);    //moment().subtract(29, 'days');    //To pass default one month
    var end = moment().set('hour', 23);

    function cb(start, end) {
        $('#datepicker_todate span').html(start.format('DD-MM-YYYY') + ' - ' + end.format('DD-MM-YYYY'));
        // console.log('start :'+start.format('MM/DD/YYYY HH'));
        // console.log('end :'+end.format('MM/DD/YYYY HH'));

        $('#fromdate').attr('value', start.format('MM/DD/YYYY'));
        $('#todate').attr('value', end.format('MM/DD/YYYY'));
    }

    var today = new Date();
    var quarter = Math.floor((today.getMonth() + 3) / 3);
    if(quarter == 4){
        var start_data = '01.10.'+today.getFullYear();
        var end_data = '31.12.'+today.getFullYear();
        var new_startdate = moment(start_data, "DD-MM-YYYY");
        var new_enddate = moment(end_data, "DD-MM-YYYY");
        
        var startNew = moment(today, "DD-MM-YYYY");
        var endNew = moment(today, "DD-MM-YYYY");
    }else if(quarter == 3){
        var start_data = '01.07.'+today.getFullYear;
        var end_data = '30.09.'+today.getFullYear;
        var new_startdate = moment(start_data, "DD-MM-YYYY");
        var new_enddate = moment(end_data, "DD-MM-YYYY");

        var startNew = moment(today, "DD-MM-YYYY");
        var endNew = moment(today, "DD-MM-YYYY");
    }else if(quarter == 2){
        var start_data = '01.04.'+today.getFullYear;
        var end_data = '30.06.'+today.getFullYear;
        var new_startdate = moment(start_data, "DD-MM-YYYY");
        var new_enddate = moment(end_data, "DD-MM-YYYY");

        var startNew = moment(today, "DD-MM-YYYY");
        var endNew = moment(today, "DD-MM-YYYY");
    }else{
        var start_data = '01.01.'+today.getFullYear;
        var end_data = '31.03.'+today.getFullYear;
        var new_startdate = moment(start_data, "DD-MM-YYYY");
        var new_enddate = moment(end_data, "DD-MM-YYYY");
        var startNew = moment(today, "DD-MM-YYYY");
        var endNew = moment(today, "DD-MM-YYYY");
    }
    $('#datepicker_todate').daterangepicker({
        format: 'dd-mm-yyyy',
        alwaysShowCalendars: true,
        startDate: startNew,
        endDate: startNew,
        maxDate : new_enddate,
        minDate : new_startdate,
        autoUpdateInput: false,
        locale: {
            cancelLabel: 'Clear'
        },
        ranges: {
           // 'Today': [moment(), moment()],
           // 'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
           // 'Last 7 Days': [moment().subtract(6, 'days').set('hour', 0), moment()],
           // 'Last 30 Days': [moment().subtract(29, 'days').set('hour', 0), moment()],
           // 'This Month': [moment().startOf('month').set('hour', 0), moment().endOf('month')],
           // 'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        }
    }, cb);

    cb(start, end);

    $('#datepicker_todate span').html(startNew.format('DD-MM-YYYY') + ' - ' + startNew.format('DD-MM-YYYY'));
    $('#fromdate').attr('value', startNew.format('MM/DD/YYYY'));
    $('#todate').attr('value', startNew.format('MM/DD/YYYY'));

    $("#checkAll").click(function(){
        if($(this).prop('checked') == true ){
            $("#tag_id > option").prop("selected", "selected");
            $("#tag_id").trigger("change");
        }else{
            $("#tag_id").val('').change();
        }
    });
</script>
<script type="text/javascript">
    $("#quarter_table").on("change", function(){
        var quarter_hour = $(this).find(":selected").data('id');
        var quarter_year = $(this).find(":selected").data('id2');
        var start_data = moment();   //moment().subtract(29, 'days');    //To pass default one month
        var end_data = moment();
        if(quarter_hour == 'q4'){
            var start_data = '01.10.'+quarter_year;
            var end_data = '31.12.'+quarter_year;
            var new_startdate = moment(start_data, "DD-MM-YYYY");
            var new_enddate = moment(end_data, "DD-MM-YYYY");

        }else if(quarter_hour == 'q3'){
            var start_data = '01.07.'+quarter_year;
            var end_data = '30.09.'+quarter_year;
            var new_startdate = moment(start_data, "DD-MM-YYYY");
            var new_enddate = moment(end_data, "DD-MM-YYYY");

        }else if(quarter_hour == 'q2'){
            var start_data = '01.04.'+quarter_year;
            var end_data = '30.06.'+quarter_year;
            var new_startdate = moment(start_data, "DD-MM-YYYY");
            var new_enddate = moment(end_data, "DD-MM-YYYY");

        }else if(quarter_hour == 'q1'){
            var start_data = '01.01.'+quarter_year;
            var end_data = '31.03.'+quarter_year;
            var new_startdate = moment(start_data, "DD-MM-YYYY");
            var new_enddate = moment(end_data, "DD-MM-YYYY");

        }else{
            var today = new Date();
            var quarter = Math.floor((today.getMonth() + 3) / 3);
            if(quarter == 4){
                var start_data = '01.10.'+today.getFullYear();
                var end_data = '31.12.'+today.getFullYear();
                var new_startdate = moment(start_data, "DD-MM-YYYY");
                var new_enddate = moment(end_data, "DD-MM-YYYY");
            }else if(quarter == 3){
                var start_data = '01.07.'+today.getFullYear;
                var end_data = '30.09.'+today.getFullYear;
                var new_startdate = moment(start_data, "DD-MM-YYYY");
                var new_enddate = moment(end_data, "DD-MM-YYYY");
            }else if(quarter == 2){
                var start_data = '01.04.'+today.getFullYear;
                var end_data = '30.06.'+today.getFullYear;
                var new_startdate = moment(start_data, "DD-MM-YYYY");
                var new_enddate = moment(end_data, "DD-MM-YYYY");
            }else{
                var start_data = '01.01.'+today.getFullYear;
                var end_data = '31.03.'+today.getFullYear;
                var new_startdate = moment(start_data, "DD-MM-YYYY");
                var new_enddate = moment(end_data, "DD-MM-YYYY");
            }
        }
        $('#datepicker_todate').daterangepicker({
            format: 'dd-mm-yyyy',
            startDate: start,
            endDate: end,
            maxDate : new_enddate,
            minDate : new_startdate,
            autoUpdateInput: false,
            locale: {
                cancelLabel: 'Clear'
            }
        }, cb);
        $('#datepicker_todate span').html(new_startdate.format('DD-MM-YYYY') + ' - ' + new_enddate.format('DD-MM-YYYY'));
        $('#fromdate').attr('value', new_startdate.format('MM/DD/YYYY'));
        $('#todate').attr('value', new_enddate.format('MM/DD/YYYY'));
    });
    $('document').ready(function(){
        // $("#checkAll").prop( "checked", true );
        // alert("htest-----");
        // $("#tag_id > option").prop("selected", "selected");
        // filterReport();
    });
    /*$('.applydatefilter').on('click',function(e){
        e.preventDefault();
        // filterReport();
    });*/
    $(document).on('change', '#resource_id', function() {
        var resource_id = $(this).val();
        if(resource_id) {
            $("#quarter_table").empty();
            $("#quarter_table").append('<option value="current_q" selected >Current Quarter</option>');
            $('#tag_id').empty();
            $("#checkAll").prop( "checked", false );
            $.ajax({
                type: 'GET',
                url: site_url+"admin/computervision/ComputerVisionController/getResourceTagListNew",
                data : {resource_id:resource_id,quarter_type:"countbool"},
                // report_type:"counter"
                success: function (data){
                    var dataObject = JSON.parse(data);
                    $.each(dataObject.tags_list, function(key, value) {
                        $('#tag_id').append("<option value=\"tag"+ value.tag_id + "\" >" + value.tag_type+ "</option>");
                    });
                    $.each(dataObject.quarter_data, function(key, value) {
                        var printQ = "";
                        if(value.qtr_q == 'q1'){
                            printQ = "Q1-January,February,March-"+value.qtr_year;
                        }else if(value.qtr_q == 'q2'){
                            printQ = "Q2-April,May,June-"+value.qtr_year;
                        }else if(value.qtr_q == 'q3'){
                            printQ = "Q3-July,August,September-"+value.qtr_year;
                        }else{
                            printQ = "Q4-October,November,December-"+value.qtr_year;
                        }
                        $('#quarter_table').append("<option value=\""+ value.table_name_quarter_name + "\" data-id=\""+ value.qtr_q + "\" data-id2=\""+ value.qtr_year +"\"  >" + printQ + "</option>");
                    });
                }
            });
        }
    });
    function filterReport(){
        var resource_id = $("#resource_id").find("option:selected").val();
        var tag_id = $("#tag_id").val();
        var fromdate = $('input[name=fromdate').val();
        var todate = $('input[name=todate]').val();
        var quarter_table = $("#quarter_table").val();
        if(resource_id) {
            $.ajax({
                type: 'get',
                url: site_url+"admin/computervision/ComputerVisionController/RawProductionReportFilter",
                data : {resource_id:resource_id,tag_id:tag_id,fromdate:fromdate,todate:todate,quarter_table:quarter_table},
                success: function (data){
                    $("#filter_div").html(data);
                }
            });
        }
    }
</script>