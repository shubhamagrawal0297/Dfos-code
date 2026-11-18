<?php
$this->load->view("layout/header");
$login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$comingSoon = false;
$dashboardAuthToken = trim((string) ($dashboard_auth_token ?? $this->Authorization ?? ''));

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
                                    ?>
                                        <select class="form-control m-input" style="width: 250px;margin-top: 10px;" id="selecDropdown" onchange="changeURLSelect(this.value,false,this)">
                                            <?php foreach ($module_data as $tkey => $tvalue) {
                                                $section_url = "";
                                                $optionUrl = $tvalue->url;
                                                if ($tvalue->modules_url_id == 1390) {
                                                    $section_url = $tvalue->url . '?user_id=' . $this->user_id;
                                                } else {
                                                    $section_url = $tvalue->url;
                                                }

                                                if ($tkey == 0) {
                                                    $selectedOptionUrl = $section_url;
                                                    $selectedOptionHeight = $tvalue->height;
                                                }
                                            ?>
                                                <option value="<?= $optionUrl; ?>" rel="<?= $tkey + 1 ?>" data-new-tab="<?= $tvalue->disp_new_tab; ?>">
                                                    <a href="javascript:void(0)" onclick="functionchangeURL('<?= $optionUrl; ?>')" target="_blank" rel="noopener noreferrer" class="icon icon-box">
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
                                            <div class="m-portlet m-portlet--mobile">
                                                <iframe frameborder=0 id="myIframe" data-dashboard-url="<?= htmlspecialchars((string) $selectedOptionUrl, ENT_QUOTES, 'UTF-8') ?>" style="width: 100%;height: <?= $selectedOptionHeight; ?>px;overflow-x: scroll;"></iframe>
                                                <script>
                                                    (function () {
                                                        var frame = document.getElementById('myIframe');
                                                        var dashboardAuthToken = <?= json_encode($dashboardAuthToken, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
                                                        var url = frame ? frame.getAttribute('data-dashboard-url') : '';
                                                        if (!frame || !url) {
                                                            return;
                                                        }
                                                        if (dashboardAuthToken && url.indexOf('token=') === -1) {
                                                            url += (url.indexOf('?') === -1 ? '?' : '&') + 'token=' + encodeURIComponent(dashboardAuthToken);
                                                        }
                                                        frame.src = url;
                                                    })();
                                                </script>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                                //@gunjan@08082024 - add query for getting first dashboard url in ascending order
                                $res_s = $this->db->query("SELECT url FROM modules_url where module_id = $this->module_id and url_status!=1 and is_button_location is null  order by modules_url_id limit 1 ");
                                $url = $res_s->result();
                                $dasUrl = append_dashboard_auth_token($url[0]->url ?? '', $dashboardAuthToken);
                                ?>
                                <input type="hidden" id="iframeURL" value="<?php echo $dasUrl; ?>">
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
        function selectedDashboardUrl(selectElement) {
            if (!selectElement || selectElement.selectedIndex < 0) {
                return '';
            }
            return selectElement.options[selectElement.selectedIndex].value;
        }

        function changeURLSelect(elm, hasRun, value) {
            var url = appendDashboardToken(selectedDashboardUrl(value));
            var newTab = value.options[value.selectedIndex].getAttribute('data-new-tab');

            if (newTab === "1") {
                // Open in a new tab
                window.open(url, '_blank', 'noopener,noreferrer');
            } // end@maulik@27082024
            dashboardUrl(url, hasRun);
        }
        //end

        var grafanaOpenStep = 0;
        var grafanaManualUserId = <?= json_encode((string) $login_id); ?>;
        var dashboardAuthToken = <?= json_encode($dashboardAuthToken); ?>;

        function appendDashboardToken(url) {
            if (!url || dashboardAuthToken === '') {
                return url;
            }
            var hash = '';
            var hashAt = url.indexOf('#');
            if (hashAt !== -1) {
                hash = url.slice(hashAt);
                url = url.slice(0, hashAt);
            }
            if (/(?:^|[?&])token=/.test(url)) {
                return url + hash;
            }
            var separator = url.indexOf('?') === -1 ? '?' : '&';
            return url + separator + 'token=' + encodeURIComponent(dashboardAuthToken) + hash;
        }

        function grafanaBasePath(url) {
            try {
                var target = new URL(url, window.location.href);
                var host = target.hostname.toLowerCase();
                var path = target.pathname;
                if (path.indexOf('/grafana/') === 0) {
                    return '/grafana';
                }
                if (path.indexOf('/xplot/') === 0) {
                    return '/xplot';
                }
                if (host.indexOf('xplot') === 0) {
                    return '';
                }
                return null;
            } catch (e) {
                return null;
            }
        }

        //@bhavesh@21102026 - manual XLOT login survives refresh and Df-OS logout
        function grafanaManualLoginKey(origin) {
            return 'xplotManualLogin:' + grafanaManualUserId + ':' + origin;
        }

        function grafanaManualLoginSaved(origin) {
            try {
                return localStorage.getItem(grafanaManualLoginKey(origin)) === '1';
            } catch (e) {
                return false;
            }
        }

        function rememberGrafanaManualLogin(origin) {
            try {
                localStorage.setItem(grafanaManualLoginKey(origin), '1');
            } catch (e) {
                return;
            }
        }

        //@bhavesh@21102026 - after an iframe logout, return to the module dashboard instead of Grafana home
        function grafanaFramePath(frame) {
            try {
                var location = frame.contentWindow.location;
                return location.pathname + location.search;
            } catch (e) {
                return '';
            }
        }

        function grafanaPathOnly(path) {
            var pathOnly = path.split('?')[0];
            if (pathOnly.length > 1 && pathOnly.charAt(pathOnly.length - 1) === '/') {
                return pathOnly.slice(0, -1);
            }
            return pathOnly;
        }

        function grafanaFrameIsManualLogin(path) {
            return grafanaPathOnly(path).slice(-6) === '/login';
        }

        function grafanaFrameIsHome(path, prefix) {
            var pathOnly = grafanaPathOnly(path);
            var root = prefix || '';
            return pathOnly === '/' || pathOnly === root;
        }

        function grafanaFramePointsAtDashboard(path, dashboardUrl) {
            var dashboardPath = grafanaPathOnly(new URL(dashboardUrl, window.location.href).pathname);
            return grafanaPathOnly(path) === dashboardPath;
        }

        function followGrafanaReturnPath(frame, prefix, dashboardUrl, step, state) {
            if (step !== grafanaOpenStep) {
                return;
            }
            var path = grafanaFramePath(frame);
            if (path === '') {
                return;
            }
            if (grafanaFramePointsAtDashboard(path, dashboardUrl)) {
                state.loginPushed = false;
                state.homePushed = false;
                return;
            }
            if (grafanaFrameIsHome(path, prefix)) {
                if (state.homePushed) {
                    return;
                }
                state.homePushed = true;
                frame.src = dashboardUrl;
                return;
            }
            if (!grafanaFrameIsManualLogin(path) || state.loginPushed) {
                return;
            }
            state.loginPushed = true;
            frame.src = dashboardUrl;
        }

        //@bhavesh@30102026 - xplot is another host, so a panel click must stay on the dashboard it opened
        function onGrafanaManualFrameLoad(state, frame, step) {
            if (step !== grafanaOpenStep || grafanaFramePath(frame) === '') {
                return;
            }
            followGrafanaReturnPath(frame, state.prefix, state.dashboardUrl, step, state);
        }

        function watchGrafanaManualSession(frame, prefix, dashboardUrl, step) {
            var state = {
                prefix: prefix,
                dashboardUrl: dashboardUrl,
                loginPushed: false,
                homePushed: false
            };
            frame.onload = function () {
                onGrafanaManualFrameLoad(state, frame, step);
            };
            frame.src = dashboardUrl;
        }

        function openGrafanaLoginPage(frame, target, prefix, dashboardUrl) {
            var step = ++grafanaOpenStep;
            if (grafanaManualLoginSaved(target.origin)) {
                watchGrafanaManualSession(frame, prefix, dashboardUrl, step);
                return;
            }
            var phase = 'start';
            frame.onload = function () {
                if (step !== grafanaOpenStep || phase !== 'logout') {
                    return;
                }
                phase = 'login';
                rememberGrafanaManualLogin(target.origin);
                watchGrafanaManualSession(frame, prefix, dashboardUrl, step);
            };
            phase = 'logout';
            frame.src = target.origin + (prefix || '') + '/logout';
        }

        function openGrafanaAsCurrentUser(frame, dashboardUrl) {
            var target = new URL(dashboardUrl, window.location.href);
            var prefix = grafanaBasePath(dashboardUrl);
            if (target.hostname.toLowerCase() !== window.location.hostname.toLowerCase()) {
                openGrafanaLoginPage(frame, target, prefix, dashboardUrl);
                return;
            }
            var step = ++grafanaOpenStep;
            var phase = 'start';
            frame.onload = function () {
                if (step !== grafanaOpenStep) {
                    return;
                }
                if (phase === 'logout') {
                    phase = 'dashboard';
                    frame.src = dashboardUrl;
                    return;
                }
                if (phase !== 'dashboard') {
                    return;
                }
                phase = 'oauth';
                var returnState = { loginPushed: false, homePushed: false };
                frame.onload = function () {
                    followGrafanaReturnPath(frame, prefix, dashboardUrl, step, returnState);
                };
                frame.src = target.origin + prefix + '/login/generic_oauth';
            };
            phase = 'logout';
            frame.src = target.origin + prefix + '/logout';
        }

        //@gunjan@08082024 - load the dashboard selected in the dropdown
        dashboardUrl(selectedDashboardUrl(document.getElementById('selecDropdown')), false);

        // delete currentUrl which store in localStorage on click of anchor tag
        document.querySelectorAll('a').forEach(function(link) {
            link.addEventListener('click', function() {
                localStorage.removeItem('currentUrl');
            });
        });

        function dashboardUrl(iframeURL, hasRun) // function to call dashboard url as per first load and as per select dropdown
        {
            if (hasRun || !iframeURL) {
                return;
            }
            iframeURL = appendDashboardToken(iframeURL);
            var frame = document.getElementById('myIframe');
            if (!frame) {
                return;
            }
            localStorage.currentUrl = iframeURL;
            if (grafanaBasePath(iframeURL) === null) {
                frame.onload = null;
                frame.src = iframeURL;
                return;
            }
            openGrafanaAsCurrentUser(frame, iframeURL);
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