
		<div class="card-group justify-content-center">
 		<?php if(isset($task_row) && is_object($task_row)):?>


			 <form method="post">
			 	<h3>Edit A task</h3>

			 	<?php if(count($errors) > 0):?>
				<div class="alert alert-warning alert-dismissible fade show p-1" role="alert">
				  <strong>Errors:</strong>
				   <?php foreach($errors as $error):?>
				  	<br><?=$error?>
				  <?php endforeach;?>
				  <span  type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
				    <span aria-hidden="true">&times;</span>
				  </span>
				</div>
				<?php endif;?>
			
			 	<input autofocus class="form-control" value="<?=get_var('task',$task_row->task)?>" type="text" name="task" placeholder="Text Title"><br>
			 	<textarea name="description" class="form-control" placeholder="Add a description for this task"><?=get_var('description',$task_row->description)?></textarea>
			 	
			 	<?php  

			 		$disabled = get_var('disabled',$task_row->disabled);
			 		$active_checked = $disabled ? "":"checked";
			 		$disabled_checked = $disabled ? "checked":"";
			 	?>

			 	<input type="radio" name="disabled" value="0"  <?=$active_checked?> > Active | 
			 	<input type="radio" name="disabled" value="1"  <?=$disabled_checked?> > Disabled <br><br>

			 	<input class="btn btn-primary float-end" type="submit" value="Save">

			 	<a href="<?=ROOT?>/single_department/<?=$row->department_id?>?tab=tasks">
			 		<input class="btn btn-danger" type="button" value="Back">
			 	</a>
			 </form>

			<?php else:?>
				Sorry, that task was not found!<br><br><br>

				<a href="<?=ROOT?>/single_department/<?=$row->department_id?>?tab=tasks">
			 		<input class="btn btn-danger" type="button" value="Back">
			 	</a>
			<?php endif;?>
		</div>