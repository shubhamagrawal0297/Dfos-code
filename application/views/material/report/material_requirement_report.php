<?php $this->load->view("layout/header");?>
<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID']; 

$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
$report_columns = $this->ReportColumnDynamicModel->reportColumnsDisplay(array("module_id"=>$module_id,"report_type"=>"material_requirement"));

$select_all = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"select_all");
$code = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"code");
$item_type = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"item_type");
$item_desc = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"item_desc");
$stock = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"stock");
$total_req = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"total_req");
$difference = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"difference");

$remarks = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"remarks");
?>
<style type="text/css">
    .select2-selection__rendered {
        height: 50px;
        overflow-y: auto !important;
    } 
    .req-mat {
        position: absolute;
        margin-left: 20%;
        z-index:1;
    }
    @media (max-width: 1268px){
        .req-mat {
            position: relative;
            top: -11px;
        }
    }

    table, th, td {
  border: 1px solid black;
  border-collapse: collapse;
}

.modal-header {
    display: flow-root;
    }
</style>
<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__body">
            <?php $this->load->view("layout/flash_messages"); ?>

            <div class="category-filter col-md-4 req-mat" >
                <select id="categoryFilter" class="form-control" multiple>
                    <!-- <option value="">Show All</option> -->
                <?php 
//style="position: absolute;margin-left: 20%;z-index:1;"
                foreach ($sort_sku_list as $key => $value) { ?>
                    <option value="<?=$value['code']?>"><?=$value['name'].'-'.$value['code']?></option>
                <?php } ?>
                </select>
            </div>
            <table id="sample_2" class="table table-bordered display nowrap" style="width:100%; position: relative;">
                <thead>
                    <tr>
                        <th></th>

                        <th><input type="checkbox" class="selectAll" name="selectAll" value="all"><?=$select_all->columnName;?></th>
                        <th><?=$code->columnName;?></th>
                        <th><?=$item_type->columnName;?></th>
                        <th title="Field #2"><?=$item_desc->columnName;?></th>
                        <?php foreach ($material_type_list as $key => $value) { ?>
                            <th><?php echo $value->material_type.'-'.$value->material_sku_code.'<br>('.$value->remaining .')'; ?></th>
                        <?php } ?>
                        <th><?=$stock->columnName;?></th>
                        <th><?=$total_req->columnName;?></th>
                        <th><?=$difference->columnName;?></th>
                        <th><?=$remarks->columnName;?></th>
                     </tr>
                </thead>
                <tbody>
                    <?php
                        if(isset($sort_sku_list) && $sort_sku_list !=''){
                            foreach ($sort_sku_list as $key => $value) { ?>
                            <tr>
                                <td></td>
                                <td></td>
                                <td id="material_sub_sku<?=$value['id'];?>"><?=$value['code'];?></td>
                                <td><?=($value['type'] == '1' ? 'RM' : ($value['type'] == '2'? 'PM' : ''));?></td>
                                <td><?=$value['name'];?></td>
                                <?php 
                                $t_req = 0;
                                foreach ($material_type_list as $m_key => $m_value) {
                                    if(is_array($sort_sku_list[$key][$m_value->sku_id])){
                                        $sku_id = $m_value->sku_id;
                                        $total_req = round($sort_sku_list[$key][$sku_id]['sub_sku_qty']*($m_value->remaining/$sort_sku_list[$key][$sku_id]['initial_total_req']),3);
                                        $t_req += $total_req;
                                     ?>
                                        <td><?=$total_req;?></td>
                                    <?php } else { ?>
                                        <td></td>    
                                <?php }}
                                $available_qty = round($material_list[$key]->available_qty + $material_list[$key]->t_in_quality + $material_list[$key]->t_internal_intransit + $material_list[$key]->unloading + $material_list[$key]->intransit + $material_list[$key]->vendor_end );
                                 ?>
                                <td><?=$available_qty; ?></td>
                                <td><?=$t_req;?></td>
                                <td bgcolor="<?php echo (($available_qty-$t_req) < 0)?'#ff0000': '#92d050' ?>"><?=($available_qty-$t_req);?></td>
                                <td><textarea id="<?=$value['code'];?>"></textarea></td>
                            </tr>
                    <?php } } ?>
                </tbody>
            </table>
        </div>            
    </div>
</div>

<div class="modal fade" id="exampleModal" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Select User</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <select id="userList"  class="form-control" multiple style="width: 100%;">
                    <option value="">Select User</option>
                <?php foreach($user_list as $value){ ?>
                    <option value="<?=$value->user_id;?>"><?php echo $value->firstname.' '.$value->lastname.'('.$value->email.')';?></option>
                <?php } ?>
                </select>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" onclick="SendMail()" class="btn btn-primary">Send Mail</button>
      </div>
    </div>
  </div>
</div>
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.4.0/css/responsive.bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/select/1.6.0/css/select.dataTables.min.css">
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/select/1.6.0/js/dataTables.select.min.js"></script>
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/responsive/2.4.0/js/dataTables.responsive.min.js"></script>
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/responsive/2.4.0/js/responsive.bootstrap.min.js"></script>
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/colreorder/1.6.1/js/dataTables.colReorder.min.js"></script>
<script type="text/javascript">
     $('#categoryFilter').select2({
  placeholder: {
    id: '-1', // the value of the option
    text: 'Type Here to search'
  }
});
     $('#userList').select2({
    //dropdownParent: $("#exampleModal")
  });
    $(document).ready(function () {
        $('#sample_2').on('init.dt', function() {
               $('.my-text-button') 
                 .attr('data-toggle', 'modal')
                 .attr('data-target', '#exampleModal');  
            });
        var table = $('#sample_2').dataTable({

             responsive: {
            details: {
                    display: $.fn.dataTable.Responsive.display.modal( {
                        header: function ( row ) {
                            var data = row.data();
                            return 'Details for '+data[2]+' '+data[3];
                        }
                    } ),
                    renderer: function ( api, rowIdx, columns ) {
                        tableClass: 'table';
                    var data = $.map( columns, function ( col, i ) {
                        return col.data ?
                            '<tr data-dt-row="'+col.rowIndex+'" data-dt-column="'+col.columnIndex+'">'+
                                '<td border>'+col.title+':'+'</td> '+
                                '<td>'+col.data+'</td>'+
                            '</tr>' :
                            '';
                    } ).join('');
     
                    return data ?
                        $('<table style="width: 100%;" />').append( data ) :
                        false;
                }
                    // renderer: $.fn.dataTable.Responsive.renderer.tableAll( {
                    //     tableClass: 'table'
                    // } )
                }
            },
            fixedColumns:   {
                right: 2,
            },
            "bSortClasses": false,
            dom: 'Bfrtip',
            "bPaginate": false,
            order: [],
            buttons: [
                {extend: 'excel', text: 'Export to Excel'},  //'excel'
                {
                    text: 'Send Mail',
                    action: function () {
                    },
                    className: 'btn btn-warning btn-outline my-text-button'
                }
            ],
            // select: {
            //     style: 'multi'
            // },
            select: {
                style:    'multi',
                selector: 'td:nth-child(2)'
            },
            columnDefs: [ {
                orderable: false,
                className: 'select-checkbox',
                targets:   1
            },
             { responsivePriority: 1, targets: -1 },
             { responsivePriority: 2, targets: -2 }
            ],

            // aoColumnDefs: [
            //     {
            //         bSortable: false,
            //         aTargets: [ -1 ]
            //     }
            // ],

        });

        $("#sample_2_filter.dataTables_filter").append($("#categoryFilter"));
        var categoryIndex = 0;
          $("#sample_2 th").each(function (i) {
            if ($($(this)).html() == "Code") {
              categoryIndex = i; return false;
            }
          });

        $.fn.dataTable.ext.search.push(
        function (settings, data, dataIndex) {
          var selectedItem = $('#categoryFilter').val()
          var category = data[categoryIndex];
          if (selectedItem.length === 0 || selectedItem.includes(category)) {
            return true;
          }
          return false;
        }
      );

             $("#categoryFilter").change(function (e) {
             $('#sample_2').DataTable().draw();
          });

       
    });

    function edit(){
         var text = $('.text-info').text();
         var input = $('<input id="attribute" type="text" value="' + text + '" />')
         $('.text-info').text('').append(input);
         input.select();

         input.blur(function() {
           var text = $('#attribute').val();
           $('#attribute').parent().text(text);
           $('#attribute').remove();
         });
    };

    $(".selectAll").on( "click", function(e) {
        if ($(this).is( ":checked" )) {
            $('#sample_2').DataTable().rows(  ).select();        
        } else {
            $('#sample_2').DataTable().rows(  ).deselect(); 
        }
    })

    function SendMail(){
        var row = $('#sample_2').DataTable().rows({ selected: true }).data().toArray();
        row.forEach(element => {
          element[element.length - 1] = $('#'+element[2]).val();
        });
        var column_name = $('#sample_2').DataTable().columns().header().map(d => d.textContent).toArray();
        var userid = $('#userList').val();
        if(row.length == 0){
            alert('Please select atleast one material');
            return false;
        }
        if(userid == ''){
            alert('Please select User ');
            return false;
        }
        $.ajax({
            type : 'POST',
            data : {data:JSON.stringify(row),column_name:column_name,userid:userid },
            timeout: 20000,
            cache: false,           
            url : site_url+"admin/material/materialReportController/sendMail/",
            success : function(data) { 
            data = JSON.parse(data);
            alert(data.msg);
            }
        });
    }
    
</script>