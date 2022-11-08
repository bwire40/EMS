<?php

/**
 * employees controller
 */
class Leaves extends Controller
{

	function index()
	{
		// code...
		if (!Auth::logged_in()) {
			$this->redirect('login');
		}

		$leave = new User();
		$branch_id = Auth::getBranch_id();

		$limit = 10;
		$pager = new Pager($limit);
		$offset = $pager->offset;

		$query = "select * from leaves where branch_id = :branch_id && rank in ('employee') order by id desc limit $limit offset $offset";
		$arr['branch_id'] = $branch_id;

		if (isset($_GET['find'])) {
			$find = '%' . $_GET['find'] . '%';
			$query = "select * from leaves where branch_id = :branch_id && rank in ('employee') && (firstname like :find || lastname like :find) order by id desc limit $limit offset $offset";
			$arr['find'] = $find;
		}

		$data = $leave->query($query, $arr);

		$crumbs[] = ['Dashboard', ''];
		$crumbs[] = ['Leaves', 'Leaves'];

		if (Auth::access('reception')) {
			$this->view('leaves', [
				'rows' => $data,
				'crumbs' => $crumbs,
				'pager' => $pager,
			]);
		} else {
			$this->view('access-denied');
		}
	}
}