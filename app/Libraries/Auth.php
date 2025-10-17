<?php

namespace App\Libraries;

class Auth
{
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new \App\Models\UserModel();
        $this->session = session();
    }

    public function login(string $email, string $password): bool
    {
        $user = $this->userModel->findByEmail($email);

        if (!$user || !$user->verifyPassword($password)) {
            return false;
        }

        $this->session->set([
            'user_id'   => $user->id,
            'user_name' => $user->name,
        ]);

        return true;
    }

    public function logout(): void
    {
        $this->session->remove(['user_id', 'user_name']);
    }

    public function currentUser()
    {
        if (!$this->session->has('user_id')) return null;

        return $this->userModel->find($this->session->get('user_id'));
    }

    public function isLoggedIn(): bool
    {
        return $this->session->has('user_id');
    }
}

