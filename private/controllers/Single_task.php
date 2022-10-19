<?php

/**
 * single task controller
 */
class Single_task extends Controller
{
	
	public function index($id = '')
	{
		// code...
		$errors = array();
		if(!Auth::access('supervisor'))
		{
			$this->redirect('access_denied');
		}

		$tasks = new Tasks_model();
		$row = $tasks->first('task_id',$id);

		$crumbs[] = ['Dashboard',''];
		$crumbs[] = ['Tasks','tasks'];

		if($row){
			$crumbs[] = [$row->task,''];
		}

		//disable
		if(isset($_GET['disable'])){

			if($row->disabled){
				$disable = 0;
			}else{
				$disable = 1;
			}
			$query = "update tasks set disabled = $disable where id = :id limit 1";
			$tasks->query($query,['id'=>$row->id]);
			$this->redirect('single_task/'.$id);
		}

		$page_tab = 'view';
		$employee_scores = false;
		if(isset($_GET['tab']) && $_GET['tab'] == "scores")
		{
			$page_tab = 'scores';

			$taken_tasks = new Taken_task();
			$employee_scores = $taken_tasks->query("select * from taken_tasks where task_id = :task_id && submitted = 1 && marked = 1 order by score desc",['task_id'=>$id]); 

		}

		$limit = 10;
 		$pager = new Pager($limit);
 		$offset = $pager->offset;

		$results = false;
		$instruction = new Instructions_model();
		$instructions = $instruction->where('task_id',$id);
		
		$total_instructions= 0;
		if(is_array($instructions)){
			$total_instructions= count($instructions);
		}

		$data['row'] 		= $row;
 		$data['crumbs'] 	= $crumbs;
		$data['page_tab'] 	= $page_tab;
		$data['instructions'] 	= $instructions;
		$data['total_instructions'] 	= $total_instructions;
		$data['results'] 	= $results;
		$data['errors'] 	= $errors;
		$data['pager'] 		= $pager;
		$data['employee_scores'] 		= $employee_scores;

		$this->view('single-task',$data);
	}

	

}
