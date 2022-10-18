<?php

/**
 * Answers Model
 */
class Answers_model extends Model
{
    protected $table = 'answers';

	protected $allowedColumns = [
        'user_id',
        'instruction_id',
        'date',
        'task_id',
        'answer',
        'task_mark',
        'task_comment',
    ];

    protected $beforeInsert = [];

    protected $afterSelect = [];


    public function validate($DATA)
    {
        $this->errors = array();

        if(count($this->errors) == 0)
        {
            return true;
        }

        return false;
    }
 
}