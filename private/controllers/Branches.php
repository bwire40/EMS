<?php

/**
 * branches controller
 */
class Branches extends Controller
{

	public function index()
	{
		// code...
		if (!Auth::logged_in()) {
			$this->redirect('login');
		}

		$branch = new Branch();

		$data = $branch->findAll();

		$crumbs[] = ['Dashboard', ''];
		$crumbs[] = ['Branches', 'branches'];

		if (Auth::access('super_admin')) {
			$this->view('branches', [
				'crumbs' => $crumbs,
				'rows' => $data
			]);
		} else {
			$this->view('access-denied');
		}
	}

	public function add()
	{
		// code...
		if (!Auth::logged_in()) {
			$this->redirect('login');
		}

		$errors = array();
		if (count($_POST) > 0 && Auth::access('super_admin')) {

			$branch = new Branch();
			if ($branch->validate($_POST)) {

				$_POST['date'] = date("Y-m-d H:i:s");

				$branch->insert($_POST);
				$this->redirect('branches');
			} else {
				//errors
				$errors = $branch->errors;
			}
		}

		$crumbs[] = ['Dashboard', ''];
		$crumbs[] = ['branches', 'branches'];
		$crumbs[] = ['Add', 'branches/add'];

		if (Auth::access('super_admin')) {
			$this->view('branches.add', [
				'errors' => $errors,
				'crumbs' => $crumbs,

			]);
		} else {
			$this->view('access-denied');
		}
	}

	public function edit($id = null)
	{
		// code...
		if (!Auth::logged_in()) {
			$this->redirect('login');
		}

		$branch = new Branch();

		$errors = array();
		if (count($_POST) > 0 && Auth::access('super_admin')) {

			if ($branch->validate($_POST)) {

				$branch->update($id, $_POST);
				$this->redirect('branches');
			} else {
				//errors
				$errors = $branch->errors;
			}
		}

		$row = $branch->where('id', $id);

		$crumbs[] = ['Dashboard', ''];
		$crumbs[] = ['branches', 'branches'];
		$crumbs[] = ['Edit', 'branches/edit'];

		if (Auth::access('super_admin')) {

			$this->view('branches.edit', [
				'row' => $row,
				'errors' => $errors,
				'crumbs' => $crumbs,
			]);
		} else {
			$this->view('access-denied');
		}
	}

	public function delete($id = null)
	{
		// code...
		if (!Auth::logged_in()) {
			$this->redirect('login');
		}

		$branch = new Branch();

		$errors = array();

		if (count($_POST) > 0 && Auth::access('super_admin')) {

			$branch->delete($id);
			$this->redirect('branches');
		}

		$row = $branch->where('id', $id);

		$crumbs[] = ['Dashboard', ''];
		$crumbs[] = ['branches', 'branches'];
		$crumbs[] = ['Delete', 'branches/delete'];

		if (Auth::access('super_admin')) {
			$this->view('branches.delete', [
				'row' => $row,
				'crumbs' => $crumbs,
			]);
		} else {
			$this->view('access-denied');
		}
	}
}
