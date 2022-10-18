<!-- Loader starts-->
<div class="loader-wrapper">
	<div class="theme-loader"></div>
</div>
<!-- Loader ends-->
<?php $percentage = get_answer_percentage($row->task_id,$user_id)?>
<?php $marked_percentage = get_mark_percentage($row->task_id,$user_id)?>

<div class="container-fluid text-center">
	<div class="text-danger"><?=$percentage?>% taken</div>
	<div class="bg-primary" style="width: <?=$percentage?>%;height: 5px;"></div>

	<div class="text-danger"><?=$marked_percentage?>% Marked</div>
	<div class="bg-primary" style="width: <?=$marked_percentage?>%;height: 5px;"></div>
	
	<?php if($taken_task_row):?>
		<?php if($taken_task_row->submitted && !$marked):?>
			<div class="text-success">This task has been submitted</div>
			<a onclick="unsubmit_task(event)" href="<?=ROOT?>/mark_task/<?=$row->task_id?>/<?=$taken_task_row->user_id?>/?unsubmit=true">
				<button class="btn mx-1 btn-danger float-end">unSubmit task</button>
			</a>
			<a onclick="set_task_as_marked(event)" href="<?=ROOT?>/mark_task/<?=$row->task_id?>/<?=$taken_task_row->user_id?>/?set_marked=true">
				<button class="btn mx-1 btn-secondary float-end">Set task as Marked</button>
			</a>
			
			<a onclick="auto_mark(event)" href="<?=ROOT?>/mark_task/<?=$row->task_id?>/<?=$taken_task_row->user_id?>/?auto_mark=true">
				<button class="btn mx-1 btn-warning float-end">Auto mark</button>
			</a>
			

		<?php endif;?>

	<?php endif;?>

</div>

<?php if($marked):?>
<center>
	<?php $score_percentage = get_score_percentage($row->task_id,$user_id)?>
	<small style="font-size:20px">task Score:<br></small> <div style="font-size: 60px;margin-top: -20px;"><?=$score_percentage?>%</div>
</center>
<?php endif;?>

<nav class="navbar">
	<center>
		<h5>task instructions</h5>
		<p><b>Total instructions:</b> <?=$total_instructions?></p>
	</center>
 
</nav>

<hr>

<?php if(isset($instructions) && is_array($instructions)):?>

<form method="post">

	<?php $num = $pager->offset;; ?>
	<?php foreach($instructions as $instruction): $num++?>

	    	<?php  

	    		$myanswer = get_answer($saved_answers,$instruction->id);
	    		$mymark = get_answer_mark($saved_answers,$instruction->id);
	    	?>
 
		<div class="card mb-4 ">
		  <div class="card-header">
		    <span  class="bg-primary p-1 text-white rounded">instruction #<?=$num?></span> <span class="badge bg-primary float-end p-2"><?=date("F jS, Y H:i:s a",strtotime($instruction->date))?></span>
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
		    	
		    	<?php endif;?>

		    	<?php if($instruction->instruction_type == 'multiple'):
		    		$type = '?type=multiple';
		    	?>

		    		<div class="card" style="width: 18rem;">
						  <div class="card-header">
						    Select your answer
						  </div>
						  <ul class="list-group list-group-flush">

						  	<?php $choices = json_decode($instruction->choices);?>
						  	<?php foreach($choices as $letter => $answer):?>
						    	<li class="list-group-item"><?=$letter?>: <?=$answer?> 

							    	<?php if($myanswer == $letter):?>
							    		<i class="fa fa-check float-end"></i>
							    	<?php endif;?>
						    </li>
						    <?php endforeach;?>

 						  </ul>
						</div>

						<hr>
		  				Supervisor's mark:
		  				<?php if(!$marked):?>
			  				<div class="form-check">
							  <input <?=($mymark == 1) ? ' checked ':''?>  class="form-check-input" type="radio" name="<?=$instruction->id?>" value="1" id="flexRadioDefaultcorrect<?=$num?>">
							  <label class="form-check-label" for="flexRadioDefaultcorrect<?=$num?>">
							    Correct
							  </label>
							</div>
							<div class="form-check">
							  <input <?=($mymark == 2) ? ' checked ':''?>  class="form-check-input" type="radio" name="<?=$instruction->id?>" value="2" id="flexRadioDefaultwrong<?=$num?>">
							  <label class="form-check-label" for="flexRadioDefaultwrong<?=$num?>">
							    Wrong
							  </label>
							</div>
		    			<?php else:?>
		    				<div style="font-size: 45px;">
		    					<?=($mymark == 1) ? '<i class="fa fa-check float-end"></i>':'<i class="fa fa-times float-end"></i>'?>
		    				</div>
		    			<?php endif;?>

		    	<?php endif;?>

		    <?php if($instruction->instruction_type != 'multiple'):?>
  				<div>Answer: <?=$myanswer?></div>
  				<hr>
  				Supervisor's mark:
  				<?php if(!$marked):?>
	  				<div class="form-check">
					  <input <?=($mymark == 1) ? ' checked ':''?> class="form-check-input" type="radio" name="<?=$instruction->id?>" value="1" id="flexRadioDefaultcorrect<?=$num?>">
					  <label class="form-check-label" for="flexRadioDefaultcorrect<?=$num?>">
					    Correct
					  </label>
					</div>
					<div class="form-check">
					  <input <?=($mymark == 2) ? ' checked ':''?> class="form-check-input" type="radio" name="<?=$instruction->id?>" value="2" id="flexRadioDefaultwrong<?=$num?>">
					  <label class="form-check-label" for="flexRadioDefaultwrong<?=$num?>">
					    Wrong
					  </label>
					</div>
				<?php else:?>
	    				<div style="font-size: 45px;">
	    					<?=($mymark == 1) ? '<i class="fa fa-check float-end"></i>':'<i class="fa fa-times float-end"></i>'?>
	    				</div>
  				<?php endif;?>

  			<?php endif;?>
		  </div>
		 
		</div>
	<?php endforeach;?>

	<?php if(!$marked):?>
		<center>
			<small>Click save marks before moving to another page to save</small><br>
			<button class="btn btn-primary">Save Marks</button>
		</center>
		</form>
	<?php endif;?>
<?php endif;?>

<?php $pager->display()?>

<script>
	
	function unsubmit_task(e)
	{

		if(!confirm("Are you sure you want to remove this task from the submission list!?")){
			e.preventDefault();
			return;
		}
 
	}


	function auto_mark(e)
	{
		if(!confirm("This action may override any custom marks you have saved. Are you sure you want to auto mark this task?!")){
			e.preventDefault();
			return;
		}
	}

	function set_task_as_marked(e)
	{
		var percent = <?=$marked_percentage?>;

		if(percent < 100){
			e.preventDefault();
			alert("You have only marked "+percent+"% of the instructions. You can only set a task as marked after marking all instructions");
			return;
		}
		if(!confirm("You wont be able to mark instructions after this action. continue?!")){
			e.preventDefault();
			return;
		}
	}

</script>

