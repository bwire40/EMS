<?php

/**
 * Leaves Model
 */
class Leave_model extends Model
{
    protected $table = 'dep_leaves';

    protected $allowedColumns = [
        'leave_id',
        'branch_id',
        'department_id',
        'disabled',
        'date',
    ];

    protected $beforeInsert = [
        'make_branch_id',
    ];

    protected $afterSelect = [
        'get_leave',
    ];

    public function make_branch_id($data)
    {
        if (isset($_SESSION['USER']->branch_id)) {
            $data['branch_id'] = $_SESSION['USER']->branch_id;
        }
        return $data;
    }

    public function get_leave($data)
    {

        $leave = new User();
        foreach ($data as $key => $row) {
            // code...
            if (isset($row->leave_id)) {
                $result = $leave->where('leave_id', $row->leave_id);
                $data[$key]->leave = is_array($result) ? $result[0] : false;
            }
        }

        return $data;
    }
}