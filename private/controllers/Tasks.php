<?php


/**
 * tasks controller
 */
class Tasks extends Controller
{
	
	public function index()
	{
		// code...
		if(!Auth::logged_in())
		{
			$this->redirect('login');
		}

		$tasks = new Tasks_model();

		$department_id = Auth::getDepartment_id();

		if(Auth::access('admin')){

			$query = "select * from tasks where department_id = :department_id && year(date) = :branch_year order by id desc";
			$arr['department_id'] = $department_id;
			$arr['branch_year'] = !empty($_SESSION['branch_year']->year) ? $_SESSION['branch_year']->year : date("Y",time());

			if(isset($_GET['find']))
	 		{
	 			$find = '%' . $_GET['find'] . '%';
	 			$query = "select * from tasks where department_id = :department_id && (task like :find) && year(date) = :branch_year order by id desc";
	 			$arr['find'] = $find;
	 		}

			$data = $tasks->query($query,$arr);
 		}else{

 			$disabled = "disabled = 0 &&";
 			$mytable = "dept_employees";
 			if(Auth::getRank() == "supervisor"){
 				$mytable = "dept_supervisors";
 				$disabled = "";
 			}
 			
 			$query = "select * from tasks where $disabled department_id in (select department_id from $mytable where user_id = :user_id && disabled = 0) && year(date) = :branch_year order by id desc";
 			$arr['user_id'] = Auth::getUser_id();
 			$arr['branch_year'] = !empty($_SESSION['branch_year']->year) ? $_SESSION['branch_year']->year : date("Y",time());

 			if(isset($_GET['find']))
	 		{
	 			$find = '%' . $_GET['find'] . '%';
	 			$query = "select * from tasks where $disabled department_id in (select department_id from $mytable where user_id = :user_id && disabled = 0) && task like :find && year(date) = :branch_year order by id desc";
	 			$arr['find'] = $find;
	 		}

 			$data = $tasks->query($query,$arr);
 
 		}

		$crumbs[] = ['Dashboard',''];
		$crumbs[] = ['tasks','tasks'];

		$this->view('tasks',[
			'crumbs'=>$crumbs,
			'task_rows'=>$data,
			'unsubmitted'=>get_unsubmitted_tasks_row(),
		]);
	}

	 
	
}
