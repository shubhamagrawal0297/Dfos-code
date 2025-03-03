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
    <link rel="shortcut icon" href="<?= site_url(); ?>assets/image_used/logo_login.png" />
    <!--end::Base Styles -->

    <link rel="stylesheet" href="<?=site_url();?>assets/js/boldreportviewer/bootstrap-theme/bold.theme.min.css" />
    <link rel="stylesheet" href="<?=site_url();?>assets/js/boldreportviewer/bold.widgets.core.bootstrap.min.css" />
    <link rel="stylesheet" href="<?=site_url();?>assets/js/boldreportdesigner/bootstrap-theme/bold.theme.min.css" />
    <link rel="stylesheet" href="<?=site_url();?>assets/js/boldreportdesigner/bold.widgets.core.bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.37.0/codemirror.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.37.0/addon/hint/show-hint.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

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
        .e-customtoolbar-alertinfo:before {
            content: "\e9f8";
        }

        .e-customtoolbar-refresh:before {
            /*Set the icon path or content*/
            content: "\e9f3";
        }

        .e-customtoolbar-ul {
            margin-right: 4px !important;
            margin-top: 5.5px !important;
            margin-bottom: 5.5px !important;
            padding-right: 4px;
            padding-left: 3.5px;
        }

        .e-customtoolbar-li {
            display: block;
            width: 21px;
            height: 21px;
            padding: 7px !important;
            border-width: 0 !important;
        }

        .e-customtoolbar-span {
            margin-top: 3px;
            width: 100%;
            height: 100%;
            display: inline-block !important;
            text-align: center !important;
            position: relative !important;
            background-repeat: no-repeat;
            margin-left: 0;
            font-family: 'ejreportdesigner' !important;
            font-size: 16.5px;
        }

        #viewer_toolbar_viewer_edit {
            font-size: 19px !important;
        }

        /* @kiran@14022025#boldreportdesigner */
        .e-customtoolbar-alertinfo:before {
            content: "\e9f8";
        }
        .e-customtoolbar-refresh:before {
            content: "\e9f3";
        }
        .e-customtoolbar-ul {
            margin-right: 4px !important;
            margin-top: 5.5px !important;
            margin-bottom: 5.5px !important;
            padding-right: 4px;
            padding-left: 3.5px;
        }
        .e-customtoolbar-li {
            display: block;
            width: 21px;
            height: 21px;
            padding: 7px !important;
            border-width: 0 !important;
        }
        .e-customtoolbar-span {
            margin-top: 3px;
            width: 100%;
            height: 100%;
            display: inline-block !important;
            text-align: center !important;
            position: relative !important;
            background-repeat: no-repeat;
            margin-left: 0;
            font-family: 'ejreportdesigner' !important;
            font-size: 16.5px;
        }
        #viewer_toolbar_viewer_edit {
            font-size: 19px !important;
        }
        /* End@kiran@14022025 */
    </style>
    
</head>
<body class="m-page--fluid m--skin- m-content--skin-light2 m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--fixed m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default">

<div class="m-content p-0">
    <div id="viewer">
    </div>
    <div id="designer" style="width: 100%;height: 950px; display:none;"></div>
</div>

<?php $this->load->view('layout/footer');?>

<!-- kiran@14022025 - Whole file changed to implement designer view functionlity -->

<!-- <script src="https://cdn.boldreports.com/external/jquery-1.10.2.min.js" type="text/javascript"></script> //This file already present inside footer.php -->
<script src="https://cdn.boldreports.com/external/jsrender.min.js" type="text/javascript"></script>

<script type="text/javascript"
    src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.37.0/codemirror.min.js"></script>
<script type="text/javascript"
    src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.37.0/addon/hint/show-hint.min.js"></script>
<script type="text/javascript"
    src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.37.0/addon/hint/sql-hint.min.js"></script>
<script type="text/javascript"
    src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.37.0/mode/sql/sql.min.js"></script>
<script type="text/javascript"
    src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.37.0/mode/vb/vb.min.js"></script>

<!--Render the gauge item. Add this script only if your report contains the gauge report item. -->
<script src="https://cdn.boldreports.com/7.1.9/scripts/common/ej2-base.min.js"></script>
<script src="https://cdn.boldreports.com/7.1.9/scripts/common/ej2-data.min.js"></script>
<script src="https://cdn.boldreports.com/7.1.9/scripts/common/ej2-pdf-export.min.js"></script>
<script src="https://cdn.boldreports.com/7.1.9/scripts/common/ej2-svg-base.min.js"></script>
<script src="https://cdn.boldreports.com/7.1.9/scripts/data-visualization/ej2-lineargauge.min.js"></script>
<script src="https://cdn.boldreports.com/7.1.9/scripts/data-visualization/ej2-circulargauge.min.js"></script>

<!--Render the map item. Add this script only if your report contains the map report item.-->
<script src="https://cdn.boldreports.com/7.1.9/scripts/data-visualization/ej2-maps.min.js"></script>

<!-- Report Viewer component script-->
<script src="https://cdn.boldreports.com/7.1.9/scripts/common/bold.reports.common.min.js"></script>
<script src="https://cdn.boldreports.com/7.1.9/scripts/common/bold.reports.widgets.min.js"></script>
<script src="https://cdn.boldreports.com/7.1.9/scripts/common/bold.report-designer-widgets.min.js"></script>

<!--Render the chart item. Add this script only if your report contains the chart report item.-->
<script src="https://cdn.boldreports.com/7.1.9/scripts/data-visualization/ej.chart.min.js"></script>
<!-- <script src="https://cdn.boldreports.com/7.1.9/scripts/bold.report-viewer.min.js"></script> -->
<script src="<?=site_url();?>assets/js/boldreportviewer/bold.report-viewer.min.js"></script>
<script src="https://cdn.boldreports.com/7.1.9/scripts/bold.report-designer.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/3.1.9-1/crypto-js.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/3.1.9-1/hmac-sha256.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/3.1.9-1/enc-base64.min.js"></script>

<script type="text/javascript">
    var report_id = `<?=$report_id;?>`;
    var userEmail = `<?=$userEmail;?>`;
    var secretCodeKey = `<?=$secretCode;?>`;
    var report_path = "";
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
        let dataArg = { 
            "grant_type":"embed_secret", 
            "userName": userName, 
            "Embed_Signature" : signature, 
            "Embed_Nonce" : nonce, 
            "timeStamp": timeStamp 
        };
        $.ajax({
            url: reportServiceUrl,
            dataType: 'json',
            type: 'post',
            contentType: 'application/json',
            data: JSON.stringify(dataArg),
            processData: false,
            success: function( data, Status){
                //Pass token in bold-report
                GetReportpath(data.access_token, report_id, function () {
                    loadBoldReport(data.access_token);
                });
            },
            error: function(Status, errorThrown ){
                console.log(errorThrown);
            }
        });
    }
    function GetReportpath(access_token, report_id, callback) {
        var URL = `https://xreport.dfos.co/reporting/api/site/site1/v1.0/items/${report_id}`;
        $.ajax({
            url: URL,
            method: 'GET',
            timeout: 0,
            headers: {
                "Authorization": `bearer ${access_token}`,
                "Content-Type": "application/json"
            },
            success: function (data) {
                // Construct the report path using the response data
                report_path = `/${data.CategoryName}/${data.Name}`;
                console.log("Report Path:", report_path);

                // Call the callback function if it's defined
                if (typeof callback === "function") {
                    callback();
                }
            },
            error: function (xhr, status, errorThrown) {
                console.error("Error occurred:", errorThrown);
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
            reportPath: report_path,
            toolbarSettings: {
                showToolbar: true,
                items: ej.ReportViewer.ToolbarItems.All,
                // customItems: [{
                //     groupIndex: 5,
                //     index: 5,
                //     type: 'Default',
                //     id: 'viewer_edit',
                //     cssClass: "fa fa-edit",
                //     style: 'font-size:36px',
                //     tooltip: { header: 'Edit', content: 'Edit the Report Design' }
                // }]// @kiran@24022025 - Custom items object commented to hide designer edit view icon
            },
            parameterSettings: {
                hideTooltip: true,
                hideParameterBlock: true
            },
            enableDropDownSearch: true,
            //parameters: [{ name: 'module_id', labels: ['145'], values: ['145'] }]
            parameters:reportParameters, //@kiran@11112024
            toolBarItemClick: ontoolBarItemClick
        });
    }

    //@kiran@14022025 - Show toolbar edit option desigtnx
    function ontoolBarItemClick(args) {
        if (args.value === "viewer_edit") {
            document.getElementById("viewer").style.display = "none";
            document.getElementById("designer").style.display = "block";
            var reportviewerObj = $("#viewer").data("boldReportViewer");
            reportviewerObj.destroy();
            $("#designer").boldReportDesigner({
                serviceUrl: args.model.reportServiceUrl.replace(/\/Viewer$/, "/Designer"),
                reportServerUrl: args.model.reportServerUrl,
                serviceAuthorizationToken: args.model.serviceAuthorizationToken,
                toolbarSettings: { items: ej.ReportDesigner.ToolbarItems.All & ~ej.ReportDesigner.ToolbarItems.Open & ~ej.ReportDesigner.ToolbarItems.New & ~ej.ReportDesigner.ToolbarItems.Save },
                toolbarClick: designerToolbarClick,
                toolbarRendering: $.proxy(updateDesignerToolBar, this),
            });
            var designerObj = $("#designer").data("boldReportDesigner");
            designerObj.openReport(args.model.reportPath);
        }
    }

    function updateDesignerToolBar(args) 
    {
        if (args && args.target && $(args.target).hasClass('e-rptdesigner-toolbarcontainer')) {
            var toolbarElement = args.target;
            toolbarElement.find('ul:first').prepend(getToolbarItem('BackToView', 'Back To View', 'e-rptdesigner-toolbar-undo'));
            toolbarElement.find('ul:first').append(getToolbarItem('Save', 'Save the report', 'e-rptdesigner-toolbar-save'));

        }
    }

    function getToolbarItem(itemType, toolTip, className) 
    {
        if (itemType) {
            var liTag = "<li class='e-customtoolbar-li' id='" + 'designer' + "_toolbar_li_" + itemType +
                "' title='" + toolTip + "'>" +
                "<span class='e-customtoolbar-span " + className +
                "' id='" + 'designer' + "_toolbar_" + itemType + "'></span></li>";
            return liTag;
        }
    }

    function designerToolbarClick(args) 
    {
        if (args.target.currentTarget.id.includes("Save")) {
            args.cancel = true;
            var designerObj = $("#designer").data("boldReportDesigner");
            designerObj.saveReport();
        }
        if (args.target.currentTarget.id.includes("BackToView")) {
            var designer = $('#designer').data('boldReportDesigner');
            if (designer.hasReportChanges()) {
                alert("Save the Report Changes, Then go back to View");
            }
            else {
                args.cancel = true;
                document.getElementById("designer").style.display = "none";
                document.getElementById("viewer").style.display = "block";
                var designerObj = $("#designer").data("boldReportDesigner");
                designerObj.destroy();
                $("#viewer").boldReportViewer({
                    reportServiceUrl: args.model.serviceUrl.replace(/\/Designer$/, "/Viewer"),
                    reportServerUrl: args.model.reportServerUrl,
                    serviceAuthorizationToken: args.model.serviceAuthorizationToken,
                    reportPath: args.model.reportPath,
                    toolbarSettings: {
                        showToolbar: true,
                        items: ej.ReportViewer.ToolbarItems.All,
                        customItems: [{
                            groupIndex: 5,
                            index: 5,
                            type: 'Default',
                            id: 'viewer_edit',
                            cssClass: "fa fa-edit",
                            style: 'font-size:36px',
                            tooltip: { header: 'Edit', content: 'Edit the Report Design' }
                        }]
                    },
                    parameterSettings: {
                        hideTooltip: true,
                        hideParameterBlock: true
                    },
                    enableDropDownSearch: true,
                    toolBarItemClick: ontoolBarItemClick
                });
            }
        }
    }
</script>