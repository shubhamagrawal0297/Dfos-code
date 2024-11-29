<!-- //@kiran@10072024#boldreportdfos -->
<?php $this->load->view('layout/header');?>

<style type="text/css">
    .m-aside-left--fixed .m-body{
        padding-left: 0px !important;
    }
    #m_aside_left{
        display: none;
    }
    #viewer_viewerContentContainer{
        z-index:0;
    }
    .m-grid__item.m-grid__item--fluid.m-grid.m-grid--ver-desktop.m-grid--desktop.m-body{
        padding-top: 0px !important;
    }
    header{
        display: none;
    }
</style>

<!-- Report Viewer component styles -->
<link href="https://cdn.boldreports.com/5.4.20/content/v2.0/tailwind-light/bold.report-viewer.min.css" rel="stylesheet" />

<div class="m-content p-0">
    <div style="height: 700px; width: 100%;" id="viewer">
    </div>
</div>

<?php $this->load->view('layout/footer');?>

<!-- Report Viewer component dependent script -->
<script src="https://cdn.boldreports.com/5.4.20/scripts/v2.0/common/bold.reports.common.min.js"></script>
<script src="https://cdn.boldreports.com/5.4.20/scripts/v2.0/common/bold.reports.widgets.min.js"></script>

<!-- Report Viewer component script -->
<script src="https://cdn.boldreports.com/5.4.20/scripts/v2.0/bold.report-viewer.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/3.1.9-1/crypto-js.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/3.1.9-1/hmac-sha256.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/3.1.9-1/enc-base64.min.js"></script>

<script type="text/javascript">
    var report_id = `<?=$report_id;?>`;
    var userEmail = `<?=$userEmail;?>`;
    var secretCodeKey = `<?=$secretCode;?>`;
</script>

<script type="text/javascript">
    //Sample code to view-report
    // $(function () {
    //     $("#viewer").boldReportViewer({
    //             reportServiceUrl: "https://xreport.dfos.co/reporting/reportservice/api/Viewer",
    //             reportServerUrl:"https://xreport.dfos.co/reporting/api/site/site1",
    //             serviceAuthorizationToken: "bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJlbWFpbCI6ImNoYW5kcm1hLnZlcm1hQGRlc2lnbnguaW4iLCJuYW1laWQiOiIxIiwidW5pcXVlX25hbWUiOiI1NDBjZWVjZi03MDRiLTQ2NjAtOWNkNS0xODA5ZTg0ZGFmY2YiLCJJUCI6IjM0LjkzLjE1NS41OSIsImlzc3VlZF9kYXRlIjoiMTcyMTkxMjU0MyIsIm5iZiI6MTcyMTkxMjU0MywiZXhwIjoxNzIyNTE3MzQzLCJpYXQiOjE3MjE5MTI1NDMsImlzcyI6Imh0dHBzOi8veHJlcG9ydC5kZm9zLmNvL3JlcG9ydGluZy9zaXRlL3NpdGUxIiwiYXVkIjoiaHR0cHM6Ly94cmVwb3J0LmRmb3MuY28vcmVwb3J0aW5nL3NpdGUvc2l0ZTEifQ.HszyeUdvlTbUgXI1-JYaGP7cR1dfmaZkiQDtg5d7IUU",
    //             reportPath: report_id,
    //         }
    //     );
    // });
    //End
</script>

<script type="text/javascript">
    GetTokenWithEmbedSecreKey();
    function GetTokenWithEmbedSecreKey(){
        var userName = userEmail;
        //var userName = "chandrma.verma@designx.in";
        var reportServiceUrl = 'https://xreport.dfos.co/reporting/api/site/site1/token';
        var timeStamp = DateTimeToUnixTimeStamp(Date.now());
        var nonce = createGuid();
        var embedMessage = "embed_nonce=" + nonce + "&user_email=" + userName + "&timestamp=" + timeStamp;
        var signature = SignURL(embedMessage.toLowerCase(), secretCodeKey);
        let dataArg = { "grant_type":"embed_secret", "userName": userName, "Embed_Signature" : signature, "Embed_Nonce" : nonce, "timeStamp": timeStamp };
        $.ajax({
            url: reportServiceUrl,
            dataType: 'json',
            type: 'post',
            contentType: 'application/json',
            data: JSON.stringify(dataArg),
            processData: false,
            success: function( data, Status){
                //Pass token in bold-report
                console.log(data);
                loadBoldReport(data.access_token);
            },
            error: function(Status, errorThrown ){
                console.log(errorThrown);
            }
        });
    }
    function SignURL(embedMessage, secretcode){
        var hash = CryptoJS.HmacSHA256(embedMessage, secretcode);
        var hashInBase64 = CryptoJS.enc.Base64.stringify(hash);
        return hashInBase64;
    }
    function DateTimeToUnixTimeStamp(date){
        var unixTimeStampInSeconds  =  Math.floor(date / 1000);
        return unixTimeStampInSeconds;
    }
    function createGuid(){  
        function generateGuid() {  
            return (((1+Math.random())*0x10000)|0).toString(16).substring(1);  
        }  
        return (generateGuid() + generateGuid() + "-" + generateGuid() + "-4" + generateGuid().substr(0,3) + "-" + generateGuid() + "-" +
        generateGuid() + generateGuid() + generateGuid()).toLowerCase();  
    }
    function loadBoldReport(access_token){
        $("#viewer").boldReportViewer({
            reportServiceUrl: "https://xreport.dfos.co/reporting/reportservice/api/Viewer",
            reportServerUrl:"https://xreport.dfos.co/reporting/api/site/site1",
            serviceAuthorizationToken: `bearer ${access_token}`,
            reportPath: report_id,
        });
    }
</script>