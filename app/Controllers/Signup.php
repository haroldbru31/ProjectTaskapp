<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Libraries\Auth;

class Signup extends BaseController
{
    public function new()
    {
        return view('signup/new');
    }

    public function create()
    {
        $userModel = new UserModel();

        $userData = [
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password_hash' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ];

        $userModel->insert($userData);

        $auth = new Auth();
        $auth->login($userData['email'], $this->request->getPost('password'));

        session()->setFlashdata('name', $userData['name']);

        return redirect()
            ->to('/signup/success')
            ->with('info', 'Account created successfully!');
    }

    public function success()
    {
        $name = session()->getFlashdata('name');
        
        return view('signup/success', ['name' => $name]);
    }
}
