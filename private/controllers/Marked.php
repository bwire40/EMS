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
	 			$query = "select * from tasks where branch_id = :branch_id && (test like :find) && year(date) = :branch_year order by id desc";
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
	 			$query = "select tasks.test, {$mytable}.* from $mytable join tasks on tasks.test_id = {$mytable}.test_id where {$mytable}.user_id = :user_id && {$mytable}.disabled = 0 && tasks.test like :find && year(tasks.date) = :branch_year";
	 			$arr['find'] = $find;
	 		}

			$arr['emp_departments'] = $tasks->query($query,$arr);

			//read all tasks from the selectd classes
			$data = [];
			if($arr['emp_departments']){
				foreach ($arr['emp_departments'] as $key => $arow) {
					// code...
 					$query = "select * from tasks where department_is = :department_is";
 					$a = $tasks->query($query,['department_is'=>$arow->department_is]);
 					if(is_array($a)){
 						$data = array_merge($data,$a);
 					} 					
				}
			}

			
 
 		}

		//get all submitted tasks
		$marked = array();
		if($data){

			$all_tasks = array_column($data, 'test_id');
			$all_tasks_string = "'".implode("','", $all_tasks)."'";
			
				// code...
					$query = "select * from answered_tasks where test_id in ($all_tasks_string) && submitted = 1 && marked = 1 order by id desc";
					$marked = $tasks->query($query);

					if(is_array($marked)){

						foreach ($marked as $key => $value) {
							// code...
							$test_details = $tasks->first('test_id',$marked[$key]->test_id);
							$marked[$key]->test_details = $test_details;

						}

					} 					
			
		}
			
		$crumbs[] = ['Dashboard',''];
		$crumbs[] = ['To Mark','to_mark'];

		$this->view('marked',[
			'crumbs'=>$crumbs,
			'test_rows'=>$marked
		]);

		
	}
}
