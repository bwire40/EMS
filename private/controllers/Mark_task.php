<?php

/**
 * make task controller
 */
class Mark_task extends Controller
{
	
	public function index($id = '',$user_id = '')
	{
		// code...
		$errors = array();
		if(!Auth::access('supervisor'))
		{
			$this->redirect('access_denied');
		}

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

			if(!$row->disabled){

				$query = "update tasks set editable = 0 where id = :id limit 1";
				$tasks->query($query,['id'=>$row->id]);
			}

		}

		$page_tab = 'view';
		$db = new database();

		//if something was posted
		if(count($_POST) > 0)
		{

			foreach ($_POST as $key => $value) {
				// code...
				if(is_numeric($key)){

					//save
					$arr['user_id'] = $user_id;
			        $arr['instruction_id'] = $key;
			        $arr['task_id'] = $id;
			        $arr['task_mark'] = trim($value);
					
					//check if answer already exists
					$query = "select id from answers where user_id = :user_id && task_id = :task_id && instruction_id = :instruction_id limit 1";
					$check = $answers->query($query,[
						'user_id' => $arr['user_id'],
						'task_id' => $arr['task_id'],
						'instruction_id' => $arr['instruction_id'],
					]);

					if($check)
					{
					
						$answer_id = $check[0]->id;

						unset($arr['user_id']);
				        unset($arr['instruction_id']);
				        unset($arr['task_id']);

						$answers->update($answer_id,$arr);
					}
				}
			}

			$page_number = "&page=1";
			if(!empty($_GET['page']))
			{
				$page_number = "&page=".$_GET['page'];
			}
			$this->redirect('mark_task/'.$id.'/'.$user_id.$page_number);
		}

		$limit = 3;
		$pager = new Pager($limit);
		$offset = $pager->offset;

		$results = false;
		$quest = new instructions_model();
		$instructions = $quest->where('task_id',$id,'asc',$limit,$offset);
		$all_instructions = $quest->query('select * from tasks_instructions where task_id = :task_id',['task_id'=>$id]);
		
		$total_instructions = is_array($all_instructions) ? count($all_instructions) : 0;

		//if its a task un submit
		if(isset($_GET['unsubmit'])){

			$query = "update answered_tasks set submitted = 0,submitted_date = :sub_date where task_id = :task_id && user_id = :user_id limit 1";
			$tasks->query($query,[
				'task_id'=>$id,
				'user_id'=>$user_id,
				'sub_date'=>'',
			]);
		}
		
		//if its an auto mark
		if(isset($_GET['auto_mark'])){

			$query = "select id,correct_answer from tasks_instructions where task_id = :task_id && (instruction_type = 'multiple' || instruction_type = 'objective')";
			$original_instructions = $tasks->query($query,[
				'task_id'=>$id,
			]);

			if($original_instructions){

				foreach ($original_instructions as $instruction_row) {
					// code...
					$query = "select id,answer from answers where user_id = :user_id && task_id = :task_id && instruction_id = :instruction_id limit 1";
					$answer_row = $tasks->query($query,[
						'user_id'=>$user_id,
						'task_id'=>$id,
						'instruction_id'=>$instruction_row->id,
					]);

					if($answer_row){

						$answer_row = $answer_row[0];
						$correct = strtolower(trim($instruction_row->correct_answer));
						$employee_task = strtolower(trim($answer_row->answer));

						if($correct == $employee_task)
						{
							//this answer is correct
							$answers->update($answer_row->id,['task_mark'=>1]);
						}else{
							//answer is wrong
							$answers->update($answer_row->id,['task_mark'=>2]);
						}
					}

				}
			}

			//redirect to same page
			$this->redirect('mark_task/'.$id.'/'.$user_id.$page_number);
		}

		//if its set as marked
		if(isset($_GET['set_marked']) && (get_mark_percentage($id,$user_id) >= 100)){

			$query = "update answered_tasks set marked = 1,marked_by = :marked_by,marked_date = :mark_date, score = :score where task_id = :task_id && user_id = :user_id limit 1";
			$tasks->query($query,[
				'task_id'=>$id,
				'user_id'=>$user_id,
				'marked_by'=>Auth::getUser_id(),
				'mark_date'=>date("Y-m-d H:i:s"),
				'score'=>get_score_percentage($id,$user_id),
			]);

			$this->redirect('mark_task/'.$id.'/'.$user_id);
		}

		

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

		

		//get student information
		if($data['taken_task_row']){
			
			$user = new User();
			$data['employee_row'] = $user->first('user_id',$data['taken_task_row']->user_id);
		}

		$data['row'] 		= $row;
 		$data['crumbs'] 	= $crumbs;
		$data['page_tab'] 	= $page_tab;
		$data['instructions'] 	= $instructions;
		$data['total_instructions'] 	= $total_instructions;
		$data['all_instructions'] 	= $all_instructions;
		$data['results'] 	= $results;
		$data['errors'] 	= $errors;
		$data['pager'] 		= $pager;
		$data['saved_answers'] 		= $saved_answers;
		$data['user_id'] 		= $user_id;

		$this->view('mark-task',$data);
	}



}
