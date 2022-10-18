<?php

/**
 * tasks Model
 */
class Tasks_model extends Model
{
    protected $table = 'tasks';

	protected $allowedColumns = [
        'task',
        'date',
        'department_id',
        'description',
        'disabled',
    ];

    protected $beforeInsert = [
        'make_branch_id',
        'make_task_id',
        'make_user_id',
    ];

    protected $afterSelect = [
        'get_user',
        'get_department',
    ];


    public function validate($DATA)
    {
        $this->errors = array();

        //check for task name
        if(empty($DATA['task']) || !preg_match('/^[a-z A-Z0-9]+$/', $DATA['task']))
        {
            $this->errors['task'] = "Only letters & numbers allowed in task name";
        }
 
        if(count($this->errors) == 0)
        {
            return true;
        }

        return false;
    }

    public function make_branch_id($data)
    {
        if(isset($_SESSION['USER']->branch_id)){
            $data['branch_id'] = $_SESSION['USER']->branch_id;
        }
        return $data;
    }

    public function make_user_id($data)
    {
        if(isset($_SESSION['USER']->user_id)){
            $data['user_id'] = $_SESSION['USER']->user_id;
        }
        return $data;
    }

    public function make_task_id($data)
    {
        
        $data['task_id'] = random_string(60);
        return $data;
    }

    public function get_user($data)
    {
        
        $user = new User();
        foreach ($data as $key => $row) {
            // code...
            if(!empty($row->user_id)){
                $result = $user->where('user_id',$row->user_id);
                $data[$key]->user = is_array($result) ? $result[0] : false;
            }
        }
       
        return $data;
    }

    public function get_department($data)
    {
        
        $department = new Departments_model();
        foreach ($data as $key => $row) {
            // code...
            if(!empty($row->department_id)){

                $result = $department->where('department_id',$row->department_id);
                $data[$key]->department = is_array($result) ? $result[0] : false;
            }
        
        }
       
        return $data;
    }


    public function get_taken_task($task_id,$user_id)
    {

        $db = new Database();
        $arr = ['task_id'=>$task_id,'user_id'=>$user_id];

        $res = $db->query("select * from answered_tasks where task_id = :task_id && user_id = :user_id limit 1",$arr);
    
        if(is_array($res))
        {
            return $res[0];
        }
        return false;
    }


    public function get_to_mark_count()
    {

        $task = new tasks_model();
        if(Auth::access('admin')){

            $query = "select * from answered_tasks where task_id in (select task_id from tasks where branch_id = :branch_id) && submitted = 1 && marked = 0 && year(date) = :branch_year";
            $arr['branch_id'] = Auth::getbranch_id();
            $arr['branch_year'] = !empty($_SESSION['branch_year']->year) ? $_SESSION['branch_year']->year : date("Y",time());

            $to_mark = $task->query($query,$arr);
        }else{

            $mytable = "dept_supervisors";
            $arr['user_id'] = Auth::getUser_id();
            $arr['branch_year'] = !empty($_SESSION['branch_year']->year) ? $_SESSION['branch_year']->year : date("Y",time());

            $query = "select * from answered_tasks where task_id in (select task_id from tasks where department_id in (SELECT department_id FROM `dept_supervisors` WHERE user_id = :user_id)) && submitted = 1 && marked = 0 && year(date) = :branch_year";
            $to_mark = $task->query($query,$arr);
      
        }
 
        if($to_mark){
            return count($to_mark);
        }

        return 0;
    }

 
}