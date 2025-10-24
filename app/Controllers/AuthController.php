<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function register()
    {
        return view('auth/register');
    }

    public function saveRegister()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'full_name' => 'required|min_length[3]',
            'email'     => 'required|valid_email|is_unique[users.email]',
            'password'  => 'required|min_length[6]',
            'user_image' => 'uploaded[user_image]|is_image[user_image]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $file = $this->request->getFile('user_image');
        $newName = $file->getRandomName();
        $file->move('uploads/users', $newName);

        $userModel = new UserModel();

        $userModel->insert([
            'full_name'     => $this->request->getPost('full_name'),
            'email'         => $this->request->getPost('email'),
            'password_hash' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'user_image'    => $newName
        ]);

        return redirect()->to('/login')->with('success', 'Account created!');
    }

    public function login()
    {
        return view('auth/login');
    }

    public function checkLogin()
    {
        $userModel = new UserModel();

        $user = $userModel->where('email', $this->request->getPost('email'))->first();

        if ($user && password_verify($this->request->getPost('password'), $user['password_hash'])) {
            session()->set([
                'user_id'   => $user['id'],
                'full_name' => $user['full_name'],
                'email'     => $user['email'],
                'user_image'=> $user['user_image'],
                'logged_in' => true
            ]);

            return redirect()->to('/users');
        }

        return redirect()->back()->with('error', 'Invalid email or password.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
