<?php

/**
 * take task controller
 */
class Take_task extends Controller
{
	
	public function index($id = '')
	{
		// code...
		$errors = array();
		if(!Auth::access('employee'))
		{
			$this->redirect('access_denied');
		}

		$tasks = new Tasks_model();
		$row = $tasks->first('task_id',$id);
		
		$answers = new Answers_model();
		$query = "select instruction_id,answer from answers where user_id = :user_id && task_id = :task_id ";
		$saved_answers = $answers->query($query,[
			'user_id' => Auth::getUser_id(),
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
			//save answers to database
			$arr1['user_id'] = Auth::getUser_id();
			$arr1['task_id'] = $id;

			$check = $db->query("select id from taken_tasks where user_id = :user_id && task_id = :task_id limit 1",$arr1);
			
			if(!$check){

				$arr1['date'] = date("Y-m-d H:i:s");

				$query = "insert into taken_tasks (user_id,task_id,date) values (:user_id,:task_id,:date)";
				$db->query($query,$arr1);
			}

			foreach ($_POST as $key => $value) {
				// code...
				if(is_numeric($key)){

					//save
					$arr['user_id'] = Auth::getUser_id();
			        $arr['instruction_id'] = $key;
			        $arr['date'] = date("Y-m-d H:i:s");
			        $arr['task_id'] = $id;
			        $arr['answer'] = trim($value);
					
					//check if answer already exists
					$query = "select id from answers where user_id = :user_id && task_id = :task_id && instruction_id = :instruction_id limit 1";
					$check = $answers->query($query,[
						'user_id' => $arr['user_id'],
						'task_id' => $arr['task_id'],
						'instruction_id' => $arr['instruction_id'],
					]);

					if(!$check)
					{
						$answers->insert($arr);

					}else
					{
						$answer_id = $check[0]->id;

						unset($arr['user_id']);
				        unset($arr['instruction_id']);
				        unset($arr['date']);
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
			$this->redirect('take_task/'.$id.$page_number);
		}

		$limit = 3;
		$pager = new Pager($limit);
		$offset = $pager->offset;

		$results = false;
		$quest = new instructions_model();
		$instructions = $quest->where('task_id',$id,'asc',$limit,$offset);
		$all_instructions = $quest->query('select * from tasks_instructions where task_id = :task_id',['task_id'=>$id]);
		
		$total_instructions = is_array($all_instructions) ? count($all_instructions) : 0;

		//if its a task submit
		if(isset($_GET['submit'])){

			$query = "update taken_tasks set submitted = 1,submitted_date = :sub_date where task_id = :task_id && user_id = :user_id limit 1";
			$tasks->query($query,[
				'task_id'=>$id,
				'user_id'=>Auth::getUser_id(),
				'sub_date'=>date("Y-m-d H:i:s"),
			]);
		}

		$data['taken_task_row'] 	= $tasks->get_taken_task($id,Auth::getUser_id());

		$data['submitted'] = false;
		if(isset($data['taken_task_row']->submitted) && $data['taken_task_row']->submitted == 1)
		{
			$data['submitted'] = true;
		}

		//get employee information
		$user = new User();
		$data['employee_row'] = $user->first('user_id',Auth::getUser_id());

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

		$this->view('take-task',$data);
	}



}
