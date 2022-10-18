<div class="card-group justify-content-center">

<div class="table-responsive container-fluid p-0" >
	<table class="table table-striped table-hover">
		<tr><th></th><th>task Name</th><th>employee</th><th>Date Submitted</th><th>Marked by</th><th>Date Marked</th>
			<th>taken</th>
			<th>Score</th>
			<th></th>
		</tr>
		<?php if(isset($task_rows) && $task_rows):?>
			 
			<?php foreach ($task_rows as $task_row):?>
			 
			 <tr>
			 	<td>
			 	
			 	</td>
			 	<td><?=$task_row->task_details->task?></td>
			 	<td><?=$task_row->user->firstname?> <?=$task_row->user->lastname?></td>
			 	<td><?=get_date($task_row->submitted_date)?></td>

			 	<td>

			 		<?php
			 			$user = new User();
			 			$my_marker = $user->first('user_id',$task_row->marked_by);
			 			if($my_marker){
			 				echo $my_marker->firstname . ' ' . $my_marker->lastname;
			 			}
			 		?>
			 		
			 	</td>
			 	<td><?=get_date($task_row->marked_date)?></td>

			 	<td>
			 		<?php
			 			$percentage = get_answer_percentage($task_row->task_id,$task_row->user_id);
			 		?>
 					<?=$percentage?>%
			 	</td>
			 	<td>
			 		<?= get_score_percentage($task_row->task_details->task_id,$task_row->user->user_id)?>%
			 	</td>
				<td>
			  
			 		<a href="<?=ROOT?>/marked_single/<?=$task_row->task_id?>/<?=$task_row->user->user_id?>">
			 			<button class="btn btn-sm btn-primary">View <i class="fa fa-chevron-right"></i></button>
			 		</a>

			 	</td>

			 </tr>

 			<?php endforeach;?>
			<?php else:?>
				<tr><td colspan="10"><center>No tasks were found at this time</center></td></tr>
			<?php endif;?>

	</table>
</div>
</div>