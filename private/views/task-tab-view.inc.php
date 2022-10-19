
<style>
	.dropdown:hover .dropdown-menu {
    display: block;
 }
</style><!-- Loader starts-->

<div class="loader-wrapper">
	<div class="theme-loader"></div>
</div>
<!-- Loader ends-->
<?php if($row->disabled):?>
	<nav class="navbar">
		<center>
			<h5>Task instructions</h5>
			<p><b>Total instructions:</b> <?=$total_instructions?></p>
		</center>
	<div class="dropdown btn-group">
	  <button type="button" class="btn btn-warning dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
	    <i class="fa fa-bars"></i>Add
	  </button>
	  <ul class="dropdown-menu rounded dropdown-menu-end">
	    <li><a class="dropdown-item" href="<?=ROOT?>/single_task/addinstruction/<?=$row->task_id?>?type=multiple">
	    	Add Multiple choice instruction</a>
		</li>
	    <li><a class="dropdown-item" href="<?=ROOT?>/single_task/addinstruction/<?=$row->task_id?>?type=objective">
	    	Add Objective instruction</a>
		</li>
	    <li><hr class="dropdown-divider"></li>
	    <li><a class="dropdown-item" href="<?=ROOT?>/single_task/addinstruction/<?=$row->task_id?>?type=subjective">
	    	Add Subjective instruction</a>
		</li>
	  </ul>
	</div>
	</nav>
<hr>
<?php endif;?>


<?php if(isset($instructions) && is_array($instructions)):?>
	<?php $num = ($total_instructions + 1)?>
	<?php foreach($instructions as $instruction): $num--?>
		<div class="card mb-4 shadow">
		  <div class="card-header">
		    <span  class="bg-primary p-1 text-white rounded">Instruction #<?=$num?></span> <span class="badge bg-primary float-end p-2"><?=date("F jS, Y H:i:s a",strtotime($instruction->date))?></span>
		  </div>
		  <div class="card-body">
		    <h5 class="card-title"><?=esc($instruction->instruction)?></h5>

		    <?php if(file_exists($instruction->image)):?>
		    	<img src="<?=ROOT . '/'.$instruction->image?>" style="width:50%">
		  	<?php endif;?>

		    <p class="card-text"><?=esc($instruction->comment)?></p>
			  <?php
			  	$type = '';
			  ?>

		    	<?php if($instruction->instruction_type == 'objective'):
		    		$type = '?type=objective';
		    	?>
		    	<p class="card-text"><b>Answer:</b> <?=esc($instruction->correct_answer)?></p>
		    	<?php endif;?>

		    	<?php if($instruction->instruction_type == 'multiple'):
		    		$type = '?type=multiple';
		    	?>

		    		<div class="card" style="width: 18rem;">
						  <div class="card-header">
						    Multiple choice
						  </div>
						  <ul class="list-group list-group-flush">

						  	<?php $choices = json_decode($instruction->choices);?>
						  	<?php foreach($choices as $letter => $answer):?>
						    	<li class="list-group-item"><?=$letter?>: <?=$answer?> 

						    	<?php if(trim($letter) == trim($instruction->correct_answer)):?>
						    		<i class="fa fa-check float-end"></i>
						    	<?php endif;?>

						    </li>
						    <?php endforeach;?>

 						  </ul>
						</div>
						<br>
		    	<p class="card-text"><b>Answer:</b> <?=esc($instruction->correct_answer)?></p>
		    	<?php endif;?>

		    	

		    <p class="card-text float-end">

		    	<?php if($row->editable):?>

		    	<a href="<?=ROOT?>/single_task/editinstruction/<?=$row->task_id?>/<?=$instruction->id?><?=$type?>">
		    		<button class="btn btn-info text-white pe-1"><i class="fa fa-edit"></i></button>
		    	</a>
		    	<a href="<?=ROOT?>/single_task/deleteinstruction/<?=$row->task_id?>/<?=$instruction->id?><?=$type?>">
		    		<button class="btn btn-danger text-white pe-1"><i class="fa fa-trash-alt"></i></button>
		    	</a>
		    	<?php endif;?>

		    </p>
		  </div>
		 
		</div>
	<?php endforeach;?>
<?php endif;?>

