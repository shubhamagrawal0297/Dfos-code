<?php foreach ($row_list as $rowindex => $row) : ?>
    <tr>
        <td>
            <a href="<?=site_url('admin/data/model/data/edit/');?><?=$data_model_id;?>?question_answer_id=<?=$row->$unique_column;?>" style="color: #1B7EBC;"><?=$row->$unique_column;?></a>
        </td>
        <td>
            <a href="<?=site_url('admin/data/model/data/edit/');?><?=$data_model_id;?>?question_answer_id=<?=$row->$unique_column;?>" class="btn btn-success">View</a>
        </td>
    </tr>
<?php endforeach; ?>
