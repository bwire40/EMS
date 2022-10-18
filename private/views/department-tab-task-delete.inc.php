
		<div class="card-group justify-content-center">
 		<?php if(isset($task_row) && is_object($task_row)):?>


			 <form method="post">
			 	<h3>Are you sure you want to delete this task permanently??!!</h3>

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
			
				<label>task Name:</label>
			 	<input readonly class="form-control" value="<?=get_var('task',$task_row->task)?>" type="text" name="task" placeholder="Text Title"><br>
			 	
			 	<label>task Description:</label>
			 	<textarea readonly name="description" class="form-control" placeholder="Add a description for this task"><?=get_var('description',$task_row->description)?></textarea>
			 	
			 	<br>
			  
			 	<input class="btn btn-danger float-end" type="submit" value="Delete">

			 	<a href="<?=ROOT?>/single_department/<?=$row->department_id?>?tab=tasks">
			 		<input class="btn btn-success" type="button" value="Back">
			 	</a>
			 </form>

			<?php else:?>
				Sorry, that task was not found!<br><br><br>

				<a href="<?=ROOT?>/single_department/<?=$row->department_id?>?tab=tasks">
			 		<input class="btn btn-success" type="button" value="Back">
			 	</a>
			<?php endif;?>
		</div>