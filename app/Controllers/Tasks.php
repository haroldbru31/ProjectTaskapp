<?php

namespace App\Controllers;

use App\Models\TaskModel;
use App\Entities\Task;
use App\Libraries\Auth;

class Tasks extends BaseController
{
    public function index()
    {
        $auth = new Auth();
        $user = $auth->currentUser();

        if (! $user) {
            return redirect()->to('/login')->with('warning', 'Please log in first.');
        }

        $taskModel = new TaskModel();

        $order = $this->request->getGet('order') ?? 'DESC';

        $data = [
            'tasks' => $taskModel->where('user_id', $user->id)
                                 ->orderBy('created_at', $order)
                                 ->paginate(5),
            'pager' => $taskModel->pager,
            'user'  => $user,
            'order' => $order,
        ];

        return view('tasks/index', $data);
    }

    public function show($id)
    {
        $model = new \App\Models\TaskModel();
        $task = $model->find($id);

        if (! $task) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Task not found");
        }

        $auth = new \App\Libraries\Auth();
        $user = $auth->currentUser();

        if ($task->user_id != $user->id) {
            return redirect()->to('/tasks')->with('warning', 'You are not authorized to view this task.');
        }

        return view('tasks/show', ['task' => $task]);
    }

    public function new()
    {
        return view('tasks/new');
    }

    public function create()
    {
        $task = new Task($this->request->getPost());
        $model = new TaskModel();

        if ($model->insert($task)) {
            return redirect()
                ->to("/tasks")
                ->with('info', 'Task created successfully');
        }

        return redirect()
            ->back()
            ->with('errors', $model->errors())
            ->with('warning', 'Invalid data')
            ->withInput();
    }

    public function edit($id)
    {
        $model = new TaskModel();
        $task = $model->find($id);

        if (! $task) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Task not found");
        }

        return view('tasks/edit', ['task' => $task]);
    }

    public function update($id)
    {
        $model = new TaskModel();
        $task = $model->find($id);

        if (! $task) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Task not found");
        }

        $task->fill($this->request->getPost());

        if (! $task->hasChanged()) {
            return redirect()->to('/tasks')->with('info', 'Task updated.');
        }

        if ($model->save($task)) {

        return redirect()->back()->with('errors', $model->errors());
        }
    }

    public function delete($id)
    {
        $model = new TaskModel();

        if ($model->delete($id)) {
            return redirect()->to('/tasks')->with('info', 'Task deleted successfully');
        }

        return redirect()->back()->with('warning', 'Unable to delete task');
    }
}
