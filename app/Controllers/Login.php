<?php

namespace App\Controllers;

use App\Libraries\Auth;

class Login extends BaseController
{
    public function new()
    {
        return view('login/new');
    }

    public function create()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $auth = new Auth();

        if ($auth->login($email, $password)) {
            return redirect()->to('/tasks')->with('info', 'Welcome back!');
        }

        return redirect()->back()->with('warning', 'Invalid credentials');
    }

    public function logout()
    {
        $auth = new Auth();
        $auth->logout();

        return redirect()->to('/')->with('info', 'You have been logged out.');
    }
}
