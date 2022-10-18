<?php

/**
 * make task pdf controller
 */
class Make_task_pdf extends Controller
{
	
	function index($id = '',$user_id = '')
	{
  
		$errors = array();
 
		$tasks = new Tasks_model();
		$row = $tasks->first('task_id',$id);
		
		$answers = new Answers_model();
		$query = "select instruction_id,answer,task_mark from answers where user_id = :user_id && task_id = :task_id ";
		$saved_answers = $answers->query($query,[
			'user_id' => $user_id,
			'task_id' => $id,
		]);

		$crumbs[] = ['Dashboard',''];
		$crumbs[] = ['tasks','tasks'];

		if($row){
			$crumbs[] = [$row->task,''];
 
		}

		$page_tab = 'view';
		$db = new database();
  
		$limit = 3000;
		$pager = new Pager($limit);
		$offset = $pager->offset;

		$results = false;
		$instruction = new Instructions_model();
		$instructions = $instruction->where('task_id',$id,'asc',$limit,$offset);
		$all_instructions = $instruction->query('select * from tasks_instructions where task_id = :task_id',['task_id'=>$id]);
		
		$total_instructions = is_array($all_instructions) ? count($all_instructions) : 0;

	 
		$data['taken_task_row'] 	= $tasks->get_taken_task($id,$user_id);

		//set submitted variable
		$data['submitted'] = false;
		if(isset($data['taken_task_row']->submitted) && $data['taken_task_row']->submitted == 1)
		{
			$data['submitted'] = true;
		}

		//set marked variable
		$data['marked'] = false;
		if(isset($data['taken_task_row']->marked) && $data['taken_task_row']->marked == 1)
		{
			$data['marked'] = true;
		}

		//get employee information
		if($data['taken_task_row']){
			
			$user = new User();
			$data['employee_row'] = $user->first('user_id',$data['taken_task_row']->user_id);
		}

		extract($data);

		?>

			<?php if($row && $taken_task_row && $taken_task_row->submitted):?>
				
				<style>
					table {
						width:100%;
						background-color:rgba(255,255,255,0.8);
						color:#0f54c4;
						font-family: roboto;
					}

					table, th, td {
						border: 1px solid #999;
						border-collapse: collapse;
					}

					th, td {
						padding: 5px;
					}

					td a{

						text-decoration:none;
						color:#000;
					}

					th {

						color:#d1d1d1;
						background-color:#434a54;

					}
				</style>
				<br>
				<div style="font-family: roboto;font-size: 18px;max-width: 1000px;margin: auto;">
					<table>
						<tr>
						 	<td colspan="4" style="font-size:20px;text-align: center;">task: <?=esc(ucwords($row->task))?></td>
						</tr>
						<tr>
						 	<th>Class: </th><td><?=$row->class->class?></td>
						 	<th>employee: </th><td><?=$employee_row->firstname?> <?=$employee_row->lastname?></td>
					 	</tr>
						<tr>
							<th>Created by:</th><td><?=esc($row->user->firstname)?> <?=esc($row->user->lastname)?></td>
							<th>Date Created:</th><td><?=get_date($row->date)?></td>
						</tr>
						<tr>
							<?php $active = $row->disabled ? "No":"Yes";?>
							<td style="text-align: center;" colspan="4"><b>task Description:</b><br><?=esc($row->description)?></td>
						</tr>
					</table>

					<br>

						<?php $percentage = get_answer_percentage($row->task_id,$user_id)?>
						<?php $marked_percentage = get_mark_percentage($row->task_id,$user_id)?>

						<div class="container-fluid text-center">
							<span><?=$percentage?>% taken | <?=$marked_percentage?>% Marked</span>
 						</div>

						<?php if($marked):?>
						<center>
							<?php $score_percentage = get_score_percentage($row->task_id,$user_id)?>
							<small style="font-size:20px">task Score:<br></small> <div style="font-size: 60px;margin-top: -10px;"><?=$score_percentage?>%</div>
						</center>
						<?php endif;?>

						<nav class="navbar">
							<center>
 								<p><b>Total instructions:</b> <?=$total_instructions?></p>
							</center>
						 
						</nav>

						<hr>

						<?php if(isset($instructions) && is_array($instructions)):?>


							<?php $num = $pager->offset;; ?>
							<?php foreach($instructions as $instruction): $num++?>

							    	<?php  

							    		$myanswer = get_answer($saved_answers,$instruction->id);
							    		$mymark = get_answer_mark($saved_answers,$instruction->id);
							    	?>
						 
								<div>
								  <div>
								    <span>instruction #<?=$num?></span>
								  </div>
								  
								  <div>
								    <h5><?=esc($instruction->instruction)?></h5>

								    <?php if(file_exists($instruction->image)):?>
								    	<img src="<?=ROOT . '/'.$instruction->image?>" style="width:50%">
								  	<?php endif;?>

								    <p><?=esc($instruction->comment)?></p>
									  <?php
									  	$type = '';
									  ?>

									  <div style="background-color: #eee;padding: 10px;">

								    	<?php if($instruction->instruction_type == 'objective'):
								    		$type = '?type=objective';
								    	?>
								    	
								    	<?php endif;?>

								    	<?php if($instruction->instruction_type == 'multiple'):
								    		$type = '?type=multiple';
								    	?>

								 
								  				Teacher's mark:
								  				
							    				<div style="font-size: 20px;float:right;">
							    					<?=($mymark == 1) ? 'Correct':'Wrong'?>
							    				</div>

								    	<?php endif;?>

								    <?php if($instruction->instruction_type != 'multiple'):?>
						  				<div>employee's answer: <?=$myanswer?></div>
						  				
						  				Teacher's mark:
						  				
										<div style="font-size: 20px;float:right;">
											<?=($mymark == 1) ? 'Correct':'Wrong'?>
										</div>

						  			<?php endif;?>
								  </div>
								  </div>
								 
								</div><hr>
							<?php endforeach;?>

							
						<?php endif;?>

		 		</div>

			<?php endif;?>

		<?php 
	}
}
