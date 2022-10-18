<?php

/**
 * home controller
 */
class Profile extends Controller
{
	
	function index($id = '')
	{
		// code...
		if(!Auth::logged_in())
		{
			$this->redirect('login');
		}

		$user = new User();
		$id = trim($id == '') ? Auth::getUser_id() : $id;

		$row = $user->first('user_id',$id);

		$crumbs[] = ['Dashboard',''];
		$crumbs[] = ['profile','profile'];
		if($row){
			$crumbs[] = [$row->firstname,'profile'];
		}

		//get more info depending on tab
		$data['page_tab'] = isset($_GET['tab']) ? $_GET['tab'] : 'info';

		if($data['page_tab'] == 'classes' && $row)
		{
			$department = new Departments_model();
 			$mytable = "dept_employees";
 			if($row->rank == "supervisor"){
 				$mytable = "dept_supervisors";
 			}
 			
			$query = "select * from $mytable where user_id = :user_id && disabled = 0 && year(date) = :branch_year";
			$arr['user_id'] = $id;
			$arr['branch_year'] = !empty($_SESSION['branch_year']->year) ? $_SESSION['branch_year']->year : date("Y",time());
			
			$data['emp_departments'] = $department->query($query,$arr);

			$data['employee_departments'] = array();
			if($data['emp_departments']){
				foreach ($data['emp_departments'] as $key => $arow) {
					// code...
					$data['employee_departments'][] = $department->first('department_id',$arow->department_id);
				}
			}
			
		}else

		if($data['page_tab'] == 'tasks' && $row)
		{
			if($row->rank != 'employee'){

				$department = new Departments_model();

				$disabled = "disabled = 0 &&";
	 			$mytable = "dept_employees";
	 			if($row->rank == "supervisor"){
	 				$mytable = "dept_supervisors";
	 				$disabled = "";
	 			}
	 			
   				$tasks = new Tasks_model();

	 			$query = "select * from tasks where $disabled department_id in (select department_id from $mytable where user_id = :user_id && disabled = 0) && year(date) = :branch_year order by id desc";
	 			$arr['user_id'] = Auth::getUser_id();
	 			$arr['branch_year'] = !empty($_SESSION['branch_year']->year) ? $_SESSION['branch_year']->year : date("Y",time());

	 			if(isset($_GET['find']))
		 		{
		 			$find = '%' . $_GET['find'] . '%';
		 			$query = "select * from tasks where $disabled department_id in (select department_id from $mytable where user_id = :user_id && disabled = 0) && test like :find && year(date) = :branch_year order by id desc";
		 			$arr['find'] = $find;
		 		}

	 			$data['tasks_row'] = $tasks->query($query,$arr);


			}else{

				//get all submitted tasks
				$marked = array();
				$tasks = new tasks_model();

				$query = "select * from answered_tasks where user_id = :user_id && submitted = 1 && marked = 1";
				$answered_tasks = $tasks->query($query,['user_id'=>$id]);

				if(is_array($answered_tasks)){
					
					foreach ($answered_tasks as $key => $value) {
					
						$test_details = $tasks->first('test_id',$answered_tasks[$key]->test_id);
						$answered_tasks[$key]->test_details = $test_details;

					}

				} 					
			 
				$data['tasks_row'] = $answered_tasks;
			}
		}

		$data['row'] = $row;
		$data['crumbs'] = $crumbs;
		$data['unsubmitted']= get_unsubmitted_tasks_row();

		if(Auth::access('reception') || Auth::i_own_content($row)){
			$this->view('profile',$data);
		}else{
			$this->view('access-denied');
		}
	}

	function edit($id = '')
	{
		// code...
		if(!Auth::logged_in())
		{
			$this->redirect('login');
		}
		$errors = array();

		$user = new User();
		$id = trim($id == '') ? Auth::getUser_id() : $id;
  
		if(count($_POST) > 0 && Auth::access('reception'))
		{

			//something was posted

			//check if passwords exist
			if(trim($_POST['password']) == "")
			{
				unset($_POST['password']);
				unset($_POST['password2']);
			}

			if($user->validate($_POST,$id))
 			{
 				//check for files
 				if($myimage = upload_image($_FILES))
 				{
 					$_POST['image'] = $myimage;
 				}

 				if($_POST['rank'] == 'super_admin' && $_SESSION['USER']->rank != 'super_admin')
				{
					$_POST['rank'] = 'admin';
				}

				$myrow = $user->first('user_id',$id);
				if(is_object($myrow)){
					$user->update($myrow->id,$_POST);
				}
 
 				$redirect = 'profile/edit/'.$id;
 				$this->redirect($redirect);
 			}else
 			{
 				//errors
 				$errors = $user->errors;
 			}
		}

		$row = $user->first('user_id',$id);

		$data['row'] = $row;
		$data['errors'] = $errors;

		if(Auth::access('reception') || Auth::i_own_content($row)){
			$this->view('profile-edit',$data);
		}else{
			$this->view('access-denied');
		}

	}
}
