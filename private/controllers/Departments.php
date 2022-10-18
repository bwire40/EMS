<?php


/**
 * departments controller
 */
class Departments extends Controller
{
	
	public function index()
	{
		// code...
		if(!Auth::logged_in())
		{
			$this->redirect('login');
		}

		$departments = new Departments_model();

		$branch_id = Auth::getBranch_id();
		
		if(Auth::access('admin')){

			$query = "select * from departments where branch_id = :branch_id && year(date) = :branch_year order by id desc";
			$arr['branch_id'] = $branch_id;
			$arr['branch_year'] = !empty($_SESSION['branch_year']->year) ? $_SESSION['branch_year']->year : date("Y",time());

			if(isset($_GET['find']))
	 		{
	 			$find = '%' . $_GET['find'] . '%';
	 			$query = "select * from departments where branch_id = :branch_id && (department like :find) && year(date) = :branch_year order by id desc";
	 			$arr['find'] = $find;
	 		}

			$data = $departments->query($query,$arr);
 		}else{

 			$department = new Departments_model();
 			$mytable = "dept_employees";
 			if(Auth::getRank() == "supervisors"){
 				$mytable = "dept_supervisors";
 			}
 			
			$query = "select * from departments where (department_id in (select department_id from $mytable where user_id = :user_id && disabled = 0) && year(date) = :branch_year) || user_id = :user_id ";
 			$arr['user_id'] = Auth::getUser_id();
 			$arr['branch_year'] = !empty($_SESSION['branch_year']->year) ? $_SESSION['branch_year']->year : date("Y",time());

 			if(isset($_GET['find']))
	 		{
	 			$find = '%' . $_GET['find'] . '%';
	 			$query = "select departments.department, {$mytable}.* from $mytable join departments on departments.department_id = {$mytable}.department_id where ({$mytable}.user_id = :user_id && {$mytable}.disabled = 0 && departments.department like :find && year(departments.date) = :branch_year ) ";
	 			$arr['find'] = $find;
	 		}

 			$data = $department->query($query,$arr);
 
 		}

		$crumbs[] = ['Dashboard',''];
		$crumbs[] = ['departments','departments'];

		$this->view('departments',[
			'crumbs'=>$crumbs,
			'rows'=>$data
		]);
	}

	public function add()
	{
		// code...
		if(!Auth::logged_in())
		{
			$this->redirect('login');
		}

		$errors = array();
		if(count($_POST) > 0)
 		{

			$departments = new Departments_model();
			if($departments->validate($_POST))
 			{
 				
 				$_POST['date'] = date("Y-m-d H:i:s");

 				$departments->insert($_POST);
 				$this->redirect('departments');
 			}else
 			{
 				//errors
 				$errors = $departments->errors;
 			}
 		}

 		$crumbs[] = ['Dashboard',''];
		$crumbs[] = ['departments','departments'];
		$crumbs[] = ['Add','departments/add'];

		$this->view('departments.add',[
			'errors'=>$errors,
			'crumbs'=>$crumbs,
			
		]);
	}

	public function edit($id = null)
	{
		// code...
		if(!Auth::logged_in())
		{
			$this->redirect('login');
		}

		$departments = new Departments_model();
 		$row = $departments->where('id',$id);

		$errors = array();
		if(count($_POST) > 0 && Auth::access('supervisors') && Auth::i_own_content($row))
 		{

			if($departments->validate($_POST))
 			{
 				
 				$departments->update($id,$_POST);
 				$this->redirect('departments');
 			}else
 			{
 				//errors
 				$errors = $departments->errors;
 			}
 		}


 		$crumbs[] = ['Dashboard',''];
		$crumbs[] = ['departments','departments'];
		$crumbs[] = ['Edit','departments/edit'];

		if(Auth::access('supervisors') && Auth::i_own_content($row)){

			$this->view('departments.edit',[
				'row'=>$row,
				'errors'=>$errors,
				'crumbs'=>$crumbs,
			]);
		}else{
			$this->view('access-denied');
		}
	}

	public function delete($id = null)
	{
		// code...
		if(!Auth::logged_in())
		{
			$this->redirect('login');
		}

 
		$departments = new Departments_model();
 		$row = $departments->where('id',$id);

		$errors = array();

		if(count($_POST) > 0 && Auth::access('supervisors') && Auth::i_own_content($row))
 		{
 
 			$departments->delete($id);
 			$this->redirect('departments');
 		 
 		}


 		$crumbs[] = ['Dashboard',''];
		$crumbs[] = ['departments','departments'];
		$crumbs[] = ['Delete','departments/delete'];

		if(Auth::access('supervisors') && Auth::i_own_content($row)){

			$this->view('departments.delete',[
				'row'=>$row,
	 			'crumbs'=>$crumbs,
			]);
		}else{
			$this->view('access-denied');
		}
	}
	
}
