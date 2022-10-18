<div class="card-group justify-content-center">

<div class="table-responsive container-fluid p-0" >
	<table class="table table-striped table-hover">
		<tr><th></th><th>task Name</th><th>Employee</th><th>Date Submitted</th>
			<th>Taken</th>
			<th>Marked</th>
			<th></th>
		</tr>
		<?php if(isset($task_rows) && $task_rows):?>
			 
			<?php foreach ($task_rows as $task_row):?>
			 
			 <tr>
			 	<td>
			 		<?php if(Auth::access('supervisor')):?>
			 		<a href="<?=ROOT?>/mark_task/<?=$task_row->task_id?>/<?=$task_row->user->user_id?>">
			 			<button class="btn btn-sm btn-primary">Mark this task <i class="fa fa-chevron-right"></i></button>
			 		</a>
			 		<?php endif;?>
			 	</td>
			 	<td><?=$task_row->task_details->task?></td>
			 	<td><?=$task_row->user->firstname?> <?=$task_row->user->lastname?></td>
			 	<td><?=get_date($task_row->submitted_date)?></td>

			 	<td>
			 		<?php 
			 			$percentage = get_answer_percentage($task_row->task_id,$task_row->user_id);
			 		?>
 					<?=$percentage?>%
			 	</td>
			 	<td>
			 		<?php $marked_percentage = get_mark_percentage($task_row->task_id,$task_row->user_id)?>
			 		<?=$marked_percentage?>%
			 	</td>
				<td>
			 		<?php if(can_take_task($task_row->task_id)):?>
			 		<a href="<?=ROOT?>/take_task/<?=$task_row->task_id?>">
			 		 <button class="btn btn-sm btn-primary">Take this task</button>
			 		</a>
			 		<?php endif;?>

			 	</td>

			 </tr>

 			<?php endforeach;?>
			<?php else:?>
				<tr><td colspan="6"><center>No tasks were found at this time</center></td></tr>
			<?php endif;?>

	</table>
</div>
</div>