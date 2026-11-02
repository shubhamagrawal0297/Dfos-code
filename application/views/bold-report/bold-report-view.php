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

    <link href="https://cdn.boldreports.com/8.1.5/content/v2.0/tailwind-light/bold.report-designer.min.css" rel="stylesheet" />
    <link href="https://cdn.boldreports.com/8.1.5/content/v2.0/tailwind-light/bold.report-viewer.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.37.0/codemirror.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.37.0/addon/hint/show-hint.min.css" rel="stylesheet" />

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

        /* @kiran@10032025 - Improvement - Bold Report embedded report popup view should be working. */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            background-color: rgba(0, 0, 0, 0.4);
        }

        .modal-content {
            position: absolute;
            top: 10%;
            left: 10%;
            width: 80%;
            height: 80%;
            background-color: #fefefe;
            border: 1px solid #888;
            border-radius: 5px;
            display: flex;
            flex-direction: column;
        }

        .title-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #f6f8fa;
            color: white;
            padding: 5px 10px;
            border-bottom: 1px solid #bebfc0;
            cursor: move;
        }

        .title-bar .controls {
            display: flex;
            gap: 10px;
        }

        .control-button {
            border-radius: 3px;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 18px;
            color: black;
            font-weight: 900;
        }

        .control-button:hover {
            background-color: #f1f1f1;
        }

        .modal-body {
            flex-grow: 1;
            padding: 10px;
            overflow: auto;
        }

        #drillViewer {
            height: 100% !important;
            width: 100% !important;
        }
        /* @kiran@10032025 - End  */
        /* @kiran@25042025 */
        @media (max-width: 768px) {
            .m-footer{
                display:none;
            }
        }
        /* end */
    </style>
    
</head>
<body class="m-page--fluid m--skin- m-content--skin-light2 m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--fixed m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default">

<div class="m-content p-0">
    <div id="viewer">
    </div>
    <div id="designer" style="width: 100%;height: 950px; display:none;"></div>

    <!-- @kiran@10032025 - Improvement - Bold Report embedded report popup view should be working. -->
    <div id="myModal" class="modal">
        <div class="modal-content">
            <div class="title-bar">
                <div></div>
                <div class="controls">
                    <div class="control-button" id="maximize">□</div>
                    <div class="control-button" id="close">×</div>
                </div>
            </div>
            <div class="modal-body">
                <div id="drillViewer"></div>
            </div>
        </div>
    </div>
    <!-- end -->

</div>

<?php $this->load->view('layout/footer');?>

<!-- kiran@14022025 - Whole file changed to implement designer view functionlity -->

<!-- <script src="https://cdn.boldreports.com/external/jquery-1.10.2.min.js" type="text/javascript"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.37.0/codemirror.min.js"
    type="text/javascript"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.37.0/addon/hint/show-hint.min.js"
    type="text/javascript"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.37.0/addon/hint/sql-hint.min.js"
    type="text/javascript"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.37.0/mode/sql/sql.min.js"
    type="text/javascript"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.37.0/mode/vb/vb.min.js"
    type="text/javascript"></script>

<!-- Report Designer component dependent scripts -->
<script src="https://cdn.boldreports.com/8.1.5/scripts/v2.0/common/bold.reports.common.min.js"></script>
<script src="https://cdn.boldreports.com/8.1.5/scripts/v2.0/common/bold.reports.widgets.min.js"></script>

<!-- Report Viewer and Designer component scripts -->
<script src="https://cdn.boldreports.com/8.1.5/scripts/v2.0/bold.report-viewer.min.js"></script>
<script src="https://cdn.boldreports.com/8.1.5/scripts/v2.0/bold.report-designer.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/3.1.9-1/crypto-js.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/3.1.9-1/hmac-sha256.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/3.1.9-1/enc-base64.min.js"></script>

<script type="text/javascript">
    var report_id = `<?=$report_id;?>`;
    var userEmail = `<?=$userEmail;?>`;
    var secretCodeKey = `<?=$secretCode;?>`;
    var report_path = "";
    var reportServerBaseUrl = `<?=$reportServerBaseUrl;?>`;//@kiran@13062025#boldreportsite2-387441 - Without login needs to implement in Xreport Site 2
    //@kiran@12112025 - Hero - Code changes required for New URL related to Bold Report
    var boldReportHostname = `<?=$boldReportHostname;?>`;
    var reportServiceDynamicUrl = `https://${boldReportHostname}/reporting/reportservice/api/Viewer`;
    var reportServerBaseUrlViewer = `<?=$reportServerBaseUrlViewer;?>`;
    var serverTimeStamp = <?= time(); ?>;//@kiran@20072026 - Use server unix timestamp for bold report embed token
    //end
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

    //@kiran@10032025 - Improvement - Bold Report embedded report popup view should be working.
    const modal = document.getElementById("myModal");
    const drillViewer = document.getElementById("drillViewer");
    const closeBtn = document.getElementById("close");
    const maximizeBtn = document.getElementById("maximize");
    const modalContent = document.querySelector(".modal-content");
    const titleBar = document.querySelector(".title-bar");
    let isDragging = false;
    let offsetX, offsetY;
    let isMaximized = false;
    //End@kiran@10032025
    
    GetTokenWithEmbedSecreKey();
    function GetTokenWithEmbedSecreKey(){
        var userName = userEmail;
        //var userName = "chandrma.verma@designx.in";
        //var reportServiceUrl = 'https://xreport.dfos.co/reporting/api/site/site1/token';
        var reportServiceUrl = `${reportServerBaseUrl}/token`;//@kiran@13062025#boldreportsite2
        var timeStamp = serverTimeStamp;//@kiran@20072026 - Use server unix timestamp for bold report embed token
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
        //var URL = `https://xreport.dfos.co/reporting/api/site/site1/v1.0/items/${report_id}`;
        var URL = `${reportServerBaseUrl}/v1.0/items/${report_id}`;//@kiran@13062025#boldreportsite2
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
                Swal.fire('Error!', errorThrown, 'error');//@kiran@28042025 - Show error on unauthorized access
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
        /*const formattedParams = Object.keys(params).map(key => ({
            name: key,
            labels: params[key],
            values: params[key]
        }));*///Code commented @kiran@12052025


        //@kiran@12052025 - BUG - embeded xreport url mulitple paramter not working // Merge with existing params (if any)
        const urlParams = getUrlParams();
        const mergedParams = { ...params, ...urlParams };
        //Convert the parameters into the desired format
        const formattedParams = Object.keys(mergedParams).map(key => ({
            name: key,
            labels: Array.isArray(mergedParams[key]) ? mergedParams[key] : [mergedParams[key]],
            values: Array.isArray(mergedParams[key]) ? mergedParams[key] : [mergedParams[key]],
        }));
        //end@kiran

        return formattedParams;
    }

    //@kiran@12052025 - BUG - embeded xreport url mulitple paramter not working
    function getUrlParams() {
        var params = {};
        $.each(window.location.search.substring(1).split('&'), function() {
            var pair = this.split('=');
            if (pair[0]) {
                var key = decodeURIComponent(pair[0]);
                var value = decodeURIComponent(pair[1] || '');
                // Skip 'reporturl'
                if (key == 'reporturl') {
                    return true; // equivalent to 'continue'
                }
                if (key in params) {
                    if (!Array.isArray(params[key])) {
                        params[key] = [params[key]];
                    }
                    params[key].push(value);
                } else {
                    params[key] = value;
                }
            }
        });
        return params;
    }

    function loadBoldReport(access_token) {
        const reportParameters = getFormattedParameters(`<?=$reporturl;?>`);//@kiran@11112024
        $("#viewer").boldReportViewer({
            reportServiceUrl: reportServiceDynamicUrl,
            //reportServerUrl: "https://xreport.dfos.co/reporting/api/site/site1",
            reportServerUrl: reportServerBaseUrlViewer, //@kiran@13062025#boldreportsite2
            serviceAuthorizationToken: `bearer ${access_token}`,
            reportPath: report_path,
            toolbarRenderMode: "Classic",
            toolbarSettings: {
                showToolbar: true,
                items: ej.ReportViewer.ToolbarItems.All,
                // customItems: [{
                //     groupIndex: 6,
                //     index: 5,
                //     type: 'Default',
                //     id: 'viewer_edit',
                //     prefixIcon: "e-viewer-icons edit",
                //     cssClass: "e-icon e-edit e-reportviewer-icon ej-webicon",
                //     style: 'font-size:36px',
                //     tooltip: { header: 'Edit', content: 'Edit the Report Design' }
                // }]
            },
            parameterSettings: {
                position: "top",
                hideTooltip: true,
                hideParameterBlock: true,
                enablePopupResize: true
            },
            enableDropDownSearch: true,
            parameters:reportParameters, //@kiran@11112024//@kiran@12042025
            hyperlink: onHyperlink,
            drillThrough: onDrillThrough,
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

    function updateDesignerToolBar(args) {
        if (args && args.target && $(args.target).hasClass('e-rptdesigner-toolbarcontainer') && args.action === 'beforeCreate') {
            args.items[0].Items.splice(1, 0, {
                prefixIcon: 'b-toolbar-item e-rptdesigner-toolbar-icon e-toolbarfonticonbasic e-rptdesigner-toolbar-undo',
                tooltipText: 'Back to View',
                id: 'BackToView'
            });
            args.items[0].Items.splice(2, 0, {
                prefixIcon: 'b-toolbar-item e-rptdesigner-toolbar-icon e-toolbarfonticonbasic e-rptdesigner-toolbar-save',
                tooltipText: 'Save the report',
                id: 'Save'
            });
        }
    }

    function designerToolbarClick(args) {
        if (args.target.prevObject[0].id.includes("Save")) {
            args.cancel = true;
            var designerObj = $("#designer").data("boldReportDesigner");
            designerObj.saveReport();
        }
        if (args.target.prevObject[0].id.includes("BackToView")) {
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
                    toolbarRenderMode: "Classic",
                    toolbarSettings: {
                        showToolbar: true,
                        items: ej.ReportViewer.ToolbarItems.All,
                        customItems: [{
                            groupIndex: 6,
                            index: 5,
                            type: 'Default',
                            id: 'viewer_edit',
                            prefixIcon: "e-viewer-icons edit",
                            cssClass: "e-icon e-edit e-reportviewer-icon ej-webicon",
                            style: 'font-size:36px',
                            tooltip: { header: 'Edit', content: 'Edit the Report Design' }
                        }]
                    },
                    parameterSettings: {
                        position: "top",
                        hideTooltip: true,
                        hideParameterBlock: true,
                        enablePopupResize: true
                    },
                    enableDropDownSearch: true,
                    hyperlink: onHyperlink,
                    drillThrough: onDrillThrough,
                    toolBarItemClick: ontoolBarItemClick
                });
            }
        }
    }

    function onHyperlink(args) {
        args.cancel = true;

        if (!args.actionInfo || !args.actionInfo.Hyperlink) {
            console.error("Invalid hyperlink data.");
            return;
        }

        var TabMode = "";
        var splitUrl = args.actionInfo.Hyperlink.split(',');
        var url = splitUrl[0];
        TabMode = splitUrl[1] ? splitUrl[1].trim() : "new"; // Default to "new" if not specified

        if (TabMode === "popup") {
            var width = Math.floor(screen.width * 0.8);
            var height = Math.floor(screen.height * 0.7);
            var left = Math.floor((screen.width - width) / 2);
            var top = Math.floor((screen.height - height) / 2);
            var popup = window.open(
                url,
                "_blank",
                `width=${width},height=${height},top=${top},left=${left},resizable=yes,scrollbars=yes`
            );
            if (popup) {
                popup.focus();
            } else {
                console.error("Popup blocked by the browser. Please allow popups for this site.");
            }
        }
        else if (TabMode === "same") {
            window.location.href = url; // Open URL in the same tab
        }
        else {
            window.open(url, "_blank"); // Open URL in a new tab (default behavior)
        }
    }

    function onDrillThrough(args) {

        var TabMode = "";
        var parameters = args.actionInfo.Parameters;
        parameters.forEach(element => {
            if (element.Name === "TabMode") {
                TabMode = element.Value[0];
            }
        });

        if (TabMode === "popup") {
            args.cancel = true;
            modal.style.display = "block";
            let parameters_value = Object.values(args.actionInfo.Parameters).map(item => ({
                name: item.Name,
                values: item.Value
            }));
            $("#drillViewer").boldReportViewer({
                reportServiceUrl: args.model.reportServiceUrl,
                reportServerUrl: args.model.reportServerUrl,
                serviceAuthorizationToken: args.model.serviceAuthorizationToken,
                reportPath: args.actionInfo.ReportName,
                parameters: parameters_value,
                toolbarRenderMode: "Classic",
                toolbarSettings: {
                    showToolbar: true,
                    items: ej.ReportViewer.ToolbarItems.All
                },
                parameterSettings: {
                    position: "top",
                    hideTooltip: true,
                    hideParameterBlock: true,
                    enablePopupResize: true
                },
                enableDropDownSearch: true,
            });
        }
        else if (TabMode === "new") {
            args.cancel = true;
            let argss = {
                model: {
                    reportServiceUrl: args.model.reportServiceUrl,
                    reportServerUrl: args.model.reportServerUrl,
                    serviceAuthorizationToken: args.model.serviceAuthorizationToken
                },
                actionInfo: {
                    reportPath: args.actionInfo.ReportName,
                    Parameters: args.actionInfo.Parameters
                }
            };
            sessionStorage.setItem("argss", JSON.stringify(argss));
            // window.open("viewer.html", "_blank");
            openDrillViewer(argss);
        }
    };

    closeBtn.onclick = function () {
        modal.style.display = "none";
    };

    maximizeBtn.onclick = function () {
        if (isMaximized) {
            drillViewer.style.width = "100% !important";
            drillViewer.style.height = "100% !important";
            modalContent.style.width = "80%";
            modalContent.style.height = "80%";
            modalContent.style.top = "10%";
            modalContent.style.left = "10%";
            maximizeBtn.innerHTML = "□";
            isMaximized = false;
            var drillreportviewerObj = $("#drillViewer").data("boldReportViewer");
            drillreportviewerObj._viewerResize();
        } else {
            drillViewer.style.width = "100% !important";
            drillViewer.style.height = "100% !important";
            modalContent.style.width = "100%";
            modalContent.style.height = "100%";
            modalContent.style.top = "0";
            modalContent.style.left = "0";
            maximizeBtn.innerHTML = "-";
            isMaximized = true;
            var drillreportviewerObj = $("#drillViewer").data("boldReportViewer");
            drillreportviewerObj._viewerResize();
        }
    };

    function openDrillViewer(args) {
        const argsString = encodeURIComponent(JSON.stringify(args));
        const newWindow = window.open('', '_blank');

        if (!newWindow) {
            alert('Popup blocked! Please allow popups for this site.');
            return;
        }

        newWindow.document.write(`<!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Drill Viewer</title>
                
                <!-- Report Designer component styles -->
                <link href="https://cdn.boldreports.com/8.1.5/content/v2.0/tailwind-light/bold.report-designer.min.css" rel="stylesheet" />
                <link href="https://cdn.boldreports.com/8.1.5/content/v2.0/tailwind-light/bold.report-viewer.min.css" rel="stylesheet" />  
                <link href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.37.0/codemirror.min.css" rel="stylesheet" />
                <link href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.37.0/addon/hint/show-hint.min.css" rel="stylesheet" />
                    

                <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"><\/script>

                <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.37.0/codemirror.min.js" type="text/javascript"><\/script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.37.0/addon/hint/show-hint.min.js" type="text/javascript"><\/script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.37.0/addon/hint/sql-hint.min.js" type="text/javascript"><\/script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.37.0/mode/sql/sql.min.js" type="text/javascript"><\/script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.37.0/mode/vb/vb.min.js" type="text/javascript"><\/script>


                <!-- Report Designer component dependent scripts -->
                <script src="https://cdn.boldreports.com/8.1.5/scripts/v2.0/common/bold.reports.common.min.js"><\/script>
                <script src="https://cdn.boldreports.com/8.1.5/scripts/v2.0/common/bold.reports.widgets.min.js"><\/script>

                <!-- Report Viewer and Designer component scripts -->
                <script src="https://cdn.boldreports.com/8.1.5/scripts/v2.0/bold.report-viewer.min.js"><\/script>
                <script src="https://cdn.boldreports.com/8.1.5/scripts/v2.0/bold.report-designer.min.js"><\/script>

                <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/3.1.9-1/crypto-js.min.js"><\/script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/3.1.9-1/hmac-sha256.min.js"><\/script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/3.1.9-1/enc-base64.min.js"><\/script>
            </head>
            <body>
                <div id="drillViewer" style="width: 100%; height: 950px;"></div>
                <script>
                    let args = JSON.parse(decodeURIComponent("${argsString}"));
                    if (args) {
                                let parameters_value = Object.values(args.actionInfo.Parameters).map(item => ({
                                    name: item.Name,
                                    values: item.Value
                                }));

                            $(document).ready(function () {
                                $("#drillViewer").boldReportViewer({
                                    reportServiceUrl: args.model.reportServiceUrl,
                                    reportServerUrl: args.model.reportServerUrl,
                                    serviceAuthorizationToken: args.model.serviceAuthorizationToken,
                                    reportPath: args.actionInfo.reportPath,
                                    parameters: parameters_value,
                                    toolbarRenderMode: "Classic",
                                    toolbarSettings: {
                                        showToolbar: true,
                                        items: ej.ReportViewer.ToolbarItems.All
                                    },
                                    parameterSettings: {
                                        position: "top",
                                        hideTooltip: true,
                                        hideParameterBlock: true,
                                        enablePopupResize: true
                                    },
                                    enableDropDownSearch: true,
                                });
                            });
                        } else {
                            alert("Error: No report data received!");
                        }
                <\/script>
            </body>
            </html>`);

        newWindow.document.close();
    }

    titleBar.addEventListener("mousedown", (e) => {
        isDragging = true;
        offsetX = e.clientX - modalContent.offsetLeft;
        offsetY = e.clientY - modalContent.offsetTop;
    });

    window.addEventListener("mousemove", (e) => {
        if (isDragging) {
            modalContent.style.left = `${e.clientX - offsetX}px`;
            modalContent.style.top = `${e.clientY - offsetY}px`;
        }
    });

    window.addEventListener("mouseup", () => {
        isDragging = false;
    });
    /* @kiran@10032025 - End*/

</script>