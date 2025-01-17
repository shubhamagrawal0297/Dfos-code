<?php foreach($scnQuestions as $section):?>
	<tr>
		<td colspan="<?=count($months);?>">Section</td>
	</tr>
	<?php foreach($section->questions as $key => $question):?>
	<tr>
		<td></td>
		<?php foreach($months as $mkey => $month):?>
			<th><?=$month;?></th>
		<?php endforeach;?>
	</tr>
	<?php endforeach;?>
<?php endforeach;?>