<script>
    /// ---- Setup Infra Start --- ///
    //Start -- Variable for Setup Infra
    var is_fvf_main_plant = "<?= !empty($other_data) ? $other_data->is_fvf_main_plant : ''; ?>";
    var is_fvf_main_area = "<?= !empty($other_data) ?  $other_data->is_fvf_main_area : ''; ?>";
    var is_fvf_main_line = "<?= !empty($other_data) ?  $other_data->is_fvf_main_line : ''; ?>";
    var is_fvf_main_resource = "<?= !empty($other_data) ?  $other_data->is_fvf_main_resource : ''; ?>";
    var is_fvf_main_subresource = "<?= !empty($other_data) ?  $other_data->is_fvf_main_subresource: ''; ?>";
    var fvf_schedule_id = "<?= $fvf_schedule_id; ?>";
    var sitecount = "<?= !empty($sitecount) ? $sitecount : ''; ?>";
    var plantlist = "<?= !empty($plantlist) ? count($plantlist) : 0; ?>";
    var fvf_main_resource_id;
    var fvf_main_plant_id;
    var fvf_main_area_id;
    <?php
    //@mitesh@09062025#CloneWithInfraData
    $infra_answers = $other_data ? $other_data->audit_data : '';
    if(isset($is_clone_icon) && $is_clone_icon==1)
    {
        ?>
        fvf_main_plant_id = "<?=$infra_answers && isset($infra_answers->plant_id) ? $infra_answers->plant_id : ''?>";
        fvf_main_area_id = "<?=$infra_answers && isset($infra_answers->area_id) ? $infra_answers->area_id : ''?>";
        fvf_main_resource_id = "<?=$infra_answers && isset($infra_answers->resource_id) ? $infra_answers->resource_id : ''?>";
        <?php
    }
    ?>
    //End -- Variable for Setup Infra

    //@nilesh@09092026#InfraSelect2Search - searchable dropdowns for infra fields without changing cascade logic
    function getInfraSelect2Config() {
        return {
            width: '100%',
            minimumResultsForSearch: 0
        };
    }

    function bindInfraSelect2($select) {
        if (!$select.length || typeof $.fn.select2 !== 'function' || $select.data('select2')) {
            return;
        }
        $select.select2(getInfraSelect2Config());
    }

    function refreshInfraSelect2($select) {
        if (!$select.length) {
            return;
        }
        if (!$select.data('select2')) {
            bindInfraSelect2($select);
            return;
        }
        $select.trigger('change.select2');
    }

    function emptyInfraSelect($select) {
        $select.empty();
        refreshInfraSelect2($select);
    }

    function resetInfraSelectPlaceholder($select, placeholderText) {
        if (!$select.length) {
            return;
        }
        $select.empty();
        $select.append($("<option></option>").attr("value", "").text(placeholderText));
        $select.val("");
        refreshInfraSelect2($select);
    }

    function resetDependentInfraSelects(selectConfigs) {
        $.each(selectConfigs, function (_, config) {
            resetInfraSelectPlaceholder($(config.id), config.placeholder);
        });
    }

    function getInfraSelectsAfterSite() {
        return [
            { id: "#infra_plantid", placeholder: "Select Plant" },
            { id: "#infra_areaid", placeholder: "Select Area" },
            { id: "#infra_lineid", placeholder: "Select Line" },
            { id: "#infra_resourceid", placeholder: "Select Resource" },
            { id: "#infra_subresourceid", placeholder: "Select Sub Resource" }
        ];
    }

    function getInfraSelectsAfterPlant() {
        return [
            { id: "#infra_areaid", placeholder: "Select Area" },
            { id: "#infra_lineid", placeholder: "Select Line" },
            { id: "#infra_resourceid", placeholder: "Select Resource" },
            { id: "#infra_subresourceid", placeholder: "Select Sub Resource" }
        ];
    }

    function getInfraSelectsAfterArea() {
        return [
            { id: "#infra_lineid", placeholder: "Select Line" },
            { id: "#infra_resourceid", placeholder: "Select Resource" },
            { id: "#infra_subresourceid", placeholder: "Select Sub Resource" }
        ];
    }

    function getInfraSelectsAfterLine() {
        return [
            { id: "#infra_resourceid", placeholder: "Select Resource" },
            { id: "#infra_subresourceid", placeholder: "Select Sub Resource" }
        ];
    }

    function getInfraSelectsAfterResource() {
        return [
            { id: "#infra_subresourceid", placeholder: "Select Sub Resource" }
        ];
    }

    function initInfraSearchableSelects() {
        var selectors = [
            '#infra_siteid',
            '#infra_plantid',
            '#infra_areaid',
            '#infra_lineid',
            '#infra_resourceid',
            '#infra_subresourceid',
            '#sku_id'
        ];
        $.each(selectors, function (_, selector) {
            bindInfraSelect2($(selector));
        });
    }

    initInfraSearchableSelects();

    // Plant Selection Start
    if (is_fvf_main_plant != 0) {
        var trigger = sitecount == 1 ? "change" : "none";
        if ($("#infra_siteid").val()) {
            var site_id = $("#infra_siteid").val();
            emptyInfraSelect($("#infra_plantid"));
            emptyInfraSelect($("#infra_areaid"));
            plantlistInfra(site_id,fvf_main_plant_id); //@mitesh@09062025#CloneWithInfraData - Plant Id passed as argument
        }
        $("#infra_siteid").on("change", function (e) {
            var site_id = $(this).val();
            resetDependentInfraSelects(getInfraSelectsAfterSite());
            if (!site_id) {
                return;
            }
            plantlistInfra(site_id);
        }).trigger(trigger);

        function plantlistInfra(site_id,plant_id=null) { //@mitesh@09062025#CloneWithInfraData - Plant ID with default null value added as parameter
            if (!site_id) {
                return;
            }
            $.ajax({
                type: 'GET',
                url: site_url + "admin/web/formviaform/infra/plantlist?is_open_url=<?= $is_open_url ?>",
                data: {
                    site_id: site_id,
                    form_id: form_id,
                    fvf_schedule_id: fvf_schedule_id
                },
                dataType: "json",
                success: function (data) {
                    var plants_dp = $("#infra_plantid");
                    plants_dp.empty();

                    var plantcount = data.length;
                    if (plantcount != 1) {
                        plants_dp.append("<option value=\"\">Select Plant</option>");
                    }

                    $.each(data, function (key, value) {
                        plants_dp.append("<option value=\"" + value.plant_id + "\">" + value
                            .plant_name + "</option>");
                    });

                    if(plant_id) //@mitesh@09062025#CloneWithInfraData
                    {
                        $("#infra_plantid").val(plant_id).trigger("change");
                    }

                    if (is_fvf_main_area != 0 && plantcount == 1) {
                        arealistInfra(data[0].plant_id);
                    }
                    refreshInfraSelect2(plants_dp);
                }
            });
        }
    }
    // Plant Selection End

    // Area selection start
    if (is_fvf_main_area != 0) {
        var trigger = plantlist == 1 ? "change" : "none";
        if ($("#infra_plantid").val()) {
            var plant_id = $("#infra_plantid").val();
            emptyInfraSelect($("#infra_areaid"));
            arealistInfra(plant_id);
        }
        $("#infra_plantid").on("change", function (e) {
            var plant_id = $(this).val();
            resetDependentInfraSelects(getInfraSelectsAfterPlant());
            if (!plant_id) {
                return;
            }
            arealistInfra(plant_id);
        }).trigger(trigger);

        function arealistInfra(plant_id) {
            if (!plant_id) {
                return;
            }
            $.ajax({
                type: 'GET',
                url: site_url + "admin/web/formviaform/infra/arealist?is_open_url=<?= $is_open_url ?>",
                data: {
                    plant_id: plant_id,
                    form_id: form_id,
                    fvf_schedule_id: fvf_schedule_id
                },
                dataType: "json",
                success: function (data) {
                    var area_dp = $("#infra_areaid");
                    area_dp.empty();

                    var areacount = data.length;
                    if (typeof areacount != 'undefined' && areacount != 1) {
                        area_dp.append("<option value=\"\">Select Area</option>");
                    }

                    $.each(data, function (key, value) {
                        area_dp.append("<option value=\"" + value.department_id + "\">" + value
                            .department_name + "</option>");
                    });

                    if(fvf_main_area_id) //@mitesh@09062025#CloneWithInfraData
                    {
                        $("#infra_areaid").val(fvf_main_area_id).trigger("change");
                    }

                    if (is_fvf_main_line != 0 && typeof areacount != 'undefined' && areacount == 1) {
                        linelistInfra(data[0].department_id);
                        areaNcUsers(data[0].department_id); //@kiran@25042024#areawisencusers
                    } else if (is_fvf_main_resource != 0 && typeof areacount != 'undefined' && areacount == 1) {
                        resourcelistInfra(data[0].department_id);
                        areaNcUsers(data[0].department_id); //@kiran@25042024#areawisencusers
                    }
                    refreshInfraSelect2(area_dp);
                }
            });
        }
    }
    // Area selection end

    /* Area wise responsiblity change */
    if ($("#infra_areaid").val()) {
        var area_id = $("#infra_areaid").val();
        areaNcUsers(area_id);
    }
    $("#infra_areaid").on("change", function (e) {
        var area_id = $(this).val();
        areaNcUsers(area_id);
    }).trigger("change"); //@kiran@10072023 added trigger-change
    function areaNcUsers(area_id) {
        $.ajax({
            type: 'GET',
            url: site_url +
                "admin/form_via_form/webaudit/FormViaFormWebController/areaNcUsers?is_open_url=<?= $is_open_url ?>",
            data: {
                area_id: area_id,
                form_id: form_id
            },
            dataType: "json",
            success: function (data) {
                var ncdrp = $(".ncusers_cls"); //#Pending
                ncdrp.empty();
                var areacount = data.length;
                if (typeof areacount != 'undefined' && areacount != 1) {
                    ncdrp.append("<option value=\"\"></option>");
                }
                $.each(data, function (key, value) {
                    ncdrp.append("<option value=\"" + value.user_id + "\">" + value.name + "</option>");
                });
            }
        });
    }
    /* end */

    if (is_fvf_main_line != 0) {

        if ($("#infra_areaid").val()) {
            var area_id = $("#infra_areaid").val();
            emptyInfraSelect($("#infra_lineid"));
            emptyInfraSelect($("#infra_resourceid"));
            linelistInfra(area_id);
        }
        $("#infra_areaid").on("change", function (e) {
            var area_id = $(this).val();
            resetDependentInfraSelects(getInfraSelectsAfterArea());
            if (!area_id) {
                return;
            }
            linelistInfra(area_id);
        }).trigger("change");

        function linelistInfra(area_id) {
            if (!area_id) {
                return;
            }
            $.ajax({
                type: 'GET',
                url: site_url + "admin/web/formviaform/infra/linelist?is_open_url=<?= $is_open_url ?>",
                data: {
                    area_id: area_id,
                    form_id: form_id,
                    fvf_schedule_id: fvf_schedule_id
                },
                dataType: "json",
                success: function (data) {
                    var line_dp = $("#infra_lineid");
                    line_dp.empty();
                    var linecount = data.length;
                    if (linecount != 1) {
                        line_dp.append("<option value=\"\">Select Line</option>");
                    }
                    $.each(data, function (key, value) {
                        line_dp.append("<option value=\"" + value.line_id + "\">" + value.line_name +
                            "</option>");
                    });

                    if (is_fvf_main_resource != 0 && typeof linecount != 'undefined' && linecount == 1) {
                        resourcelinelistInfra(data[0].line_id);
                    }
                    refreshInfraSelect2(line_dp);
                },
                error: function (xhr, status, error) {
                    var line_dp = $("#infra_lineid");
                    line_dp.empty();
                    line_dp.append("<option value=\"\">Select Line</option>");
                    refreshInfraSelect2(line_dp);
                }
            });
        }
    } else if (is_fvf_main_resource != 0) {

        if ($("#infra_areaid").val()) {
            var area_id = $("#infra_areaid").val();
            emptyInfraSelect($("#infra_resourceid"));
            resourcelistInfra(area_id);
        }
        $("#infra_areaid").on("change", function (e) {
            var area_id = $(this).val();
            resetDependentInfraSelects(getInfraSelectsAfterArea());
            if (!area_id) {
                return;
            }
            resourcelistInfra(area_id);
        }).trigger("change");

        function resourcelistInfra(area_id) {
            if (!area_id) {
                return;
            }
            $.ajax({
                type: 'GET',
                url: site_url + "admin/web/formviaform/infra/resourcelist?is_open_url=<?= $is_open_url ?>",
                data: {
                    area_id: area_id,
                    form_id: form_id,
                    fvf_schedule_id: fvf_schedule_id
                },
                dataType: "json",
                success: function (data) {
                    var resource_dp = $("#infra_resourceid");
                    resource_dp.empty();
                    var resourcecount = data.length;
                    if (resourcecount != 1) {
                        resource_dp.append("<option value=\"\">Select Resource</option>");
                    }
                    $.each(data, function (key, value) {
                        resource_dp.append("<option value=\"" + value.resource_id + "\">" + value
                            .resource_name + "</option>");
                    });

                    if (is_fvf_main_subresource != 0 && typeof resourcecount != 'undefined' && resourcecount ==
                        1) {
                        subResourcelistInfra(data[0].resource_id);
                    }
                    refreshInfraSelect2(resource_dp);
                }
            });
        }
    }

    if (is_fvf_main_resource != 0) {

        if ($("#infra_lineid").val()) {
            var line_id = $("#infra_lineid").val();
            emptyInfraSelect($("#infra_resourceid"));
            resourcelinelistInfra(line_id);
        }

        $("#infra_lineid").on("change", function (e) {
            var line_id = $(this).val();
            resetDependentInfraSelects(getInfraSelectsAfterLine());
            if (!line_id) {
                return;
            }
            resourcelinelistInfra(line_id);
        }).trigger("change");

        function resourcelinelistInfra(line_id) {
            if (!line_id) {
                return;
            }
            $.ajax({
                type: 'GET',
                url: site_url + "admin/web/formviaform/infra/resourcelinelist?is_open_url=<?= $is_open_url ?>",
                data: {
                    line_id: line_id,
                    form_id: form_id,
                    fvf_schedule_id: fvf_schedule_id
                },
                dataType: "json",
                success: function (data) {
                    var resource_dp = $("#infra_resourceid");
                    resource_dp.empty();
                    var resourcecount = data.length;
                    if (resourcecount != 1) {
                        resource_dp.append("<option value=\"\">Select Resource</option>");
                    }
                    $.each(data, function (key, value) {
                        resource_dp.append("<option value=\"" + value.resource_id + "\">" + value
                            .resource_name + "</option>");
                    });

                    if(fvf_main_resource_id) //@mitesh@09062025#CloneWithInfraData
                    {
                        $("#infra_resourceid").val(fvf_main_resource_id).trigger("change");
                    }

                    if (is_fvf_main_subresource != 0 && typeof resourcecount != 'undefined' && resourcecount ==
                        1) {
                        subResourcelistInfra(data[0].resource_id);
                    }
                    refreshInfraSelect2(resource_dp);
                }
            });
        }
    }

    if (is_fvf_main_subresource != 0) {

        if ($("#infra_resourceid").val()) {
            var resource_id = $("#infra_resourceid").val();
            emptyInfraSelect($("#infra_subresourceid"));
            subResourcelistInfra(resource_id);
        }

        $("#infra_resourceid").on("change", function (e) {
            var resource_id = $(this).val();
            resetDependentInfraSelects(getInfraSelectsAfterResource());
            if (!resource_id) {
                return;
            }
            subResourcelistInfra(resource_id);
        }).trigger("change");

        function subResourcelistInfra(resource_id) {
            if (!resource_id) {
                return;
            }
            $.ajax({
                type: 'GET',
                url: site_url + "admin/web/formviaform/infra/subresourcelist?is_open_url=<?= $is_open_url ?>",
                data: {
                    resource_id: resource_id,
                    form_id: form_id,
                    fvf_schedule_id: fvf_schedule_id
                },
                dataType: "json",
                success: function (data) {
                    var subresource_dp = $("#infra_subresourceid");
                    subresource_dp.empty();
                    var subresourcecount = data.length;
                    if (subresourcecount != 1) {
                        subresource_dp.append("<option value=\"\">Select Sub Resource</option>");
                    }
                    $.each(data, function (key, value) {
                        subresource_dp.append("<option value=\"" + value.subresource_id + "\">" + value
                            .subresource_name + "</option>");
                    });
                    refreshInfraSelect2(subresource_dp);
                }
            });
        }
    }

    /// ---- Setup Infra End--- ///
</script>