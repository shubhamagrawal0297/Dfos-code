<!DOCTYPE html>
<html lang="en">
<head>
    <title>Tabular Report</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="//cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="//cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
    <style type="text/css">
        .container-fluid{
            margin-top: 50px;
            padding-right: 35px;
            padding-left: 35px;
        }
        #myTable{
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="table-responsive">
            <table class="table" id="myTable">
                <thead class="thead-light">
                    <tr>
                        <th>ID No.</th>
                        <th>PO No</th>
                        <th>Party Name</th>
                        <th>DateTime</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($postdata)) : $i_counter = 0; ?>
                        <?php foreach ($postdata as $key => $row) : $i_counter++ ?>
                            <tr>
                                <td><?=$i_counter;?></td>
                                <td>
                                    <a href="javascript:void(0);" data-toggle="modal" data-target="#myModal_<?=$i_counter?>"><?=$row->answer;?></a>
                                    <!-- <?=site_url('admin/dashboard/tabular/report/view');?>/<?=$row->fvf_main_audit_id;?> -->
                                    <!-- The Modal -->
                                    <div class="modal fade" id="myModal_<?=$i_counter?>">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <!-- Modal Header -->
                                                <div class="modal-header">
                                                    <h4 class="modal-title"><?=$row->answer;?></h4>
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                </div>
                                                <!-- Modal body -->
                                                <div class="modal-body">
                                                    <iframe src="<?=site_url('admin/dashboard/tabular/report/view');?>/<?=$row->fvf_main_audit_id;?>" height="500px" width="100%" title="Iframe Example"></iframe>
                                                </div>
                                        
                                                <!-- Modal footer -->
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td><?=$row->PartyName;?></td>
                                <td><?=$row->created_at;?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif;?>
                </tbody>
                <tfoot>
                    <tr>
                        <th>ID No.</th>
                        <th>PO No</th>
                        <th>Party Name</th>
                        <th>DateTime</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</body>
<script type="text/javascript">
    $(document).ready( function () {
        $('#myTable').DataTable();
    } );
</script>
</html>

