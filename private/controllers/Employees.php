<?php

/**
 * employees controller
 */
class Employees extends Controller
{
	
	function index()
	{
		// code...
		if(!Auth::logged_in())
		{
			$this->redirect('login');
		}

		$user = new User();
 		$branch_id = Auth::getBranch_id();
 		
 		$limit = 10;
 		$pager = new Pager($limit);
 		$offset = $pager->offset;

 		$query = "select * from users where branch_id = :branch_id && rank in ('employee') order by id desc limit $limit offset $offset";
 		$arr['branch_id'] = $branch_id;

 		if(isset($_GET['find']))
 		{
 			$find = '%' . $_GET['find'] . '%';
 			$query = "select * from users where branch_id = :branch_id && rank in ('employee') && (firstname like :find || lastname like :find) order by id desc limit $limit offset $offset";
 			$arr['find'] = $find;
 		}

		$data = $user->query($query,$arr);

		$crumbs[] = ['Dashboard',''];
		$crumbs[] = ['employees','employees'];

		if(Auth::access('reception')){
			$this->view('employees',[
				'rows'=>$data,
				'crumbs'=>$crumbs,
				'pager'=>$pager,
			]);
		}else{
			$this->view('access-denied');
		}
	}
}
