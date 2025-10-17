<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\Task;

class TaskModel extends Model
{
    protected $table = 'task';
    protected $primaryKey = 'id';
    protected $returnType = Task::class;
    protected $allowedFields = ['title','description', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'description' => 'required'
    ];

    protected $validationMessages = [
        'description' => [
            'required' => 'Please enter a description'
        ]
    ];

    protected $beforeInsert = ['attachCurrentUser'];

    protected function attachCurrentUser(array $data)
    {
        $auth = service('auth');
        $user = $auth->currentUser();

        if ($user && ! isset($data['data']['user_id'])) {
            $data['data']['user_id'] = $user->id;
        }

        return $data;
    }

    public function getTaskByUser($userId, $perPage = 5)
    {
        return $this->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->paginate($perPage);
    }
}