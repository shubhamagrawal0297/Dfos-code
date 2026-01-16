<?php
$informationData = $data->information_data;
$auditData = $data->lastaudits_data;
if ($web_view) {
?>
    <link href="https://devn.dfos.co/dfos-admin/mitesh/assets/vendors/base/vendors.bundle.css" rel="stylesheet" type="text/css" />
    <link href="https://devn.dfos.co/dfos-admin/mitesh/assets/demo/demo3/base/style.bundle.css" rel="stylesheet" type="text/css" />
    <link href="https://devn.dfos.co/dfos-admin/mitesh/assets/css/custom.css?1727257165" rel="stylesheet" type="text/css" />
    <style>
        body {
            padding: 10px;
            background-color: #ffffff;
        }

        table {
            border: 1px solid black;
        }
    </style>
<?php
}
?>

<style>
    .wb {
        word-break: break-all;
    }

    .text-red {
        color: red;
    }

    .text-green {
        color: green;
    }

    .more-content {
        display: none;
        /* Hide extra content initially */
    }

    .show-more {
        color: blue;
        cursor: pointer;
        text-decoration: underline;
    }

    @media ((min-width: 769px) and (max-width: 992px)) {
        body {
            font-size: 40px;
            padding: 6%;
            font-family:system-ui;
        }
        table {
            font-size: 35px;
            /* Smaller font for table */
        }
        th,
        td {
            padding: 17px !important;
            /* Reduce padding in table cells */
        }
        ul.question-info {
            padding-left: 10%;
            /* Add some padding for mobile */
        }
        .wb {
            word-break: auto-phrase;
        }
        .mt-10 {
            margin-top: 7%;
        }
        .w-11{
            width: 11%;
        }
        .w-24{
            width: 24%;
        }
    }
</style>
<div class="">
    <p><strong>Question : </strong><span class="infoQuestion"><?= $informationData->fvf_main_field_name ?></span></p>
    <ul class="question-info">
        <?php
        $questionJSON  = $informationData->is_question_json; // to get checkbox flag and color of question specification
        $jsonData = json_decode($questionJSON); // get json parameters in php
        
        //@kiran@09122025 - Initialize if null or false
        if (!$jsonData) {
            $jsonData = (object)[
                'info1' => (object)['flag' => '1', 'color' => 'red'],
                'info2' => (object)['flag' => '1', 'color' => 'red'],
                'info3' => (object)['flag' => '1', 'color' => 'red'],
                'info4' => (object)['flag' => '1', 'color' => 'red'],
                'info5' => (object)['flag' => '1', 'color' => 'red']
            ];
        }
        
        if (!$questionJSON) {
            $jsonData->info1->flag = '1';
            $jsonData->info2->flag = '1';
            $jsonData->info3->flag = '1';
            $jsonData->info4->flag = '1';
            $jsonData->info5->flag = '1';
            $jsonData->info1->color = 'red';
            $jsonData->info2->color = 'red';
            $jsonData->info3->color = 'red';
            $jsonData->info4->color = 'red';
            $jsonData->info5->color = 'red';
        } else if ($is_critical) {
            $jsonData->info1->color = 'red';
            $jsonData->info2->color = 'red';
            $jsonData->info3->color = 'red';
            $jsonData->info4->color = 'red';
            $jsonData->info5->color = 'red';
        }
        ?>
        <?php if ($informationData->fvf_main_field_info && $jsonData->info1->flag) : ?>
            <li style="color:<?php echo $jsonData->info1->color;  ?>"><?= $informationData->fvf_main_field_info; ?></li>
        <?php endif; ?>
        <?php if ($informationData->fvf_main_field_info2 && $jsonData->info2->flag) : ?>
            <li style="color:<?php echo $jsonData->info2->color;  ?>"><?= $informationData->fvf_main_field_info2; ?></li>
        <?php endif; ?>
        <?php if ($informationData->fvf_main_field_info3 && $jsonData->info3->flag) : ?>
            <li style="color:<?php echo $jsonData->info3->color;  ?>"><?= $informationData->fvf_main_field_info3; ?></li>
        <?php endif; ?>
        <?php if ($informationData->fvf_main_field_info4 && $jsonData->info4->flag) : ?>
            <li style="color:<?php echo $jsonData->info4->color;  ?>"><?= $informationData->fvf_main_field_info4; ?></li>
        <?php endif; ?>
        <?php if ($informationData->fvf_main_field_info5 && $jsonData->info5->flag) : ?>
            <li style="color:<?php echo $jsonData->info5->color;  ?>"><?= $informationData->fvf_main_field_info5; ?></li>
        <?php endif; ?>
    </ul>
</div>
<div class="last_audit_data mt-10">
    <?php
    if ($auditData) {
    ?>
        <p><strong>Last Audits</strong></p>
        <table class="table table-bordered table-responsive">
            <tr>
                <th>Date</th>
                <th>Answer</th>
                <th class="w-11">NC</th>
                <th class="w-24">Remark</th>
                <th>NC Status</th>
                <th>Closure Remark</th>
            </tr>
            <?php
            $loop = 1;
            foreach ($auditData as $audit) {
                $statusColor = '';
                if ($audit->task_status == 1) {
                    $statusColor = 'text-red';
                } else if ($audit->task_status == 2) {
                    $statusColor = 'text-green';
                }

                $closure_remark = $audit->task_remark;
                $remark = $audit->answer_remark;
                $initial_text_length = 50; // Display first 150 characters

                //Remark
                $remark_initial_text = substr($remark, 0, $initial_text_length);
                $remark_remaining_text = substr($remark, $initial_text_length);

                //Closure Remark
                $initial_text = substr($closure_remark, 0, $initial_text_length);
                $remaining_text = substr($closure_remark, $initial_text_length);

            ?>
                <tr>
                    <td><?= $audit->created_at ?></td>
                    <td class='wb'><?= $audit->answer ?></td>
                    <td class='wb'><?= $audit->is_nc_marked == 1  ? 'Yes' : '-' ?></td>
                    <td class='wb'>
                        <?php
                        echo $remark_initial_text;
                        if (strlen($remark) > $initial_text_length) {
                            // Only show "See more" if there's remaining text
                            echo '<span id="remark-more-content-' . $loop . '" class="more-content">' . $remark_remaining_text . '</span>';
                            echo ' <span id="show-more-remark-more-content-' . $loop . '" class="show-more" onclick="toggleContent(\'remark-more-content-' . $loop . '\')">See more</span>';
                        }
                        ?>
                    </td>
                    <td class='<?= $statusColor ?>'><?= $audit->task_status_name ?? '-' ?></td>
                    <td class='wb'>
                        <?php
                        echo $initial_text;
                        if (strlen($closure_remark) > $initial_text_length) {
                            // Only show "See more" if there's remaining text
                            echo '<span id="more-content-' . $loop . '" class="more-content">' . $remaining_text . '</span>';
                            echo ' <span id="show-more-more-content-' . $loop . '" class="show-more" onclick="toggleContent(\'more-content-' . $loop . '\')">See more</span>';
                        }
                        ?>
                    </td>
                </tr>
            <?php
                $loop++;
            }
            ?>
        </table>
    <?php
    } else {
    ?>
        <p><strong>Last Audits : No audit record found.</strong></p>
    <?php
    }
    ?>
</div>

<script>
    function toggleContent(id) {
        var moreContent = document.getElementById(id);
        var link = document.getElementById('show-more-' + id);
        if (!moreContent.style.display || moreContent.style.display === 'none') {
            moreContent.style.display = 'inline';
            link.innerHTML = 'See less';
        } else {
            moreContent.style.display = 'none';
            link.innerHTML = 'See more';
        }
    }
</script>