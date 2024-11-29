<div class="row">
	<div class="col-md-12">
		<h5 class="modal-title" id="exampleModalLabel">
			<p> Name : <?=($userdata->name ?? '');?> </p>
		</h5>
		<h5 class="modal-title" id="exampleModalLabel">
			<p> Email : <?=($userdata->email ?? '');?> </p>
		</h5>
		<h5 class="modal-title" id="exampleModalLabel">
			<p> Mobile Number : <?=($userdata->mobile_number ?? '');?> </p>
		</h5>
		<h5 class="modal-title" id="exampleModalLabel">
			<p> User Type : <?=($userdata->user_type ?? '');?> </p>
		</h5>
	</div>
</div>