	<nav class="navbar navbar-light bg-light">
	  <form class="form-inline">
	    <div class="input-group">
	      <div class="input-group-prepend">
	        <span class="input-group-text" id="basic-addon1"><i class="fa fa-search"></i>&nbsp</span>
	      </div>
	      <input type="text" class="form-control" placeholder="Search" aria-label="Search" aria-describedby="basic-addon1">
	    </div>
	  </form>
			<a href="<?=ROOT?>/single_department/taskadd/<?=$row->department_id?>?tab=task-add">
				<button class="btn btn-sm btn-primary"><i class="fa fa-plus"></i>Add task</button>
			</a> 
	</nav>

		<table class="table table-striped table-hover">
		<tr><th></th><th>task Name</th><th>Created by</th><th>Active</th><th>Taken</th><th>Date</th>
			<th>
				
			</th>
		</tr>
		<?php if(isset($tasks) && $tasks):?>
			 
			<?php foreach ($tasks as $row):?>
			 
			 <tr>
			 	<td>
			 		<a href="<?=ROOT?>/single_task/<?=$row->task_id?>">
			 			<button class="btn btn-sm btn-primary"><i class="fa fa-chevron-right"></i></button>
			 		</a>
			 	</td>
			 	<?php $active = $row->disabled ? "No":"Yes";?>
			 	<td><?=$row->task?></td>
			 	<td><?=$row->user->firstname?> <?=$row->user->lastname?></td>
			 	<td><?=$active?></td>
			 	<td><?=has_taken_task($row->task_id)?></td>
			 	<td><?=get_date($row->date)?></td>

			 	<td>
			 		<?php if(Auth::access('supervisor')):?>
				 		<a href="<?=ROOT?>/single_department/taskedit/<?=$row->department_id?>/<?=$row->task_id?>?tab=tasks">
				 			<button class="btn-sm btn btn-info text-white"><i class="fa fa-edit"></i></button>
				 		</a>

				 		<a href="<?=ROOT?>/single_department/taskdelete/<?=$row->department_id?>/<?=$row->task_id?>?tab=tasks">
				 			<button class="btn-sm btn btn-danger"><i class="fa fa-trash-alt"></i></button>
				 		</a>
				 	<?php endif;?>
			 	</td>

			 </tr>

 			<?php endforeach;?>
			<?php else:?>
				<tr><td colspan="6"><center>No tasks were found at this time</center></td></tr>
			<?php endif;?>

	</table>
