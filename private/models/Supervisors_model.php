<?php

/**
 * Lecturers Model
 */
class Supervisors_model extends Model
{
    protected $table = 'dept_supervisors';

	protected $allowedColumns = [
        'user_id',
        'branch_id',
        'department_id',
        'disabled',
        'date',
    ];

    protected $beforeInsert = [
        'make_branch_id',
    ];

    protected $afterSelect = [
        'get_user',
    ];

    public function make_branch_id($data)
    {
        if(isset($_SESSION['USER']->branch_id)){
            $data['branch_id'] = $_SESSION['USER']->branch_id;
        }
        return $data;
    }

    public function get_user($data)
    {
        
        $user = new User();
        foreach ($data as $key => $row) {
            // code...
            if(isset($row->user_id)){
                $result = $user->where('user_id',$row->user_id);
                $data[$key]->user = is_array($result) ? $result[0] : false;
            }
        }
       
        return $data;
    }

    

 
}