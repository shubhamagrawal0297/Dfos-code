<thead>
	<tr>
		<th>Questions</th>
		<?php foreach($months as $mkey => $month):?>
			<th><?=$month;?></th>
		<?php endforeach;?>
		<th>Info1</th>
		<th>Info2</th>
		<th>Info3</th>
	</tr>
</thead>
<tbody>
	<?php foreach($scnQuestions as $section):?>
		<tr>
			<td class="section-bg"><?=$section->fvf_section_name;?></td>
			<?php for ($i = 0; $i < count($months); $i++): ?>
                <td></td>
            <?php endfor; ?>
			<td></td>
			<td></td>
			<td></td>
		</tr>
		<?php 
			foreach($section->questions as $key => $question):
				$answerArray = [];
		?>
		<tr>
			<td class="question-bg <?=$question->is_hide_question ?'question-hide-bg' : '';?>"><?=$question->fvf_main_field_name;?></td>
			<?php
				foreach($months as $mkey => $month):

					$answersNew = $answers[$month];

					$year_months = $this->Form_esg_model->getMonths($month);
					
					foreach($year_months as $yearmonth):
						$month_f = date('m-Y',strtotime($yearmonth));
						$answerData = array_reduce($answersNew, function ($carry, $item) use ($month_f,$question,$selected_area_id) {
							if($selected_area_id){
		                    	if ($item->fy_year == $month_f && ($selected_area_id && $item->area_id == $selected_area_id) && $item->fvf_main_field_id == $question->fvf_main_field_id) { return $item; }
							}else{
								if ($item->fy_year == $month_f && $item->fvf_main_field_id == $question->fvf_main_field_id) { return $item; }
							}
		                    return $carry;
		                }, null);

		                $answer_value = isset($answerData->answer) && $answerData->answer !=='' ? $answerData->answer : '';
		                $answerArray[$month][$question->fvf_main_field_id][] = $answer_value;
					endforeach;

					$aggreate_ans = "";
					$thisAnswerAr = $answerArray[$month][$question->fvf_main_field_id];
					$answerSum = is_array($thisAnswerAr) ? array_sum($thisAnswerAr) : [];
					if($key == 0 && $skey == 0):
						$aggreate_ans  = $answerSum > 0 ? $answerSum / count(array_filter($thisAnswerAr)) : "";
					else:
						$sumQuestions = [111184,111196,111202,111224,111226,111225,111228,111230,111229,120441,120455,120469];
						if($question->is_hide_question == 0 || in_array($question->fvf_main_field_id,$sumQuestions)):
							$aggreate_ans = $answerSum;
						else:
							$aggregateAryN = $aggregateAry[$month];
							$aggreate_ans = $this->Form_esg_model->findCustomAggregate($aggregateAryN,$question);
						endif;
					endif;
	                $aggregateAry[$month][$question->fvf_main_field_id] = $aggreate_ans;
			?>
				<th><?=($key == 0 && $skey == 0) ? round($aggreate_ans) : number_format($aggreate_ans,2,'.','');?></th>
			<?php endforeach;?>
			<td><?=$question->fvf_main_field_info;?></td>
			<td><?=$question->fvf_main_field_info2;?></td>
			<td><?=$question->fvf_main_field_info3;?></td>		
		</tr>
		<?php endforeach;?>
	<?php endforeach;?>
</tbody>