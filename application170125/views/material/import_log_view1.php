<div class="m-portlet__body table-responsive">
    <table class="table dynmicTable table-striped no-footer table-bordered" >
      <thead>
        <tr>
          <th>Id</th>
          <!-- <th>Location-Name</th> -->
          <th>Import-Date</th>
          <th>Import-File</th>
          <th>Created-At</th>
        </tr>
      </thead>
      <tbody>
       <?php if(!empty($log_list)) : ?>
        <?php foreach ($log_list as $key => $row): ?>
          <?php $location = $this->Sitefunction->getIdWiseData("locations","location_id",$row->location_id ?? 0);
          ?>
          <tr>
            <td><?=$row->log_id;?></td>
            <!-- <td><?=($location->location_name ?? '');?></td> -->
            <td><?=$row->start_datetime;?></td>
            <td><a href="<?=site_url()?>uploads/material_csv/production/<?=$row->upload_path;?>"><?=$row->upload_path;?></a></td>
            <td><?=$row->created_at;?></td>
          </tr>
        <?php endforeach ?>
        <?php else :?>
          <tr>
            <td colspan="5" align="center">
              <p>No data available in table!</p>
            </td>
          </tr>
       <?php endif;?>
      </tbody>
    </table>
</div>

<script type="text/javascript">
  
</script>