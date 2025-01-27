<div class="modal fade bd-example-modal-lg" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  	<div class="modal-dialog modal-lg" role="document">
    	<div class="modal-content">
      	<div class="modal-header">
        	<h5 class="modal-title" id="exampleModalLabel">Filter</h5>
        	<button type="button" class="close" data-dismiss="modal" aria-label="Close">
          		<span aria-hidden="true">&times;</span>
        	</button>
      	</div>
      	<div class="modal-body">
	  		<form id='filter'>
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">CheckSheet Name</label>
					<div class="col-sm-9">
						<input type="text" name="checksheet_name" class="form-control" placeholder="CheckSheet Name" value="<?=(isset($_GET['checksheet_name']) ?$_GET['checksheet_name']:'')?>">
					</div>
				</div>

				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Ticket No.</label>
					<div class="col-sm-9">
						<input type="text" name="ticket_no" class="form-control" placeholder="Ticket No." value="<?=(isset($_GET['ticket_no']) ?$_GET['ticket_no']:'')?>">
					</div>
				</div>
				
				<?php
				if(isset($showAnserFilter) && $showAnserFilter)
				{
				?>
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Main Form Answer</label>
					<div class="col-sm-9">
						<input type="text" name="main_answer" class="form-control" placeholder="Main Form Answer" value="<?=(isset($_GET['main_answer']) ?$_GET['main_answer']:'')?>">
					</div>
				</div>
				<?php
				}
				?>

				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Auditor Name</label>
					<div class="col-sm-9">
						<input type="text" name="auditor_name" class="form-control" placeholder="Auditor Name" value="<?=(isset($_GET['auditor_name']) ?$_GET['auditor_name']:'')?>">
					</div>
				</div>

				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Resource Name</label>
					<div class="col-sm-9">
						<?php
						if(isset($showResourceFilter) && $showResourceFilter)
						{
						?>
							<input type="text" name="resource_name" class="form-control" placeholder="Resource Name" value="<?=(isset($_GET['resource_name']) ?$_GET['resource_name']:'')?>">
						<?php
						}
						else
						{
							?>
							<input type="text" class="form-control" placeholder="Resource Name">
							<?php
						}
						?>
					</div>
				</div>

				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Unique No</label>
					<div class="col-sm-9">
						<input type="text" name="unique_no" class="form-control" placeholder="Unique No" value="<?=(isset($_GET['unique_no']) ?$_GET['unique_no']:'')?>">
					</div>
				</div>

				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Status</label>
					<?php
					if(isset($showAuditStatus) && $showAuditStatus)
					{
						?>
						<div class="col-sm-9">
							<select name="filter_status" class="form-control search_filter" id="">
								<option value="1" <?=(isset($_GET['filter_status']) && $_GET['filter_status'] == 1 ?'selected':'')?>>Pending</option>
								<option value="2" <?=(isset($_GET['filter_status']) && $_GET['filter_status'] == 2 ?'selected':'')?>>Approved</option>
								<option value="3" <?=(isset($_GET['filter_status']) && $_GET['filter_status'] == 3 ?'selected':'')?>>Rejected</option>
							</select>
						</div>
						<?php
					}
					else
					{
					?>
						<div class="col-sm-9">
							<select name="filter_status" class="form-control search_filter" id="">
								<?php if($is_allfilter): //@kiran@30072024#ncsecondaryclosure ?>
									<option value="4" <?=(isset($_GET['filter_status']) && $_GET['filter_status'] == 4 ?'selected':'')?>>All</option>
								<?php endif; //end@kiran@30072024#ncsecondaryclosure?>
								<option value="1" <?=(isset($_GET['filter_status']) && $_GET['filter_status'] == 1 ?'selected':'')?>>Pending</option>
								<option value="2" <?=(isset($_GET['filter_status']) && $_GET['filter_status'] == 2 ?'selected':'')?>>Completed</option>
							</select>
						</div>
					<?php
					}
					?>
				</div>
				<input type="hidden" name="clearfilter" value="1">
			</form>
      </div>
      <div class="modal-footer">
        <button type="button" onclick="searchFilter()" class="btn btn-primary">Search</button>
      </div>
    </div>
  </div>
</div>