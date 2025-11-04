<?php $this->load->view("layout/header");?>
<style type="text/css">
    th { border: 1px solid #ccc; background-color: rgb(30,62,158); color: #fff; }
    th, td { text-align: center; min-width: 70px; padding: 10px 5px; }
    tr { border: 1px solid #efefef; }
    td.borderPart { border: 0.1px solid #ccc; }
    .slabBox { display: inline-block; height: 40px; border: 1px solid #efefef; }
</style>
<div class="m-content">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--tab">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <span class="m-portlet__head-icon m--hide">
                                <i class="la la-gear"></i>
                            </span>
                            <h3 class="m-portlet__head-text">
                                Performance Schedule View Detail
                            </h3>
                        </div>
                    </div>
                </div>
                <?php $this->load->view("layout/flash_messages"); ?>
            </div>
        </div>
    </div>
    
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <div class="datefilter row mb-3">
                <div class="col-md-2">
                    <label>Date</label>
                    <input class="form-control form-control-inline" size="16" type="date" id="datepicker_fromdate" name="fromdate" value="<?= date('Y-m-d')?>" placeholder="From Date" />
                </div>
                <div class="col-md-2 mt-2">
                    <button class="btn default applydatefilter mt-4">Apply</button>
                </div>
            </div>
            <div id="filter_div">
                
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}      //'excel'
        ],
        aoColumnDefs: [
            {
                bSortable: false,
                aTargets: [ -1 ]
            }
        ]
    });

    $('document').ready(function(){
        filterReport();
    });

    $('.applydatefilter').on('click',function(e){
        e.preventDefault();
        filterReport();
    });

    function filterReport(){
        var resource_id = '<?= $resource_id;?>';
        var fromdate = $('input[name=fromdate').val();
        if(fromdate) {
            $.ajax({
                type: 'get',
                url: site_url+"admin/computervision/ThingsConnectController/thingsConnectScheduleDetailFilter",
                data : {resource_id:resource_id,fromdate:fromdate},
                success: function (data){
                    $("#filter_div").html(data);
                }
            });
        }
        
    }

</script>