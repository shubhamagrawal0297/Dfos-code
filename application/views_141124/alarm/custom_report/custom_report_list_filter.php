<table id="sample_1" class=" table-bordered display nowrap" style="width:100%">
    <thead>
        <tr>
           	<?php if(!empty($headerList)) : ?>
           		<?php foreach ($headerList as $hkey => $hval) : ?>
           			<th><?=$hval;?></th>
           		<?php endforeach; ?>
           	<?php endif; ?>
        </tr>
    </thead>
    <tbody>
    	<?php if(!empty($plc_address)) : ?>
    			<tr>
    			<?php if(!empty($keyArray)) : ?>
    				<?php foreach ($keyArray as $akey => $aval) : ?>
    					<td><?=(isset($plc_address[$aval]) && $plc_address[$aval] != '' ? $plc_address[$aval] : '');?></td>
    				<?php endforeach; ?>
    			<?php endif; ?>
    			</tr>
    	<?php endif; ?>
    	<?php if(!empty($dataArray)) : ?>
    		<?php foreach ($dataArray as $kkey => $krow) : ?>
    			<tr>
    			<?php if(!empty($keyArray)) : $ij_count = 0; ?>
    				<?php foreach ($keyArray as $akey => $aval) : ?>
    					<?php if($aval == 'created_at') {
                            $ij_count++;
                            if($ij_count == 1){ ?>
                                <td><?=(isset($krow->$aval) && $krow->$aval != '' ? date('Y-m-d',strtotime($krow->$aval)) : '');?></td>
                            <?php }else{ ?>
                                <td><?=(isset($krow->$aval) && $krow->$aval != '' ? date('H:i:s',strtotime($krow->$aval)) : '');?></td>
                            <?php } ?>
                        <?php }else{ ?>
                            <td><?=(isset($krow->$aval) && $krow->$aval != '' ? $krow->$aval : '');?></td>
                        <?php }?>
    				<?php endforeach; ?>
    			<?php endif; ?>
    			</tr>
    		<?php endforeach; ?>
    	<?php endif; ?>
    </tbody>
</table>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}  //'excel'
        ],
        "oLanguage": {
            "sEmptyTable": "No Tags Found"
        }
    });
</script>