<?php foreach($list as $row): ?>
   <tr>
      <td><?=$row->service_ticket_no;?></td>
      <td><?=$row->raised_by;?></td>
      <td><?=$row->service_subject;?></td>
      <td><?=ucfirst($row->service_type);?></td>
      <td><?=$row->module_name;?></td>
      <td><?=$row->service_remark;?></td>
      <td><?=$row->user_name;?></td>
      <td>
      	<?php if($row->service_image):?>
      	<img src="<?=$row->service_image;?>" width="100">
      	<?php endif;?>
      </td>
      <td><?=$row->closed_by;?></td>
      <td><?=$row->closed_remark;?></td>
      <td><?=empty($row->closed_at)? '' : date('d-m-Y H:i:s',strtotime($row->closed_at));?></td>
      <td><?=$row->status_name;?></td>
      <td><?=date('d-m-Y H:i:s',strtotime($row->created_at));?></td>
      <td>
      	<?php if($row->status == 1):?>
         <button class="btn btn-primary" data-toggle="modal" data-target="#closureticket<?=$row->id;?>">Close Ticket</button>
         <div class="modal fade" id="closureticket<?=$row->id;?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">
                            Ticket Closure
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">
                                &times;
                            </span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="<?=site_url();?>admin/service/tickets/closure-store" method="post">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                            <input type="hidden" name="id" value="<?=$row->id;?>">
                            <div class="row">
                                <div class="col-md-12">
                                	<p>Ticket No : <?=$row->service_ticket_no;?></p>
                                	<p>Service Subject : <?=$row->service_subject;?></p>
                                	<p>Status : <?=$row->status_name;?></p>
                                    <div class="form-group m-form__group">
                                        <label class="form-label">Closure Remark</label>
                                        <textarea name="closed_remark" class="form-control"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <button type="Submit" class="btn btn-success">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    	<?php endif;?>
      </td>
   </tr>
<?php endforeach;?>