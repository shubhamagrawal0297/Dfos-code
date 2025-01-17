<tr style="background:#111C31;color: white;">
	<?php foreach($rpt_clms as $section):?>
		<?php foreach($section->questions as $question):?>
			<th class="<?=$question->is_static_clm ? 'yellowbg' : '';?>"><?=$question->question_name;?></th>
		<?php endforeach;?>
	<?php endforeach;?>
</tr>
<?php
	foreach($audits as $audit_ar):
?>
	<tr>
		<?php foreach($audit_ar as $audit):?>
			<td><?=$audit->answer;?></td>
		<?php endforeach;?>
	</tr>
<?php
	endforeach;
?>