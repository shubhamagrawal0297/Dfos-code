<?php
    //@kiran@11-jan-24 - IFblock functionlity disabled for hero-moto
    $domain = parse_url(site_url(), PHP_URL_HOST);
    $is_heroserver = 0;
    // if (strcasecmp($domain, "dfos.azurewebsites.net") === 0) {
    if (strcasecmp($domain, HERO_URL) === 0) {
        $is_heroserver = 1;
    }
?>
<script type="text/javascript">
    
    let last_audit_id = `<?=$this->session->userdata("last_auditid");?>`;
    let is_openurl = `<?=isset($is_openurl) ? 1 : 0;?>`;
    let is_heroserver = <?=$is_heroserver;?>;
    let apiurl = `${site_url}admin/form_via_form/webaudit/FormViaFormWebController/ifblockStatusBgApi`;
    if(is_openurl == 1){
        //apiurl = `${site_url}admin/form_via_form/webaudit/FormViaFormWebOpenUrlNewController/ifblockStatusBgApi`;
        let apiurl = `${site_url}admin/form_via_form/webaudit/FormViaFormWebController/ifblockStatusBgApi`;
    }
    
    // if (last_audit_id) {
    //     console.log(is_heroserver);
    //     if(!is_heroserver){
    //         setTimeout(ifblockFunction,1000);
    //     }
    // }
    // function ifblockFunction() {
    //     $.ajax({
    //         url: apiurl,
    //         type: "POST",
    //         async: true,
    //         global: false,
    //         data: { fvf_main_audit_id: last_audit_id,is_open_url:is_openurl},
    //         success: function (res) {
    //             console.log(res);
    //         },
    //         error: function (xhr, status, error) {
    //             console.log(error);
    //         }
    //     });
    // }

    /*let last_audit_id = `<?=$this->session->userdata("last_auditid");?>`;
    let apiurl = `${site_url}api/v2/formviaform/secondary/ifblock-status-new`;
    if (last_audit_id) {
        // Create a FormData object
        let formData = new FormData();
        formData.append("fvf_main_audit_id", last_audit_id);
        
        // Create the fetch request
        fetch(apiurl, {
            method: "POST",
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error("API call failed with status " + response.status);
            }
            return response.json();
        })
        .then(data => {
            // Handle the response data
            console.log(data);
        })
        .catch(error => {
            // Handle any errors
            console.error("API call error: " + error.message);
        });
    }*/
</script>