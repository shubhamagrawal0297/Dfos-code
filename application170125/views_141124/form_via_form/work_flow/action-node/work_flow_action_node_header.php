<style type="text/css">
    .btn-twins{
        width: 100%;
        box-shadow: 1px 1px 5px 1px grey !important;
    }
    .btn-div{
        width: 20%;
        margin-right: 10px;
    }
    .btn-twin-header{
        display: flex;
    }
    @media only screen and (max-width: 600px) {
      .btn-twin-header {
        display: block;
      }
      .btn-div{
        width: 100%;
        margin-bottom: 10px;
      }
    }
</style>
<div class="row mb-3">
    <div class="col-md-12 btn-twin-header">
        <div class="btn-div">
            <a href="<?=site_url();?>admin/formviaform/workflow/action-node-form/<?=$form_id;?>?left_form_id=<?=$left_form_id;?>" class="btn btn-twins <?=$active_flow == 'form' ? 'btn-success': 'btn-default';?> ">Form-Workflow</a>
        </div>
        <div class="btn-div">
            <a href="<?=site_url();?>admin/formviaform/workflow/action-node-question/<?=$form_id;?>?left_form_id=<?=$left_form_id;?>" class="btn btn-twins <?=$active_flow == 'question' ? 'btn-success' : 'btn-default';?>">Question-Workflow</a>
        </div>
        <div class="btn-div">
            <a href="<?=site_url();?>admin/formviaform/workflow/action-node-option/<?=$form_id;?>?left_form_id=<?=$left_form_id;?>" class="btn  btn-twins <?=$active_flow == 'option' ? 'btn-success': 'btn-default';?>">Option-Workflow</a>
        </div>
        <div class="btn-div">
            <a href="<?=site_url();?>admin/formviaform/workflow/action-node-answer/<?=$form_id;?>?left_form_id=<?=$left_form_id;?>" class="btn btn-twins <?=$active_flow == 'answer' ? 'btn-success': 'btn-default';?>">Answer-Workflow</a>
        </div>
        <div class="btn-div" style="text-align:right;"><a href="<?=site_url();?>admin/formviaform/gui/flow/create/new?fvf_main_form_id=<?=$form_id;?>" class="btn btn-secondary">Back</a></div>
    </div>
</div>