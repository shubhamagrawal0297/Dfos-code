<?php $this->load->view("layout/header");
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>


<div class="m-content" style="padding: 0px !important;">
    <div class="row">
        <div class="col-md-12">
            <div class="col-md-12 row"> Coming Soon...</div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer");?>


