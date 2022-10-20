<?php 

function get_var($key,$default = "",$method = "post")
{

	$data = $_POST;
	if($method == "get")
	{
		$data = $_GET;
	}

	if(isset($data[$key]))
	{
		return $data[$key];
	}

	return $default;
}

function get_select($key,$value)
{
	if(isset($_POST[$key]))
	{
		if($_POST[$key] == $value)
		{
			return "selected";
		}
	}

	return "";
}

function esc($var)
{
	return htmlspecialchars($var);
}

function random_string($length)
{
    $array = array(0,1,2,3,4,5,6,7,8,9,'a','b','c','d','e','f','g','h','i','j','k','l','m','n','o','p','q','r','s','t','u','v','w','x','y','z','A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z');
    $text = "";

    for($x = 0; $x < $length; $x++)
    {

        $random = rand(0,61);
        $text .= $array[$random];
    }

    return $text;
}

function get_date($date)
{

	return date("jS M, Y",strtotime($date));
}

function show($data)
{
	echo "<pre>";
	print_r($data);
	echo "</pre>";
}

function get_image($image,$gender = 'male')
{
	if(!file_exists($image)){
 		$image = ASSETS.'/user_female.jpg';
 		if($gender == 'male'){
 			$image = ASSETS.'/user_male.jpg';
 		}
 	}else
 	{
 		$class = new Image();
 		$image = ROOT . "/" . $class->profile_thumb($image);
 	}

 	return $image;
}

function views_path($view)
{
	if(file_exists("../private/views/" . $view . ".inc.php"))
	{
		return ("../private/views/" . $view . ".inc.php");
	}else{
		return ("../private/views/404.view.php");
	}
}


function upload_image($FILES)
{
	if(count($FILES) > 0)
	{

		//we have an image
		$allowed[] = "image/jpeg";
		$allowed[] = "image/png";

		if($FILES['image']['error'] == 0 && in_array($FILES['image']['type'], $allowed))
		{
			$folder = "uploads/";
			if(!file_exists($folder)){
				mkdir($folder,0777,true);
			}
			$destination = $folder . time() . "_" . $FILES['image']['name'];
			move_uploaded_file($FILES['image']['tmp_name'], $destination);
			return $destination;
		}
		
	}

	return false;
}

function has_taken_task($task_id)
{

	return "No";
}

function can_take_task($my_task_id)
{
	$department = new Departments_model();
	$mytable = "dept_employees";
	if(Auth::getRank() != "employee"){
		return false;
	}
	
	$query = "select * from $mytable where user_id = :user_id && disabled = 0";
	$data['emp_departments'] = $department->query($query,['user_id'=>Auth::getUser_id()]);

	$data['employee_departments'] = array();
	if($data['emp_departments']){
		foreach ($data['emp_departments'] as $key => $arow) {
			// code...
			$data['employee_departments'][] = $department->first('department_id',$arow->department_id);
		}
	}

	//collect class id's
	$department_ids = [];
	foreach ($data['employee_departments'] as $key => $department_row) {
		// code...
		$department_ids[] = $department_row->department_id;
	}
	
	$id_str = "'" . implode("','", $department_ids) . "'";
	$query = "select * from tasks where department_id in ($id_str)";

	$tasks_model = new Tasks_model();
	$tasks = $tasks_model->query($query);

	$my_tasks = array_column($tasks, 'task_id');
	if(in_array($my_task_id, $my_tasks)){
		return true;
	}
	return false;
}

    

function get_answer($saved_answers,$id)
{

    if(!empty($saved_answers)){

        foreach ($saved_answers as $row) {
            // code...
            if($id == $row->instruction_id)
            {
                return $row->answer;
            }
        }
    }

    return '';
}

function get_mark($saved_answers,$id)
{

    if(!empty($saved_answers)){

        foreach ($saved_answers as $row) {
            // code...
            if($id == $row->instruction_id)
            {
                return $row->task_mark;
            }
        }
    }

    return '';
}

function get_task_mark($saved_answers,$id)
{

    if(!empty($saved_answers)){

        foreach ($saved_answers as $row) {
            // code...
            if($id == $row->instruction_id)
            {
                return $row->task_mark;
            }
        }
    }

    return '';
}


function get_answer_percentage($task_id,$user_id)
{

	$instruction = new Instructions_model();
	$instructions = $instruction->query('select * from tasks_instructions where task_id = :task_id',['task_id'=>$task_id]);

	$answers = new Answers_model();
	$query = "select instruction_id,answer from answers where user_id = :user_id && task_id = :task_id ";
	$saved_answers = $answers->query($query,[
		'user_id' => $user_id,
		'task_id' => $task_id,
	]);

    $total_answer_count = 0;
    if(!empty($instructions))
    {
        foreach ($instructions as $instruction) {
            // code...
            $answer = get_answer($saved_answers,$instruction->id);
            if(trim($answer) != ""){
                $total_answer_count++;
            }
        }
    }

    if($total_answer_count > 0)
    {
        $total_instructions = count($instructions);

        return round(($total_answer_count / $total_instructions) * 100);
    }

    return 0;
}


function get_mark_percentage($task_id,$user_id)
{

	$instruction = new Instructions_model();
	$instructions = $instruction->query('select * from tasks_instructions where task_id = :task_id',['task_id'=>$task_id]);

	$answers = new Answers_model();
	$query = "select instruction_id,answer,task_mark from answers where user_id = :user_id && task_id = :task_id ";
	$saved_answers = $answers->query($query,[
		'user_id' => $user_id,
		'task_id' => $task_id,
	]);

    $total_answer_count = 0;
    if(!empty($instructions))
    {
        foreach ($instructions as $instruction) {
            // code...
            $answer = get_mark($saved_answers,$instruction->id);
            if(trim($answer) > 0){
                $total_answer_count++;
            }
        }
    }

    if($total_answer_count > 0)
    {
        $total_instructions = count($instructions);

        return round(($total_answer_count / $total_instructions) * 100);
    }

    return 0;
}


function get_score_percentage($task_id,$user_id)
{

	$instruction = new Instructions_model();
	$instructions = $instruction->query('select * from tasks_instructions where task_id = :task_id',['task_id'=>$task_id]);

	$answers = new Answers_model();
	$query = "select instruction_id,answer,task_mark from answers where user_id = :user_id && task_id = :task_id ";
	$saved_answers = $answers->query($query,[
		'user_id' => $user_id,
		'task_id' => $task_id,
	]);

    $total_answer_count = 0;
    if(!empty($instructions))
    {
        foreach ($instructions as $instruction) {
            // code...
            $answer = get_mark($saved_answers,$instruction->id);
            if(trim($answer) == 1){
                $total_answer_count++;
            }
        }
    }

    if($total_answer_count > 0)
    {
        $total_instructions = count($instructions);

        return round(($total_answer_count / $total_instructions) * 100);
    }

    return 0;
}

function get_unsubmitted_tasks()
{
	if(Auth::getRank() == "employee")
	{

		$tasks_department = new Tasks_model();
		$query = "select id from tasks where department_id in (select department_id from dept_employees where user_id = :user_id) and task_id not in (select task_id from taken_tasks where user_id = :user_id && submitted = 1) && disabled = 0";

		$data = $tasks_department->query($query,['user_id'=>Auth::getUser_id()]);

		if($data){
			return count($data);
		}
	}

	return 0;
}

function get_unsubmitted_tasks_row()
{
	if(Auth::getRank() == "employee")
	{
		$tasks_department = new Tasks_model();
		$query = "select task_id from tasks where department_id in (select department_id from dept_employees where user_id = :user_id) and task_id not in (select task_id from taken_tasks where user_id = :user_id && submitted = 1)";

		$data = $tasks_department->query($query,['user_id'=>Auth::getUser_id()]);

		if($data){
			return array_column($data,'task_id');
		}
	}

	return [];
}


function get_years()
{
	$arr = array();

	$db = new Database();
	$query = "select date from departments order by id asc limit 1";

	$row = $db->query($query);
	if($row){

		$year = date("Y",strtotime($row[0]->date));
		$arr[] = $year;

		$cur_year = date("Y",time());

		while ($year < $cur_year) {
			// code...
			$year += 1;
			$arr[] = $year;
		}

	}else{
		$arr[] = date("Y",time());
	}

	rsort($arr);
	return $arr;

}

switch_year();
function switch_year()
{
	if(!isset($_SESSION['BRANCH_YEAR']))
	{
		$_SESSION['BRANCH_YEAR'] = (object)[];
		$_SESSION['BRANCH_YEAR']->year = date("Y",time());
	}

	if(!empty($_GET['branch_year']))
	{
		$year = (int)$_GET['branch_year'];

		$_SESSION['BRANCH_YEAR']->year = $year;
	}
}

function add_get_vars()
{
	$text = '';
	if(!empty($_GET))
	{
		foreach ($_GET as $key => $value) {
			// code...
			if($key != "url"){
				$text .= "<input type='hidden' name='$key' value='$value' />";
			}
		}
	}

	return $text;
}

