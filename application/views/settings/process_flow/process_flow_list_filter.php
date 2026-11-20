<?php
   $color_array = array("#fff5dd","#bcfaf7","#f3f6f9","#ffe0e4","#ffe0e4","#f3f6f9","#bcfaf7","#fff5dd","#fff5dd","#bcfaf7","#f3f6f9","#ffe0e4","ffe0e4","f3f6f9","#bcfaf7","#fff5dd","#fff5dd","#bcfaf7","#f3f6f9","#ffe0e4");
   foreach ($list as $key => $value) {
?>
<div class="col-md-3">
   <div class="section-div" style="background-color: <?=$color_array[$key];?>">
      <div class="p-text-div mt-2">
         <p><?=$value->module_name;?></p>
      </div>
      <div class="file-icons">
         <?php
            $process_flows = $value->process_flows;
            foreach ($process_flows as $key1 => $value_pf) {
         ?>
            <?php if($value_pf->process_file_type == 'pdf'): ?>
            <a href="<?=site_url();?>uploads/process_flow/document/<?=$value_pf->process_flow_file;?>" target="_blank" rel="noopener noreferrer"><i class="fa fa-file-pdf-o" style="font-size: 30px;color: darkgrey;"></i></a>&nbsp;
            <?php endif;?>
            <?php if($value_pf->process_file_type == 'image'): ?>
            <a href="<?=site_url();?>uploads/process_flow/document/<?=$value_pf->process_flow_file;?>" target="_blank" rel="noopener noreferrer"><i class="fa fa-file-image-o" style="font-size: 30px;color: darkgrey;"></i></a>&nbsp;
            <?php endif;?>
            <?php if($value_pf->process_file_type == 'video'): ?>
            
            <a data-toggle="modal" data-target="#videoPlayPopup<?=$value_pf->process_id;?>"><i class="fa fa-file-video-o" style="font-size: 30px;color:darkgrey;cursor: pointer;"></i></a>&nbsp;

            <style type="text/css">
               .modal-dialog{
                  max-width: 700px;
                  margin: 5px auto;
               }
            </style>
            <div class="modal fade" id="videoPlayPopup<?=$value_pf->process_id;?>" tabindex="-1" role="dialog" aria-hidden="true">
               <div class="modal-dialog" role="document">
                  <div class="modal-content">
                     <div class="modal-header">
                        <h5 class="modal-title">
                           Play Video
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                           <span aria-hidden="true">
                              &times;
                           </span>
                        </button>
                     </div>
                     <div class="modal-body">
                        <div class="videoLayout">
                          <video controls style="width: 100%;height: 400px;">
                            <source src="<?=site_url();?>uploads/process_flow/video/<?=$value_pf->process_flow_file;?>" type="video/mp4">
                            <source src="<?=site_url();?>uploads/process_flow/video/<?=$value_pf->process_flow_file;?>" type="video/ogg">
                            Your browser does not support HTML5 video.
                          </video>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <?php endif;?>
         <?php
            }
         ?>
      </div>
   </div>
</div>
<?php
   }
?>