<thead>
	<!-- <tr>
	<th colspan="<?=count($months) + 5?>">
		<p>Instructions:</p>
		<p><strong>GRI 301-1</strong></p>
		<p>1. Total weight (in Metric Tonnes, MT) that are used to produce and package the organization’s primary products and services during the reporting period, by:</p>
		<ol type="I"> 
			<li>Non-renewable materials used</li>
			<li>Renewable materials used</li>
		</ol>
		<p><strong>GRI 301-2</strong></p>
		<p>1. Percentage of recycled input materials used to manufacture the organization’s primary products and services</p>
		<p><strong>GRI 301-3</strong></p>
		<p>1. Percentage of reclaimed products and their packaging materials for each product category</p>
		<p><strong>BRSR Principle 2</strong></p>
		<p>Essential Indicator: Materials used, recycled or reused</p>
		<p>Leadership Indicator: Reclaimed products and their packaging materials reused, recycled and safely disposed</p>
	
	</th>
	</tr> -->
	<tr>
		<th>Questions</th>
		<?php foreach($months as $mkey => $month):?>
			<th><?=$month;?></th>
		<?php endforeach;?>
		<th>Aggregate</th>
		<th>Info1</th>
		<th>Info2</th>
		<th>Info3</th>
	</tr>
</thead>
<tbody>

	<?php $aggregateAry = []; ?>
	<?php foreach($scnQuestions as $skey => $section):?>
		<tr>
			<td class="section-bg"><?=$section->fvf_section_name;?></td>
			<?php for ($i = 0; $i < count($months)+1; $i++): ?>
                <td class="section-bg"></td>
            <?php endfor; ?>
			<td class="section-bg"></td>
			<td class="section-bg"></td>
			<td class="section-bg"></td>
		</tr>
		<?php 
			foreach($section->questions as $key => $question):
				$answerArray = [];
		?>
		<tr>
			<td class="question-bg <?=$question->is_hide_question ?'question-hide-bg' : '';?>"><?=$question->fvf_main_field_name;?>-<?=$question->fvf_main_field_id;?></td>
			<?php
				foreach($months as $mkey => $month):
					$month_f = date('m-Y',strtotime($month));
					$answerData = array_reduce($answers, function ($carry, $item) use ($month_f,$question,$selected_area_id) {
						if($selected_area_id){
	                    	if ($item->fy_year == $month_f && ($selected_area_id && $item->area_id == $selected_area_id) && $item->fvf_main_field_id == $question->fvf_main_field_id) { return $item; }
						}else{
							if ($item->fy_year == $month_f && $item->fvf_main_field_id == $question->fvf_main_field_id) { return $item; }
						}
	                    return $carry;
	                }, null);

	                $answer_value = isset($answerData->answer) && $answerData->answer !=='' ? $answerData->answer : '';

	                //Store all answers based on question and month
	                $answerArray[$question->fvf_main_field_id][] = $answer_value;
			?>
				<th><?=$answer_value !=='' ? ($key == 0 && $skey == 0 ? round($answer_value) :   number_format($answer_value,2,'.','')) : '-';?></th>
			<?php endforeach;?>

			<td>
				<?php
					$aggreate_ans = "";
					$thisAnswerAr = $answerArray[$question->fvf_main_field_id];
					$answerSum = is_array($thisAnswerAr) ? array_sum($thisAnswerAr) : [];
					if($key == 0 && $skey == 0):
						$aggreate_ans  = $answerSum / count(array_filter($thisAnswerAr));
					else:
						$sumQuestions = [111184,111196,111202,111224,111226,111225,111228,111230,111229,120441,120455,120469];
						if($question->is_hide_question == 0 || in_array($question->fvf_main_field_id,$sumQuestions)):
							$aggreate_ans = $answerSum;
						else:
							$aggregateAryN = $aggregateAry;
							$aggreate_ans = $this->Form_esg_model->findCustomAggregate($aggregateAryN,$question);
						endif;
					endif;
	                $aggregateAry[$question->fvf_main_field_id] = $aggreate_ans;
				?>
				<?=($key == 0 && $skey == 0) ? round($aggreate_ans) : number_format($aggreate_ans,2,'.','');?>
			</td>
			<td><?=$question->fvf_main_field_info;?></td>
			<td><?=$question->fvf_main_field_info2;?></td>
			<td><?=$question->fvf_main_field_info3;?></td>		
		</tr>
		<?php endforeach;?>
	<?php endforeach;?>
</tbody>

