<!-- //@kiran@10072024#boldreportdfos -->
<head>
    <meta charset="utf-8" />
    <title>
        <?= APP_TITLE; ?> | Dashboard
    </title>
    <script type="text/javascript">
        window.onbeforeunload = function() {
            var data = window.confirm("Did you save your stuff?");
        }
    </script>
    <meta name="description" content="Latest updates and statistic charts">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Cache-Control" content="no-cache" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!--begin::Web font -->
    <script src="<?= site_url(); ?>assets/externaljscss/jquery/webfont.js"></script>
    <script>
        WebFont.load({
            google: {
                "families": ["Montserrat:300,400,500,600,700", "Roboto:300,400,500,600,700"]
                // "families": ["Noto+Sans+Devanagari:400,700"]
            },
            active: function() {
                sessionStorage.fonts = true;
            }
        });
    </script>
    <!--end::Web font -->
    <!--begin::Base Styles -->
    <link href="<?= site_url(); ?>assets/vendors/base/vendors.bundle.css" rel="stylesheet" type="text/css" />
    <link href="<?= site_url(); ?>assets/demo/demo3/base/style.bundle.css" rel="stylesheet" type="text/css" />
    <!--end::Base Styles -->
    <link rel="shortcut icon" href="<?= site_url(); ?>assets/image_used/logo_login.png" />

    <link rel="stylesheet" href="<?=site_url();?>assets/js/boldreportviewer/bootstrap-theme/bold.theme.min.css" />
    <link rel="stylesheet" href="<?=site_url();?>assets/js/boldreportviewer/bold.widgets.core.bootstrap.min.css" />

    <style>
        /* Reset margin and padding for body and html */
        body, html {
            margin: 0;
            padding: 0;
            height: 100%; /* Full height */
            overflow: hidden; /* Prevent scrolling */
        }
        #viewer {
            width: 100%; /* Full width */
            height: 100vh; /* Full height */
            border: none; /* Remove border */
        }
    </style>
    
</head>
<body class="m-page--fluid m--skin- m-content--skin-light2 m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--fixed m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default">

<div class="m-content p-0">
    <div style="" id="viewer">
    </div>
</div>

<?php $this->load->view('layout/footer');?>

<!--Render the gauge item. Add this script only if your report contains the gauge report item. -->
<script src="https://cdn.boldreports.com/6.2.40/scripts/common/ej2-base.min.js"></script>
<script src="https://cdn.boldreports.com/6.2.40/scripts/common/ej2-data.min.js"></script>
<script src="https://cdn.boldreports.com/6.2.40/scripts/common/ej2-pdf-export.min.js"></script>
<script src="https://cdn.boldreports.com/6.2.40/scripts/common/ej2-svg-base.min.js"></script>
<script src="https://cdn.boldreports.com/6.2.40/scripts/data-visualization/ej2-lineargauge.min.js"></script>
<script src="https://cdn.boldreports.com/6.2.40/scripts/data-visualization/ej2-circulargauge.min.js"></script>

<!--Render the map item. Add this script only if your report contains the map report item.-->
<script src="https://cdn.boldreports.com/6.2.40/scripts/data-visualization/ej2-maps.min.js"></script>

<!-- Report Viewer component script-->
<script src="https://cdn.boldreports.com/6.2.40/scripts/common/bold.reports.common.min.js"></script>
<script src="https://cdn.boldreports.com/6.2.40/scripts/common/bold.reports.widgets.min.js"></script>

<!--Render the chart item. Add this script only if your report contains the chart report item.-->
<script src="https://cdn.boldreports.com/6.2.40/scripts/data-visualization/ej.chart.min.js"></script>
<script src="https://cdn.boldreports.com/6.2.40/scripts/bold.report-viewer.min.js"></script>


<!-- Report Viewer component dependent script -->
<script src="https://cdn.boldreports.com/5.4.20/scripts/v2.0/common/bold.reports.widgets.min.js"></script>

<!-- Report Viewer component script -->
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
    //@kiran@11112024 - getFormattedParameters function added
    function getFormattedParameters(url) {
        // Create an object to hold the parameters
        const params = {};

        // Decode the URL
        const decodedUrl = decodeURIComponent(url);

        // Create a URL object to easily access the query parameters
        const urlObj = new URL(decodedUrl);

        // Loop through each search parameter
        urlObj.searchParams.forEach((value, key) => {
            // If the key already exists, push the value to the array
            if (params[key]) {
                params[key].push(value);
            } else {
                // Otherwise, create a new array with the value
                params[key] = [value];
            }
        });

        // Convert the parameters into the desired format
        const formattedParams = Object.keys(params).map(key => ({
            name: key,
            labels: params[key],
            values: params[key]
        }));

        return formattedParams;
    }
    function loadBoldReport(access_token){
        const reportParameters = getFormattedParameters(`<?=$reporturl;?>`);//@kiran@11112024
        $("#viewer").boldReportViewer({
            reportServiceUrl: "https://xreport.dfos.co/reporting/reportservice/api/Viewer",
            reportServerUrl:"https://xreport.dfos.co/reporting/api/site/site1",
            serviceAuthorizationToken: `bearer ${access_token}`,
            reportPath: report_id,
            toolbarSettings: {
                items: ej.ReportViewer.ToolbarItems.All & ~ej.ReportViewer.ToolbarItems.Analytics
            },
            parameterSettings: {
                hideTooltip: true,
                hideParameterBlock: true
            },
            enableDropDownSearch: true,
            //parameters: [{ name: 'module_id', labels: ['145'], values: ['145'] }]
            parameters:reportParameters //@kiran@11112024
        });
    }
</script>