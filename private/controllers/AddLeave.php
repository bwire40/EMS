<?php

/**
 * Add Leave controller
 */
class AddLeave extends Controller
{

	function index()
	{

		$mode = isset($_GET['mode']) ? $_GET['mode'] : '';
		$errors = array();
		if (count($_POST) > 0) {

			$leave = new Leave();

			if ($leave->validate($_POST)) {

				$_POST['date'] = date("Y-m-d H:i:s");

				if (Auth::access('reception')) {

					if ($_POST['rank'] == 'super_admin' && $_SESSION['USER']->rank != 'super_admin') {
						$_POST['rank'] = 'admin';
					}

					$leave->insert($_POST);
				}

				$redirect = $mode == 'employees' ? 'employees' : 'leaves';
				$this->redirect($redirect);
			} else {
				//errors
				$errors = $leave->errors;
			}
		}

		if (Auth::access('reception')) {
			$this->view('addLeave', [
				'errors' => $errors,
				'mode' => $mode,
			]);
		} else {
			$this->view('access-denied');
		}
	}
}