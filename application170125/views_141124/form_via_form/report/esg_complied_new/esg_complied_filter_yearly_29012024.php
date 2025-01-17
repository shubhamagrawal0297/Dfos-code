<thead>
	<tr>
		<th>Questions</th>
		<?php foreach($months as $mkey => $month):?>
			<th><?=$month;?></th>
		<?php endforeach;?>
	</tr>
</thead>
<tbody>
	<?php foreach($scnQuestions as $section):?>
		<tr>
			<td class="section-bg"><?=$section->fvf_section_name;?></td>
			<?php for ($i = 0; $i < count($months); $i++): ?>
                <td></td>
            <?php endfor; ?>
		</tr>
		<?php foreach($section->questions as $key => $question):?>
		<tr>
			<td class="question-bg <?=$question->is_hide_question ?'question-hide-bg' : '';?>"><?=$question->fvf_main_field_name;?></td>
			<?php
				foreach($months as $mkey => $month):
					// Find the answer data for the current question and month
					$answerData = array_reduce($answers, function ($carry, $item) use ($month,$question,$selected_area_id) {
						if($selected_area_id){
	                    	if ($item->fy_year == $month && ($selected_area_id && $item->area_id == $selected_area_id) && $item->fvf_main_field_id == $question->fvf_main_field_id) { return $item; }
						}else{
							if ($item->fy_year == $month && $item->fvf_main_field_id == $question->fvf_main_field_id) { return $item; }
						}
	                    return $carry;
	                }, null);

	                $answer_value = isset($answerData->answer) && $answerData->answer !=='' ? $answerData->answer : '';
			?>
				<th><?=$answer_value !=='' ? number_format($answer_value,2,'.','') : '-';?></th>
			<?php endforeach;?>
		</tr>
		<?php endforeach;?>
	<?php endforeach;?>
</tbody>