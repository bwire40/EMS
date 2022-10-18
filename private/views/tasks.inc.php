<div class="card-group justify-content-center">

<div class="table-responsive container-fluid p-0" >
	<table class="table table-striped table-hover">
		<tr><th></th><th>task Name</th><th>Created by</th><th>Active</th><th>Date</th>
			<th>Taken</th>
			<th></th>
		</tr>
		<?php if(isset($task_rows) && $task_rows):?>
		
			<?php foreach ($task_rows as $task_row):?>
			 
			 <tr style="<?=(in_array($task_row->task_id, $unsubmitted)) ? 'background-color:#eebebe':''?>" >
			 	<td>
			 		<?php if(Auth::access('supervisor')):?>
			 		<a href="<?=ROOT?>/single_task/<?=$task_row->task_id?>">
			 			<button class="btn btn-sm btn-primary"><i class="fa fa-chevron-right"></i></button>
			 		</a>
			 		<?php endif;?>
			 	</td>
			 	<?php $active = $task_row->disabled ? "No":"Yes";?>
			 	<td><?=$task_row->task?></td><td><?=$task_row->user->firstname?> <?=$task_row->user->lastname?></td><td><?=$active?></td><td><?=get_date($task_row->date)?></td>

			 	<td>
			 		<?php 
			 			$myid = get_class($this) == "Profile" ? $row->user_id : Auth::getUser_id();
			 			$percentage = get_answer_percentage($task_row->task_id,$myid);
			 		?>
 					<?=$percentage?>%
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
				<tr><td colspan="10"><center>No tasks were found at this time</center></td></tr>
			<?php endif;?>

	</table>
</div>
</div>