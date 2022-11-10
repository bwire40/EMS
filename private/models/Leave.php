<?php

/**
 * Leave Model
 */
class Leave extends Model
{

    protected $allowedColumns = [
        'fname',
        'lname',
        'user_id',
        'leave_type',
        'email',
        'phone',
        'rank',
        'start_date',
        'end_date',
        'branch_id',
        'details',
        'status'
    ];

    protected $beforeInsert = [
        'make_leave_id',
        'make_branch_id',
    ];


    public function validate($DATA, $id = '')
    {
        $this->errors = array();

        //check for firstname
        if (empty($DATA['fname']) || !preg_match('/^[a-zA-Z]+$/', $DATA['fname'])) {
            $this->errors['fname'] = "Only letters allowed in firstname";
        }
        //check for firstname
        if (empty($DATA['lname']) || !preg_match('/^[a-zA-Z]+$/', $DATA['lname'])) {
            $this->errors['lname'] = "Only letters allowed in lastname";
        }
        //check for user id
        if (empty($DATA['user_id']) || !preg_match('/^[a-zA-Z.]+$/', $DATA['user_id'])) {
            $this->errors['user_id'] = "Only letters and . character allowed in Employee Id";
        }

        //check for email
        if (empty($DATA['email']) || !filter_var($DATA['email'], FILTER_VALIDATE_EMAIL)) {
            $this->errors['email'] = "Email is not valid";
        }

        //check for phone
        if (isset($DATA['phone'])) {
            //check for phone length
            if (strlen($DATA['phone']) < 8) {
                $this->errors['phone'] = "Phone Number must be at least 15 characters long";
            }
        }

        //check for leave type
        $leave_types = ['vacation', 'quitting', 'sick', 'other'];
        if (empty($DATA['leave_type']) || !in_array($DATA['leave_type'], $leave_types)) {
            $this->errors['leave_type'] = "Gender is not valid";
        }

        //check for ranks
        $ranks = ['employee', 'reception', 'supervisor', 'admin', 'super_admin'];
        if (empty($DATA['rank']) || !in_array($DATA['rank'], $ranks)) {
            $this->errors['rank'] = "Rank is not valid";
        }


        if (count($this->errors) == 0) {
            return true;
        }

        return false;
    }

    public function make_leave_id($data)
    {
        $data['user_id'] = strtolower($data['leave_type']);

        while ($this->where('user_id', $data['user_id'])) {
            $data['user_id'] .= rand(10, 9999);
        }

        return $data;
    }


    public function make_branch_id($data)
    {
        if (isset($_SESSION['USER']->branch_id)) {
            $data['branch_id'] = $_SESSION['USER']->branch_id;
        }
        return $data;
    }
}