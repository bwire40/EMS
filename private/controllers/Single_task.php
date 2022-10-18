<?php

/**
 * single task controller
 */
class Single_task extends Controller
{
	
	public function index($id = '')
	{
		// code...
		$errors = array();
		if(!Auth::access('supervisor'))
		{
			$this->redirect('access_denied');
		}

		$tasks = new Tasks_model();
		$row = $tasks->first('task_id',$id);

		$crumbs[] = ['Dashboard',''];
		$crumbs[] = ['tasks','tasks'];

		if($row){
			$crumbs[] = [$row->task,''];
		}

		//disable
		if(isset($_GET['disable'])){

			if($row->disabled){
				$disable = 0;
			}else{
				$disable = 1;
			}
			$query = "update tasks set disabled = $disable where id = :id limit 1";
			$tasks->query($query,['id'=>$row->id]);
			$this->redirect('single_task/'.$id);
		}

		$page_tab = 'view';
		$employee_scores = false;
		if(isset($_GET['tab']) && $_GET['tab'] == "scores")
		{
			$page_tab = 'scores';

			$taken_tasks = new Taken_task();
			$employee_scores = $taken_tasks->query("select * from taken_tasks where task_id = :task_id && submitted = 1 && marked = 1 order by score desc",['task_id'=>$id]); 

		}

		$limit = 10;
 		$pager = new Pager($limit);
 		$offset = $pager->offset;

		$results = false;
		$instruction = new Instructions_model();
		$instructions = $instruction->where('task_id',$id);
		
		$total_instructions= 0;
		if(is_array($instructions)){
			$total_instructions= count($instructions);
		}

		$data['row'] 		= $row;
 		$data['crumbs'] 	= $crumbs;
		$data['page_tab'] 	= $page_tab;
		$data['instructions'] 	= $instructions;
		$data['total_instructions'] 	= $total_instructions;
		$data['results'] 	= $results;
		$data['errors'] 	= $errors;
		$data['pager'] 		= $pager;
		$data['employee_scores'] 		= $employee_scores;

		$this->view('single-task',$data);
	}

	public function addinstruction($id = '')
	{
		// code...
		$errors = array();
		if(!Auth::logged_in())
		{
			$this->redirect('login');
		}

		$tasks = new Tasks_model();
		$row = $tasks->first('task_id',$id);

		$crumbs[] = ['Dashboard',''];
		$crumbs[] = ['tasks','tasks'];

		if($row){
			$crumbs[] = [$row->task,''];
		}

		$page_tab = 'add-instruction';

		$limit = 10;
 		$pager = new Pager($limit);
 		$offset = $pager->offset;

 		$instruction = new Instructions_model();
 		if(count($_POST) > 0){

 			if($instruction->validate($_POST))
 			{
 				
 				//check for files
 				if($myimage = upload_image($_FILES))
 				{
 					$_POST['image'] = $myimage;
 				}

 				$_POST['task_id'] = $id;
 				$_POST['date'] = date("Y-m-d H:i:s");

 				if(isset($_GET['type']) && $_GET['type'] == "multiple"){
 					$_POST['instruction_type'] = 'multiple';
 					//for multiple choice
 					$num = 0;
 					$arr = [];
			        $letters = ['A','B','C','D','F','G','H','I','J'];
			        foreach ($_POST as $key => $value) {
			            // code...
			            if(strstr($key, 'choice')){
			                
			                $arr[$letters[$num]] = $value;
			                $num++;
			            }
			        }

			        $_POST['choices'] = json_encode($arr);
 				}else
 				if(isset($_GET['type']) && $_GET['type'] == "objective"){
 					$_POST['instruction_type'] = 'objective';
 				}else{
 					$_POST['instruction_type'] = 'subjective';
 				}

 				$instruction->insert($_POST);
 				$this->redirect('single_task/'.$id);
 			}else
 			{
 				//errors
 				$errors = $instruction->errors;
 			}
 		}

		$results = false;

		$data['row'] 		= $row;
 		$data['crumbs'] 	= $crumbs;
		$data['page_tab'] 	= $page_tab;
		$data['results'] 	= $results;
		$data['errors'] 	= $errors;
		$data['pager'] 		= $pager;

		$this->view('single-task',$data);
	}

	public function editinstruction($id = '',$instruction_id = '')
	{
		// code...
		$errors = array();
		if(!Auth::logged_in())
		{
			$this->redirect('login');
		}

		$tasks = new Tasks_model();
		$row = $tasks->first('task_id',$id);

		$crumbs[] = ['Dashboard',''];
		$crumbs[] = ['tasks','tasks'];

		if($row){
			$crumbs[] = [$row->task,''];
		}

		$page_tab = 'edit-instruction';

		$limit = 10;
 		$pager = new Pager($limit);
 		$offset = $pager->offset;

 		$instruction = new Instructions_model();
 		$instructions = $instruction->first('id',$instruction_id);

 		if(count($_POST) > 0){

 			if(!$row->editable){
 				$errors[] = "Editing for this task instruction is disabled";
 			}

 			if($instruction->validate($_POST) && count($errors) == 0)
 			{
 				
 				//check for files
 				if($myimage = upload_image($_FILES))
 				{
 					$_POST['image'] = $myimage;
 					if(file_exists($instructions->image)){
	 					unlink($instructions->image);
	 				}
 				}

 				//check the instruction type
			  	$type = '';
			  	if(isset($_GET['type']) && $_GET['type'] == "multiple"){
 					$_POST['instruction_type'] = 'multiple';
 					//for multiple choice
 					$num = 0;
 					$arr = [];
			        $letters = ['A','B','C','D','F','G','H','I','J'];
			        foreach ($_POST as $key => $value) {
			            // code...
			            if(strstr($key, 'choice')){
			                
			                $arr[$letters[$num]] = $value;
			                $num++;
			            }
			        }

			        $_POST['choices'] = json_encode($arr);
			        $type = '?type=multiple';
 				}else
		    	if($instructions->instruction_type == 'objective'){
		    		$type = '?type=objective';
		    	}

 				$instruction->update($instructions->id,$_POST);
 				$this->redirect('single_task/editinstruction/'.$id.'/'.$instruction_id.$type);
 			}else
 			{
 				//errors
 				$errors = array_merge($errors,$instruction->errors);
 			}
 		}

		$results = false;

		$data['row'] 		= $row;
 		$data['crumbs'] 	= $crumbs;
		$data['page_tab'] 	= $page_tab;
		$data['results'] 	= $results;
		$data['errors'] 	= $errors;
		$data['pager'] 		= $pager;
		$data['instruction'] 	= $instructions;

		$this->view('single-task',$data);
	}

	public function deleteinstruction($id = '',$instruction_id = '')
	{
		// code...
		$errors = array();
		if(!Auth::logged_in())
		{
			$this->redirect('login');
		}

		$tasks = new Tasks_model();
		$row = $tasks->first('task_id',$id);

		$crumbs[] = ['Dashboard',''];
		$crumbs[] = ['tasks','tasks'];

		if($row){
			$crumbs[] = [$row->task,''];
		}

		$page_tab = 'delete-instruction';

		$limit = 10;
 		$pager = new Pager($limit);
 		$offset = $pager->offset;

 		$instruction = new Instructions_model();
 		$instructions = $instruction->first('id',$instruction_id);

 		if(!$row->editable){
			$errors[] = "This task instruction can not be deleted";
		}

 		if(count($_POST) > 0 && count($errors) == 0){

 			if(Auth::access('supervisor'))
 			{
  
 				$instruction->delete($instructions->id);
 				if(file_exists($instructions->image)){
 					unlink($instructions->image);
 				}
 				$this->redirect('single_task/'.$id);
 			}
 		}

		$results = false;

		$data['row'] 		= $row;
 		$data['crumbs'] 	= $crumbs;
		$data['page_tab'] 	= $page_tab;
		$data['results'] 	= $results;
		$data['errors'] 	= $errors;
		$data['pager'] 		= $pager;
		$data['instruction'] 	= $instructions;

		$this->view('single-task',$data);
	}

	

}
