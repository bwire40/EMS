<?php

/**
 * change school controller
 */
class Switch_branch extends Controller
{
	
	function index($id = '')
	{
		// code...
		if(Auth::access('super_admin')){
			Auth::switch_branch($id);
		}
 		
 		$this->redirect('branches');
 
	}
}
