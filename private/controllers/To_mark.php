<?php

/**
 * to-mark controller
 */
class To_mark extends Controller
{
	
	function index()
	{
		// code...
		if(!Auth::access('supervisor'))
		{
			$this->redirect('access-denied');
		}

		$task = new Tasks_model();

		$branch_id = Auth::getbranch_id();

		if(Auth::access('admin')){

			$query = "select * from taken_tasks where task_id in (select task_id from tasks where branch_id = :branch_id) && submitted = 1 && marked = 0 && year(date) = :branch_year order by id desc";
			$arr['branch_id'] = $branch_id;
			$arr['branch_year'] = !empty($_SESSION['branch_year']->year) ? $_SESSION['branch_year']->year : date("Y",time());

			if(isset($_GET['find']))
	 		{
	 			$find = '%' . $_GET['find'] . '%';
	 			$query = "select * from tasks where branch_id = :branch_id && (task like :find) && year(date) = :branch_year order by id desc";
	 			$arr['find'] = $find;
	 		}

			$to_mark = $task->query($query,$arr);
 		}else{

 			$mytable = "class_supervisors";
  			$arr['user_id'] = Auth::getUser_id();
 		 	$arr['branch_year'] = !empty($_SESSION['branch_year']->year) ? $_SESSION['branch_year']->year : date("Y",time());

 		 	$query = "select * from taken_tasks where task_id in (select task_id from tasks where department_id in (SELECT department_id FROM `class_supervisors` WHERE user_id = :user_id)) && submitted = 1 && marked = 0 && year(date) = :branch_year order by id desc";
  		 	$to_mark = $task->query($query,$arr);
  		 	
			/*
			if(isset($_GET['find']))
	 		{
	 			$find = '%' . $_GET['find'] . '%';
	 			$query = "select tasks.task, {$mytable}.* from $mytable join tasks on tasks.task_id = {$mytable}.task_id where {$mytable}.user_id = :user_id && {$mytable}.disabled = 0 && tasks.task like :find ";
	 			$arr['find'] = $find;
	 		}
			*/
			
 			
 		}

		if($to_mark){
			//get task row data
			foreach ($to_mark as $key => $value) {
				// code...
				$a = $task->first('task_id',$value->task_id);
				if($a){
					$to_mark[$key]->task_details = $a;
				}
			}
		}

		$crumbs[] = ['Dashboard',''];
		$crumbs[] = ['To Mark','to_mark'];

		$this->view('to-mark',[
			'crumbs'=>$crumbs,
			'task_rows'=>$to_mark
		]);
		
	}
}
