<?php

/**
 * marked controller
 */
class Marked extends Controller
{
	
	function index()
	{
		// code...
		if(!Auth::access('supervisor'))
		{
			$this->redirect('access-denied');
		}

		$tasks = new Tasks_model();
		$branch_id = Auth::getBranch_id();

		if(Auth::access('admin')){

			$query = "select * from tasks where branch_id = :branch_id && year(date) = :branch_year order by id desc";
			$arr['branch_id'] = $branch_id;
			$arr['branch_year'] = !empty($_SESSION['branch_year']->year) ? $_SESSION['branch_year']->year : date("Y",time());

			if(isset($_GET['find']))
	 		{
	 			$find = '%' . $_GET['find'] . '%';
	 			$query = "select * from tasks where branch_id = :branch_id && (task like :find) && year(date) = :branch_year order by id desc";
	 			$arr['find'] = $find;
	 		}

			$data = $tasks->query($query,$arr);
 		}else{


 			$mytable = "dept_supervisors";
  		 
			$query = "select * from $mytable where user_id = :user_id && disabled = 0 && year(date) = :branch_year";
 			$arr['user_id'] = Auth::getUser_id();
 			$arr['branch_year'] = !empty($_SESSION['branch_year']->year) ? $_SESSION['branch_year']->year : date("Y",time());

			if(isset($_GET['find']))
	 		{
	 			$find = '%' . $_GET['find'] . '%';
	 			$query = "select tasks.task, {$mytable}.* from $mytable join tasks on tasks.task_id = {$mytable}.task_id where {$mytable}.user_id = :user_id && {$mytable}.disabled = 0 && tasks.task like :find && year(tasks.date) = :branch_year";
	 			$arr['find'] = $find;
	 		}

			$arr['emp_departments'] = $tasks->query($query,$arr);

			//read all tasks from the selectd classes
			$data = [];
			if($arr['emp_departments']){
				foreach ($arr['emp_departments'] as $key => $arow) {
					// code...
 					$query = "select * from tasks where department_id = :department_id";
 					$a = $tasks->query($query,['department_id'=>$arow->department_id]);
 					if(is_array($a)){
 						$data = array_merge($data,$a);
 					} 					
				}
			}

			
 
 		}

		//get all submitted tasks
		$marked = array();
		if($data){

			$all_tasks = array_column($data, 'task_id');
			$all_tasks_string = "'".implode("','", $all_tasks)."'";
			
				// code...
					$query = "select * from taken_tasks where task_id in ($all_tasks_string) && submitted = 1 && marked = 1 order by id desc";
					$marked = $tasks->query($query);

					if(is_array($marked)){

						foreach ($marked as $key => $value) {
							// code...
							$task_details = $tasks->first('task_id',$marked[$key]->task_id);
							$marked[$key]->task_details = $task_details;

						}

					} 					
			
		}
			
		$crumbs[] = ['Dashboard',''];
		$crumbs[] = ['To Mark','to_mark'];

		$this->view('marked',[
			'crumbs'=>$crumbs,
			'task_rows'=>$marked
		]);

		
	}
}
