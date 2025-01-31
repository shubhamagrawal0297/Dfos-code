<?php
$this->load->view("layout/header");
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$comingSoon = false;

if (!empty($mainFormList) && count($mainFormList) == 1) {
    $fvf_main_form_id = $mainFormList[0]->fvf_main_form_id;
    $url_link = site_url('admin/dashboard/form_via_form/form/audit/') . $fvf_main_form_id;
} else if (!empty($mainFormList) && count($mainFormList) > 1) {
    $url_link = site_url('admin/dashboard/form_via_form/form/list');
} else {
}
?>
<style type="text/css">
    .content-wrap section {
        max-width: 100%;
    }

    .m-portlet {
        margin-bottom: 0px;
    }

    .m-widget24 .m-widget24__item .m-widget24__title {
        margin-top: 20px;
    }

    .m-widget24__title {
        margin-bottom: 30px;
    }

    .content-wrap section {
        text-align: left;
    }

    a.m-widget24__title {
        margin-top: 0px !important;
        margin-left: 0px !important;
        margin-bottom: 0px !important;
    }

    a.m-widget24__title:hover {
        text-decoration: none;
    }

    a.m-widget24__stats {
        margin-top: 0px !important;
        margin-left: 0px !important;
        margin-bottom: 0px !important;
        margin-right: 0px !important;
    }

    a.m-widget24__stats:hover {
        text-decoration: none;
    }

    .table_thead {
        background: #059bff !important;
        color: #FFF !important;
    }

    div.dt-buttons {
        margin-bottom: 0px !important;
        margin-top: 15px !important;
    }

    .tabs-style-bar nav ul li.tab-current a {
        background: <?= (!empty($selectedModule->dashboard_color) ? $selectedModule->dashboard_color : '#00a963'); ?>;
    }

    /* @maulik@05112024 - ## enable fullscreen mode*/
    .full-screen {
        height: 25px;
        width: 27px;
        position: fixed;
        top: 8rem;
        right: 20px;
        cursor: pointer;
        z-index: 1000;
    }

    .m-demo {
        padding-left: 0px !important;
        padding-top: 0px !important;
    }

    .content-wrap div.content-current {
        margin: 0 auto;
        padding: 1em;
    }

    .tabs nav ul {
        position: relative;
        display: flex;
        padding-left: 1em;
        max-width: 1200px;
        list-style: none;
        flex-flow: row wrap;
    }
</style>

<div class="m-content" style="padding: 0px !important;background-color:#e5e5e5">
    <div class="row">
        <div class="col-md-12">
            <?php if (empty($selectedModule) || $selectedModule->module_dashboard_status == '1' && !$module_data) :
                $comingSoon = true;
            ?>
                <div class="col-md-12 row" style="margin: 280px 0px 0px 539px;font-size: 43px;font-weight: 600;color:black;font-family:Avenir"> Coming Soon...</div>
                <div style="margin-left: 521px;font-weight: 500;color:black;font-family:Avenir">We are working hard to bring you something amazing. Stay tuned!</div>
            <?php else: ?>
                <div class="">
                    <div class="tabDiv mt-0" style="display: inline-block; width: 100%;">
                        <div class="tabs tabs-style-bar">
                            <nav>
                                <ul>
                                    <?php if (!empty($selectedModule) && $selectedModule->module_dashboard_status == '0') : ?>
                                        <li><a href="#section-bar-0" class="icon icon-box">
                                                <span><?= (!empty($selectedModule->dashboard_name) ? $selectedModule->dashboard_name : 'DFOS Dashboard'); ?></span>
                                            </a></li>
                                    <?php endif; ?>

                                    <!-- @shraddha -->
                                    <?php
                                    if ($module_data && count($module_data) > 0) {
                                        $selectedOptionUrl = "";
                                        $selectedOptionHeight = "";
                                        $selectedOptionWidth = ""; // @maulik@16012025 ## module dashboard width add
                                    ?>
                                        <select class="form-control m-input" style="width: 250px;margin-top: 10px;" id="selecDropdown" onchange="changeURLSelect(this.value,false,this)">
                                            <?php foreach ($module_data as $tkey => $tvalue) {
                                                $section_url = "";
                                                if ($tvalue->modules_url_id == 1390) {
                                                    $section_url = $tvalue->url . '?user_id=' . $this->user_id;
                                                } else {
                                                    $section_url = $tvalue->url;
                                                }

                                                if ($tkey == 0) {
                                                    $selectedOptionUrl = $section_url;
                                                    $selectedOptionHeight = $tvalue->height;
                                                    $selectedOptionWidth = isset($tvalue->width) ? $tvalue->width : 1000; // @maulik@16012025 ## module dashboard width add
                                                }
                                            ?>
                                                <option value="<?= $tvalue->url; ?>" rel="<?= $tkey + 1 ?>" data-new-tab="<?= $tvalue->disp_new_tab; ?>" height="<?= $tvalue->height ?>px" width="<?= $tvalue->width ?>px">
                                                    <a href="javascript:void(0)" onclick="functionchangeURL('<?= $tvalue->url; ?>','<?= $tvalue->height ?>','<?= $tvalue->width ?>')" target="_blank" class="icon icon-box">
                                                        <span><?= $tvalue->title; ?></span>
                                                    </a>
                                                </option>
                                            <?php }  ?>

                                        </select>
                                        <!-- @maulik@05112024 - ## enable fullscreen mode -->
                                        <div>
                                            <img id="fullscreenIcon" class="full-screen" src="<?= site_url() ?>assets/image_used/full-screen.png" alt="no img" title="Full Screen">
                                        </div>
                                        <!-- end -->
                                        <!-- </li> -->
                                    <?php } ?>
                                    <!-- end shraddha code -->
                                    <?php if (!empty($selectedModule) && $selectedModule->pm_dashboard_status == '1') : ?>
                                        <a href="<?= site_url('admin/form_via_form/pm/dashboard') ?>" class="linkBlock icon icon-box" onclick="location.href='<?= site_url('admin/form_via_form/pm/dashboard') ?>';"><span>PM Dashboard - Task Level</span></a>
                                    <?php endif; ?>
                                    <?php if (!empty($selectedModule) && $selectedModule->pm_machine_dashboard_status == '1') : ?>
                                        <a href="<?= site_url('admin/form_via_form/pm/machine/dashboard') ?>" class="linkBlock icon icon-box" onclick="location.href='<?= site_url('admin/form_via_form/pm/machine/dashboard') ?>';"><span>PM Dashboard - Machine Level</span></a>
                                    <?php endif; ?>
                                </ul>
                            </nav>
                            <div class="content-wrap">
                                <div id="section-bar-1" class="content-current">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="m-portlet m-portlet--mobile" style="margin:0;overflow-x: scroll;width:100%;"> <!-- @maulik@16012025 ## module dashboard width add -->
                                                <iframe frameborder=0 src="<?= $selectedOptionUrl ?>" id="myIframe" style="height: <?= $selectedOptionHeight; ?>px;width: <?= $selectedOptionWidth ?>px;overflow-x: scroll;"></iframe>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                                //@gunjan@08082024 - add query for getting first dashboard url in ascending order
                                $res_s = $this->db->query("SELECT url FROM modules_url where module_id = $this->module_id and url_status!=1 and is_button_location is null  order by modules_url_id limit 1 ");
                                $url = $res_s->result();
                                ?>
                                <input type="hidden" id="iframeURL" value="<?php echo $url[0]->url; ?>">
                                <!--@end-->
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<?php
if (!$comingSoon) {
?>
    <script type="text/javascript">
        //@gunjan@08082024 -function for change url on basis of select dropdown
        //@maulik@27082024 -pass value parameter for open report url in new tab based on disp_new_tab value
        function changeURLSelect(elm, hasRun, value) {
            var selectedOption = value.options[value.selectedIndex];
            var url = selectedOption.value;
            var newTab = selectedOption.getAttribute('data-new-tab');
            var dashboardHeight = selectedOption.getAttribute('height'); // @maulik@16012025 ## dynamic height
            var dashboardWidth = selectedOption.getAttribute('width'); // @maulik@16012025 ## dynamic width

            if (newTab === "1") {
                // Open in a new tab
                window.open(url, '_blank', 'noopener,noreferrer');
            } // end@maulik@27082024 
            dashboardUrl(elm, hasRun, dashboardHeight, dashboardWidth); // // @maulik@16012025 ## pass height adn width to function
        }
        //end

        //@gunjan@08082024 - call a function on load with first select dropdown value for iframe
        //@maulik@16012025 - update the function to set dynamic height and width on which the current option is selected
        window.onload = function() {
            // alert(123)
            if (!localStorage.getItem('firstLoadDone')) { //first value of select dropdown will be call only of first time page load
                localStorage.removeItem('currentUrl');
                // Function runs only on the first page load
                var iframeURL = $('#iframeURL').val(); // get first url value in hidden textfeild
                var selectedOption = $('#selecDropdown option:selected');
                var height = selectedOption.attr('height'); // Default height if not present
                var width = selectedOption.attr('width');  // Default width if not present
                dashboardUrl(iframeURL, false, height, width);
                // dashboardUrl(iframeURL, false);
                // Set the flag in localStorage to indicate the function has run
                localStorage.setItem('firstLoadDone', 'true');
            } else { // after first load session currentUrl value will be load while refreshing the page.
                var currentUrl = localStorage.getItem('currentUrl');
                // If currentUrl exists, set the iframe and dropdown accordingly
                if (currentUrl) {
                    $('#myIframe').attr('src', currentUrl);

                    // Update the dropdown to match the current URL
                    $('#selecDropdown option').each(function () {
                        if ($(this).val() === currentUrl) {
                            $(this).prop('selected', true);
                            // Extract height and width from the selected option
                            var height = $(this).attr('height'); // Default height if not present
                            var width = $(this).attr('width');  // Default width if not present
                            dashboardUrl(currentUrl, false, height, width);
                        }
                    });
                } else {
                    // Fallback to the first value if no currentUrl is set
                    var iframeURL1 = $('#iframeURL').val();
                    var selectedOption = $('#selecDropdown option:selected');
                    var height = selectedOption.attr('height');
                    var width = selectedOption.attr('width');
                    dashboardUrl(iframeURL1, false, height, width);
                    // dashboardUrl(iframeURL1, false);
                }
                // if (currentUrl) {
                //     var iframeURL1 = currentUrl;
                // } else {
                //     iframeURL1 = $('#iframeURL').val();
                // }
                // dashboardUrl(iframeURL1, false);
            }
        };

        // delete currentUrl which store in localStorage on click of anchor tag
        document.querySelectorAll('a').forEach(function(link) {
            link.addEventListener('click', function() {
                localStorage.removeItem('currentUrl');
            });
        });

        function dashboardUrl(iframeURL, hasRun, dashboardHeight, dashboardWidth) // function to call dashboard url as per first load and as per select dropdown
        {
            console.log('11111',$('#selecDropdown').val());
            console.log('iframeURL',iframeURL);

            if (!hasRun) {
                hasRun = true;
                $('#myIframe').attr('src', iframeURL);
                // @maulik@16012025 ## set dynamic height and width to iframe when selecting dashboard
                $('#myIframe').css({
                    'height': dashboardHeight, // Set the desired height
                    'width': dashboardWidth   // Set the desired width
                });
                // end@maulik
                localStorage.currentUrl = iframeURL;
            }
        }
    </script>
    <!-- @maulik@05112024 - ## enable fullscreen mode -->
    <!-- refactored code -->
    <script type="text/javascript">
        $(document).ready(function() {
            const fullscreenIcon = $('#fullscreenIcon');
            const header = $('#pageHeader');
            const sidebar = $('#m_aside_left');
            const fullscreenStyleId = 'fullscreenIconTopStyle';

            // Function to toggle fullscreen mode
            function toggleFullscreen() {
                if (!document.fullscreenElement) {
                    document.documentElement.requestFullscreen().catch(err => {
                        alert(`Error attempting to enable full-screen mode: ${err.message} (${err.name})`);
                    });
                } else {
                    document.exitFullscreen();
                }
            }
            // Function to handle fullscreen mode state changes
            function handleFullscreenChange() {
                if (fullscreenIcon.length) {
                    const isFullscreen = !!document.fullscreenElement;

                    // Update icon and tooltip based on fullscreen state
                    fullscreenIcon.attr('src', isFullscreen ?
                        "<?= site_url() ?>assets/image_used/exit-full-screen.png" :
                        "<?= site_url() ?>assets/image_used/full-screen.png");
                    fullscreenIcon.attr('title', isFullscreen ? "Exit Full Screen" : "Full Screen");

                    // Toggle header and sidebar visibility
                    header.css('display', isFullscreen ? 'none' : '');
                    sidebar.css('display', isFullscreen ? 'none' : '');

                    // Manage injected style for top position
                    let styleElement = $('#' + fullscreenStyleId);
                    if (isFullscreen) {
                        if (!styleElement.length) {
                            styleElement = $('<style>', {
                                id: fullscreenStyleId,
                                html: `
                            #fullscreenIcon {
                                top: 2rem !important;}`
                            });
                            $('head').append(styleElement);
                        }
                        $('.m-aside-left--fixed .m-body').addClass('m-demo');
                    } else {
                        if (styleElement.length) styleElement.remove();
                        $('.m-aside-left--fixed .m-body').removeClass('m-demo');
                    }
                }
            }
            // Attach event listeners
            fullscreenIcon.on('click', toggleFullscreen);
            $(document).on('fullscreenchange', handleFullscreenChange);
        });
    </script>
<?php
}
?>