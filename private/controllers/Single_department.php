<?php

/**
 * single department controller
 */
class Single_department extends Controller
{
	
	public function index($id = '')
	{
		// code...
		$errors = array();
		if(!Auth::access('employee'))
		{
			$this->redirect('access_denied');
		}

		$departments = new Departments_model();
		$row = $departments->first('department_id',$id);

		$crumbs[] = ['Dashboard',''];
		$crumbs[] = ['Departments','departments'];

		if($row){
			$crumbs[] = [$row->department,''];
		}

		$limit = 10;
 		$pager = new Pager($limit);
 		$offset = $pager->offset;

		$page_tab = isset($_GET['tab']) ? $_GET['tab'] : 'supervisors';
		$supervisor = new Supervisors_model();

		$results = false;

		if($page_tab == 'supervisors'){
			
			//display supervisors
			$query = "select * from dept_supervisors where department_id = :department_id && disabled = 0 order by id desc limit $limit offset $offset";
			$supervisors = $supervisor->query($query,['department_id'=>$id]);

			$data['supervisors'] 		= $supervisors;
		}else
		if($page_tab == 'employees'){
			
			//display employees
			$query = "select * from dept_employees where department_id = :department_id && disabled = 0 order by id desc limit $limit offset $offset";
			$employees = $supervisor->query($query,['department_id'=>$id]);

			$data['employees'] 		= $employees;
		}else
		if($page_tab == 'tasks'){
			
			//display tasks
			$query = "select * from tasks where department_id = :department_id order by id desc limit $limit offset $offset";
			$tasks = $supervisor->query($query,['department_id'=>$id]);

			$data['tasks'] 		= $tasks;
		}

		$data['row'] 		= $row;
 		$data['crumbs'] 	= $crumbs;
		$data['page_tab'] 	= $page_tab;
		$data['results'] 	= $results;
		$data['errors'] 	= $errors;
		$data['pager'] 		= $pager;

		$this->view('single-department',$data);
	}

	public function supervisoradd($id = '')
	{

		$errors = array();
		if(!Auth::logged_in())
		{
			$this->redirect('login');
		}

		$departments = new Departments_model();
		$row = $departments->first('department_id',$id);

		$crumbs[] = ['Dashboard',''];
		$crumbs[] = ['Departments','departments'];

		if($row){
			$crumbs[] = [$row->department,''];
		}

		$page_tab = 'supervisor-add';
		$supervisor = new Supervisors_model();

		$results = false;
		
		if(count($_POST) > 0)
		{

			if(isset($_POST['search'])){

				if(trim($_POST['name']) != ""){

					//find supervisor
					$user = new User();
					$name = "%".trim($_POST['name'])."%";
					$query = "select * from users where (firstname like :fname || lastname like :lname) && rank = 'supervisor' limit 10";
					$results = $user->query($query,['fname'=>$name,'lname'=>$name,]);
				}else{
					$errors[] = "please type a name to find";
				}
			
			}else
			if(isset($_POST['selected'])){

				//add supervisor
				$query = "select disabled,id from dept_supervisors where user_id = :user_id && department_id = :department_id limit 1";
  
				if(!$check = $supervisor->query($query,[
					'user_id' => $_POST['selected'],
					'department_id' => $id,
				])){

					$arr = array();
	 				$arr['user_id'] 	= $_POST['selected'];
	 				$arr['department_id'] 	= $id;
					$arr['disabled'] 	= 0;
					$arr['date'] 		= date("Y-m-d H:i:s");

					$supervisor->insert($arr);

					$this->redirect('single_department/'.$id.'?tab=supervisors');

				}else{

					//check if user is active
					if(isset($check[0]->disabled))
					{
						if($check[0]->disabled)
						{

							$arr = array();
			 				$arr['disabled'] 	= 0;
 							$supervisor->update($check[0]->id,$arr);

							$this->redirect('single_department/'.$id.'?tab=supervisors');

						}else{

							$errors[] = "that supervisor already belongs to this department";
						}
					}else{
						$errors[] = "that supervisor already belongs to this department";
					}
						
				}
 
			}

		}

		$data['row'] 		= $row;
 		$data['crumbs'] 	= $crumbs;
		$data['page_tab'] 	= $page_tab;
		$data['results'] 	= $results;
		$data['errors'] 	= $errors;

		$this->view('single-department',$data);
	}


	public function supervisorremove($id = '')
	{

		$errors = array();
		if(!Auth::logged_in())
		{
			$this->redirect('login');
		}

		$departments = new Departments_model();
		$row = $departments->first('department_id',$id);


		$crumbs[] = ['Dashboard',''];
		$crumbs[] = ['departments','departments'];

		if($row){
			$crumbs[] = [$row->department,''];
		}

		$page_tab = 'supervisor-remove';
		$supervisor = new Supervisors_model();

		$results = false;
		
		if(count($_POST) > 0)
		{

			if(isset($_POST['search'])){

				if(trim($_POST['name']) != ""){

					//find supervisor
					$user = new User();
					$name = "%".trim($_POST['name'])."%";
					$query = "select * from users where (firstname like :fname || lastname like :lname) && rank = 'supervisor' limit 10";
					$results = $user->query($query,['fname'=>$name,'lname'=>$name,]);
				}else{
					$errors[] = "please type a name to find";
				}
			
			}else
			if(isset($_POST['selected'])){

				//add supervisor
				$query = "select id from dept_supervisors where user_id = :user_id && department_id = :department_id && disabled = 0 limit 1";
 
				if($row = $supervisor->query($query,[
					'user_id' => $_POST['selected'],
					'department_id' => $id,
				])){

					$arr = array();
						$arr['disabled'] 	= 1;

					$supervisor->update($row[0]->id,$arr);

					$this->redirect('single_department/'.$id.'?tab=supervisors');

				}else{
					$errors[] = "that supervisor was not found in this department";
				}
 
			}

		}

		$data['row'] 		= $row;
 		$data['crumbs'] 	= $crumbs;
		$data['page_tab'] 	= $page_tab;
		$data['results'] 	= $results;
		$data['errors'] 	= $errors;

		$this->view('single-department',$data);
	}


	public function employeeadd($id = '')
	{

		$errors = array();
		if(!Auth::logged_in())
		{
			$this->redirect('login');
		}

		$departments = new Departments_model();
		$row = $departments->first('department_id',$id);

		$crumbs[] = ['Dashboard',''];
		$crumbs[] = ['Departments','departments'];

		if($row){
			$crumbs[] = [$row->department,''];
		}

		$page_tab = 'employee-add';
		$emp = new Employees_model();

		$results = false;
		
		if(count($_POST) > 0)
		{

			if(isset($_POST['search'])){

				if(trim($_POST['name']) != ""){

					//find employee
					$user = new User();
					$name = "%".trim($_POST['name'])."%";
					$query = "select * from users where (firstname like :fname || lastname like :lname) && rank = 'employee' limit 10";
					$results = $user->query($query,['fname'=>$name,'lname'=>$name,]);
				}else{
					$errors[] = "please type a name to find";
				}
			
			}else
			if(isset($_POST['selected'])){

				//add employee
				$query = "select disabled,id from dept_employees where user_id = :user_id && department_id = :department_id limit 1";
  
				if(!$check = $emp->query($query,[
					'user_id' => $_POST['selected'],
					'department_id' => $id,
				])){

					$arr = array();
	 				$arr['user_id'] 	= $_POST['selected'];
	 				$arr['department_id'] 	= $id;
					$arr['disabled'] 	= 0;
					$arr['date'] 		= date("Y-m-d H:i:s");

					$emp->insert($arr);

					$this->redirect('single_department/'.$id.'?tab=employees');

				}else{

					//check if user is active
					if(isset($check[0]->disabled))
					{
						if($check[0]->disabled)
						{

							$arr = array();
			 				$arr['disabled'] 	= 0;
 							$emp->update($check[0]->id,$arr);

							$this->redirect('single_department/'.$id.'?tab=employees');

						}else{

							$errors[] = "that employee already belongs to this department";
						}
					}else{
						$errors[] = "that employee already belongs to this department";
					}
 				}
 
			}

		}

		$data['row'] 		= $row;
 		$data['crumbs'] 	= $crumbs;
		$data['page_tab'] 	= $page_tab;
		$data['results'] 	= $results;
		$data['errors'] 	= $errors;

		$this->view('single-department',$data);
	}


	public function employeeremove($id = '')
	{

		$errors = array();
		if(!Auth::logged_in())
		{
			$this->redirect('login');
		}

		$departments = new Departments_model();
		$row = $departments->first('department_id',$id);


		$crumbs[] = ['Dashboard',''];
		$crumbs[] = ['departments','departments'];

		if($row){
			$crumbs[] = [$row->department,''];
		}

		$page_tab = 'employee-remove';
		$emp = new Employees_model();

		$results = false;
		
		if(count($_POST) > 0)
		{

			if(isset($_POST['search'])){

				if(trim($_POST['name']) != ""){

					//find employee
					$user = new User();
					$name = "%".trim($_POST['name'])."%";
					$query = "select * from users where (firstname like :fname || lastname like :lname) && rank = 'employee' limit 10";
					$results = $user->query($query,['fname'=>$name,'lname'=>$name,]);
				}else{
					$errors[] = "please type a name to find";
				}
			
			}else
			if(isset($_POST['selected'])){

				//add employee
				$query = "select id from dept_employees where user_id = :user_id && department_id = :department_id && disabled = 0 limit 1";
 
				if($row = $emp->query($query,[
					'user_id' => $_POST['selected'],
					'department_id' => $id,
				])){

					$arr = array();
						$arr['disabled'] 	= 1;

					$emp->update($row[0]->id,$arr);

					$this->redirect('single_department/'.$id.'?tab=employees');

				}else{
					$errors[] = "that employee was not found in this department";
				}
 
			}

		}

		$data['row'] 		= $row;
 		$data['crumbs'] 	= $crumbs;
		$data['page_tab'] 	= $page_tab;
		$data['results'] 	= $results;
		$data['errors'] 	= $errors;

		$this->view('single-department',$data);
	}


	public function taskadd($id = '')
	{

		$errors = array();
		if(!Auth::logged_in())
		{
			$this->redirect('login');
		}

		$departments = new Departments_model();
		$row = $departments->first('department_id',$id);

		$crumbs[] = ['Dashboard',''];
		$crumbs[] = ['departments','departments'];

		if($row){
			$crumbs[] = [$row->department,''];
		}

		$page_tab = 'task-add';
		$task_department = new Tasks_model();

		$results = false;
		
		if(count($_POST) > 0)
		{

 			if(isset($_POST['task'])){
 
				$arr = array();
 				$arr['task'] 	= $_POST['task'];
 				$arr['description'] 	= $_POST['description'];
 				$arr['department_id'] 	= $id;
				$arr['disabled'] 	= 1;
				$arr['date'] 		= date("Y-m-d H:i:s");

				$task_department->insert($arr);

				$this->redirect('single_department/'.$id.'?tab=tasks');
  
			}

		}

		$data['row'] 		= $row;
 		$data['crumbs'] 	= $crumbs;
		$data['page_tab'] 	= $page_tab;
		$data['results'] 	= $results;
		$data['errors'] 	= $errors;

		$this->view('single-department',$data);
	}


	public function taskedit($id = '',$task_id = '')
	{

		$errors = array();
		if(!Auth::logged_in())
		{
			$this->redirect('login');
		}

		$departments = new Departments_model();
		$tasks = new Tasks_model();
		
		$row = $departments->first('department_id',$id);
		$task_row = $tasks->first('task_id',$task_id);

		$crumbs[] = ['Dashboard',''];
		$crumbs[] = ['departments','departments'];

		if($row){
			$crumbs[] = [$row->department,''];
		}

		$page_tab = 'task-edit';
		$task_department = new Tasks_model();

		$results = false;
		
		if(count($_POST) > 0)
		{

 			if(isset($_POST['task'])){
 
				$arr = array();
 				$arr['task'] 	= $_POST['task'];
 				$arr['description'] 	= $_POST['description'];
				$arr['disabled'] 	= $_POST['disabled'];

				$task_department->update($task_row->id,$arr);

				$this->redirect('single_department/taskedit/'.$id.'/'.$task_id.'?tab=task-edit');
  
			}

		}

		$data['row'] 		= $row;
		$data['task_row'] 		= $task_row;
 		$data['crumbs'] 	= $crumbs;
		$data['page_tab'] 	= $page_tab;
		$data['results'] 	= $results;
		$data['errors'] 	= $errors;

		$this->view('single-department',$data);
	}

	public function taskdelete($id = '',$task_id = '')
	{

		$errors = array();
		if(!Auth::logged_in())
		{
			$this->redirect('login');
		}

		$departments = new Departments_model();
		$tasks = new Tasks_model();
		
		$row = $departments->first('department_id',$id);
		$task_row = $tasks->first('task_id',$task_id);

		$crumbs[] = ['Dashboard',''];
		$crumbs[] = ['departments','departments'];

		if($row){
			$crumbs[] = [$row->department,''];
		}

		$page_tab = 'task-delete';
		$task_department = new Tasks_model();

		$results = false;
		
		if(count($_POST) > 0)
		{

 			if(isset($_POST['task'])){
  
				$task_department->delete($task_row->id);

				$this->redirect('single_department/'.$id.'?tab=tasks');
  
			}

		}

		$data['row'] 		= $row;
		$data['task_row'] 	= $task_row;
 		$data['crumbs'] 	= $crumbs;
		$data['page_tab'] 	= $page_tab;
		$data['results'] 	= $results;
		$data['errors'] 	= $errors;

		$this->view('single-department',$data);
	}

	
}
