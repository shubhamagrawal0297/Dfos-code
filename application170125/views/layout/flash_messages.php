<?php 
    if($this->session->flashdata('success'))
    { 
?>
    <div class="alert-success" style="margin-top: 15px; padding: 5px;text-align:center;font-size: 16px;">
<?php echo $this->session->flashdata('success'); ?>
    </div> 
<?php 
    } 
?>

<?php 
    if($this->session->flashdata('error'))
    { 
?>
    <div class="alert-danger" style="margin-top: 15px; padding: 5px;text-align:center;font-size: 16px;">
<?php echo $this->session->flashdata('error'); ?>
    </div> 
<?php 
    } 
//@gunjan@21092024 - error message while validate the password
if(@$_GET['errormsg'])
{ 
?>
<div class="alert-danger" style="margin-top: 15px; padding: 5px;text-align:center;font-size: 16px;">
<?php echo $_GET['errormsg']; ?>
</div> 
<?php 
} 
//@end
?>