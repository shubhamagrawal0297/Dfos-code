<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$company_id = $this->session->userdata('company_data')['company_id'];

$this->load->view("layout/header");
?>
<style type="text/css">
	.action-switch {
        float: right;
        margin-top: -50px;
    }
    div.dt-buttons{
        right: 0 !important;
    }
    .copy-url-btn img {
        width: 17px;
        height: 17px;
    }
    .copy-url-btn{
        border: .2px solid #E1E1E1;
        padding: 3px;
        background-color: #FAFBFF !important;
    }
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile bg-white mt-20 rounded-12">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">Qr Label Redirection File Upload</h3>
                </div>
                <div class="action-switch">
					<a href="<?= site_url('admin/module/formviaform/qrlabel-redirection'); ?>" class="btn btn-secondary">Back</a>
				</div>
            </div>
        </div>
		<?php $this->load->view("layout/flash_messages"); ?>
		<div class="m-portlet__body">
			<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/module/formviaform/qrlabel/file-upload/store" id="userInsert" novalidate enctype="multipart/form-data">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
				<div class="m-portlet__body">
                    <div class="row">
						<div class="col-md-4">
							<div class="form-group">
								<label>FILE NAME</label>
								<input type="text" name="qr_file_name" class="form-control" value="" required />
							</div>
						</div>
                        <div class="col-md-4">
							<div class="form-group">
								<label>QR Label Type</label>
                                <select class="form-control m-input" name="qr_file_type" id="qr_file_type" >
                                    <option value="file" selected >FILE</option>
                                    <option value="url" >URL</option>
                                </select>
							</div>
						</div>
                        <div class="col-md-4 div-url" style="display:none;">
							<div class="form-group">
								<label>URL</label>
								<input type="url" name="qr_label_url" id="qr_label_url" class="form-control" placeholder="https://example.com"  value="" />
							</div>
						</div>
						<div class="col-md-4 div-file">
							<div class="form-group">
								<label>SELECT FILE</label>
								<input type="file" name="qr_label_file" id="qr_label_file" class="form-control" value="" accept="image/*, application/pdf" required />
                                <!-- required="" -->
							</div>
						</div>
					</div>
				</div>
				<div class="m-portlet__foot m-portlet__foot--fit">
                    <div class="m-form__actions">
                        <div class="row">
                            <div class="col-12">
                                <button type="Submit" class="btn btn-success"> Submit </button>
                                <button type="button" onclick="window.location.href='<?=site_url('admin/module/formviaform/qrlabel/file-upload')?>'" class="btn btn-secondary">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
			</form>
		</div>
	</div>
    <div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__body">
			<!--begin: Datatable -->
			<table id="sample_1" class="table-bordered display hidden" style="width:100%">
				<thead>
					<tr>
						<th>Sr.No</th>
                        <th>File Name</th>
						<th title="Field #3">Qr-Label File</th>
                        <th title="Field #4">Qr-Label URL</th>
						<th>CreatedAt</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($data_list)) : $i = 0; ?>
						<?php foreach ($data_list as $key => $row) {
							$i++;
                            $qr_label_image = "";
                            if(!empty($row->qr_label_file)){
                                $model_img = IMAGES_UPLOAD_DISPLAY_PATH."qr_label/".$row->qr_label_file;
                                $qr_label_image = file_exists($model_img) ? site_url().$model_img : '';
                            }
						?>
							<tr>
								<td>
                                    <?= $i; ?>
                                 
                                </td>
                                <td><?=($row->qr_file_name ?? "");?></td>
								<td>
                                    <?php if($qr_label_image): ?>
                                        <?php 
                                            $file_path_info = pathinfo($qr_label_image);
                                            $extension = strtolower($file_path_info['extension']);
                                        ?>

                                        <?php if (in_array($extension, ['pdf'])): ?>
        
                                            <a href="<?=$qr_label_image;?>" target="_blank" rel="noopener noreferrer" title="View PDF">
                                                <!-- <img src="/path/to/pdf_icon.png" alt="PDF File" width="20px">  -->
                                                <span>PDF File</span>
                                            </a>

                                        <?php else: ?>

                                            <a href="<?=$qr_label_image;?>" target="_blank" rel="noopener noreferrer">
                                                <img src="<?=$qr_label_image;?>" alt="QR Label Image" width="30px">
                                            </a>

                                        <?php endif; ?>
                                           <button class="btn action_btn copyBtn ml-2"  title="Copy to clipboard"><img src="<?=site_url();?>assets/image_used/copy.svg"></button>
                                           <span class="copy-msg" style="display:none; color:#5670F1; margin-left:6px;">Copied!</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($row->qr_label_url) : ?>
                                        <?php 
                                            $clean_name = url_title($row->qr_file_name, 'dash', TRUE); 
                                            $full_url = site_url() . 'admin/qr/label/'. $clean_name . '/' . $row->qr_label_id;
                                        ?>
                                        <!-- <a href="<?=site_url();?>admin/qr/label/<?= $clean_name;?>/<?= $row->qr_label_id; ?>" class="btn " title="<?= $row->qr_file_name;?>" target="_blank" rel="noopener noreferrer" >
                                            <img src="<?=site_url();?>assets/image_used/pngwing.com.png" width="20px" >
                                        </a> -->

                                        <button type="button" 
                                            class="btn btn-sm btn-light copy-url-btn" 
                                            data-url="<?= $full_url; ?>" 
                                            title="Copy Link">
                                        <img src="<?=site_url();?>assets/image_used/copy.svg" width="17px" ></button>

                                        <span class="copy-msg-text" style="display:none; color:#5670F1; margin-left:6px;">Copied!</span>

                                    <?php endif; ?>
                                </td>
								<td><?= date("d/m/Y H:i:s", strtotime($row->created_at)); ?></td>
								<td>
									<div class="dropdown">
										<a href="#" class="btn m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill" data-toggle="dropdown">
                                			<img src="<?= site_url(); ?>assets/image_used/Frame 26086365.svg" style="margin-top: 4px">
                            			</a>
						  				<div class="dropdown-menu dropdown-menu-right">

											<a class="dropdown-item" href="<?= site_url('admin/module/QRLabelRedirectController/deleteQrLabelFile/'); ?><?= $row->qr_label_id; ?>" onclick="return confirm('Are you sure want to delete?'')"><img src="<?= site_url(); ?>assets/image_used/Delete.svg?>" alt="Delete" class="deleteIcon ml-0" style="width: 17px; height: 17px;"> Delete </a>
						  				</div>
									</div>
								</td>
							</tr>
						<?php } ?>
					<?php endif; ?>
				</tbody>
			</table>
			<!--end: Datatable -->
		</div>
	</div>
</div>
<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/newDesignJsCss");?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script>
    $('#sample_1').dataTable({
		order: [],
        dom: 'fBrtlip',
        scrollX: true,
        buttons: [
            {
                extend: 'excelHtml5',
                text: '<img src="<?=site_url();?>assets/image_used/Group 1181.svg" width="16px" style="margin-right: 8px;"> EXCEL',
                titleAttr: 'Excel',
                exportOptions: {
                    columns: ':not(:last-child)', // Export all columns except the last one (Action column)
                    format: {
                        body: function(data, row, column, node) {
                            return data;
                        }
                    }
                }
            },
        ],
        "language": {
            "search": '<img src="<?=site_url();?>assets/image_used/Search.svg" width="16px" style="margin-right: 8px;">',
            "searchPlaceholder": "Search",
            "lengthMenu": '_MENU_ items per page',
            "info": '_START_ - _END_ of _TOTAL_ items',
        },
        pageLength: 50,
		aoColumnDefs: [{
			bSortable: false,
			aTargets: [-1]
		}]
	});

    document.addEventListener('DOMContentLoaded', function() {
        // Select all buttons with the class 'copyBtn'
        const copyButtons = document.querySelectorAll('.copyBtn');

        copyButtons.forEach(button => {
            button.addEventListener('click', function() {
                let anchorTag = button.previousElementSibling;

                // Check if the element found is indeed an anchor tag and has an href
                if (anchorTag && anchorTag.tagName === 'A' && anchorTag.href) {
                    const urlToCopy = anchorTag.href;
                    const msg = button.nextElementSibling;


                    // Use the modern Clipboard API
                    navigator.clipboard.writeText(urlToCopy)
                        .then(() => {
                            // Success Feedback (Optional: for user experience)
                            console.log('URL successfully copied to clipboard: ' + urlToCopy);
                            msg.style.display = 'inline';

                            setTimeout(() => {
                                msg.style.display = 'none';
                            }, 2000);

                            
                            // You can provide visual feedback to the user, e.g.,
                            const originalTitle = button.title;
                            button.title = 'Copied!';
                            setTimeout(() => {
                                button.title = originalTitle;
                            }, 2000);
                            
                            // You might also change the image/text for a moment
                        })
                        .catch(err => {
                            // Error handling
                            console.error('Failed to copy URL to clipboard: ', err);
                            alert('Error: Could not copy URL. Please try manually.');
                        });
                } else {
                    console.error('Could not find the preceding <a> tag with a URL.');
                }
            });
        });
    });

    // @Nilesh@02042026##show hide url/file div
    $(document).ready(function() {
        $('#qr_file_type').on('change', function() {
            var selection = $(this).val();

            if (selection === 'url') {
                // Show URL, Hide File
                $('.div-url').show();
                $('.div-file').hide();

                // Set Requirements
                $('#qr_label_url').attr('required', true);
                $('#qr_label_file').attr('required', false);
            } else {
                // Show File, Hide URL
                $('.div-file').show();
                $('.div-url').hide();

                // Set Requirements
                $('#qr_label_file').attr('required', true);
                $('#qr_label_url').attr('required', false);
            }
        });
    });

    // @Nilesh@02042026##copy url 
    $(document).on('click', '.copy-url-btn', function() {
        var urlToCopy = $(this).data('url');
        var $btn = $(this);

        // Find the span immediately following this button
        var $msg = $btn.next('.copy-msg-text');

        // Use the modern Clipboard API
        navigator.clipboard.writeText(urlToCopy).then(function() {
            // SUCCESS: Show feedback
            $msg.fadeIn(200); // Or use .show()

            var originalHtml = $btn.html();
           
            const originalTitle = $btn.attr('title'); // Use .attr() instead of .title
            $btn.attr('title', 'Copied!');

            // Reset button after 2 seconds
            setTimeout(function() {
                $btn.html(originalHtml);
                $msg.fadeOut(500); // Hide the span
                $btn.attr('title', originalTitle);
                $btn.addClass('btn-light').removeClass('btn-success');
            }, 2000);

        }).catch(function(err) {
            // ERROR: Fallback
            alert('Could not copy text: ', err);
        });
    });
    // end@nilesh
</script>
