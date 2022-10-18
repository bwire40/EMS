<?php

/**
 * marked single tasks view controller
 */
class Marked_single extends Controller
{
	
public function index($id = '',$user_id = '')
	{
		// code...
		$errors = array();
		if(!Auth::access('student'))
		{
			$this->redirect('access_denied');
		}

		$tasks = new Tasks_model();
		$row = $tasks->first('task_id',$id);
		
		$answers = new Answers_model();
		$query = "select instruction_id,answer,answer_mark from answers where user_id = :user_id && task_id = :task_id ";
		$saved_answers = $answers->query($query,[
			'user_id' => $user_id,
			'task_id' => $id,
		]);

		$crumbs[] = ['Dashboard',''];
		$crumbs[] = ['tasks','tasks'];

		if($row){
			$crumbs[] = [$row->test,''];
 
		}

		$page_tab = 'view';
		$db = new database();

 
		$limit = 3;
		$pager = new Pager($limit);
		$offset = $pager->offset;

		$results = false;
		$instruction = new instructions_model();
		$instructions = $instruction->where('task_id',$id,'asc',$limit,$offset);
		$all_instructions = $instruction->query('select * from test_instructions where task_id = :task_id',['task_id'=>$id]);
		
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

		$this->view('marked-single',$data);
	}
}
