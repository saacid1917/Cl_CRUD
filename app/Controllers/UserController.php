<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class UserController extends BaseController
{
    public function register()
    {
        return view('auth/register'); // ✅ view path fixed
    }

    public function save()
    {
        $validation = \Config\Services::validation();
        $rules = [
            'first_name' => 'required|alpha',
            'last_name'  => 'required|alpha',
            'email'      => 'required|valid_email|is_unique[users.email]',
            'password'   => [
                'rules' => 'required|min_length[6]|regex_match[/^(?=.*[A-Za-z])(?=.*\d).+$/]',
                'errors' => [
                    'regex_match' => 'Password must contain at least one letter and one number.'
                ]
            ],
            'photo'      => 'uploaded[photo]|is_image[photo]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $file = $this->request->getFile('photo');
        $imageName = $file->getRandomName();
        $file->move('uploads/users/', $imageName);

        $data = [
            'first_name' => $this->request->getPost('first_name'),
            'last_name'  => $this->request->getPost('last_name'),
            'email'      => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'photo'      => $imageName
        ];

        $userModel = new UserModel();
        $userModel->save($data);

        // Stay on register and show SweetAlert
        return redirect()->to('register')->with('success', 'Your account is registered!');
    }

    public function login()
    {
        return view('auth/login'); // ✅ view path fixed
    }

    public function check()
{
    $email = $this->request->getPost('email');
    $password = $this->request->getPost('password');

    $userModel = new UserModel();
    $user = $userModel->where('email', $email)->first();

    if ($user && $password === $user['password']) { // Check if password matches
        session()->set([
            'user_id'    => $user['id'],
            'user_name'  => $user['first_name'] . ' ' . $user['last_name'],
            'user_photo' => $user['photo'],
            'logged_in'  => true
        ]);
        return redirect()->to('dashboard');
    } else {
        // Set error message if login fails
        session()->setFlashdata('error', 'Invalid email or password');
        return redirect()->back()->withInput(); // Go back with input
    }
}


    public function dashboard()
{
    if (!session()->get('logged_in')) {
        return redirect()->to('login');
    }

    $userModel = new UserModel();

    // Exclude the currently logged-in user
    $currentUserId = session()->get('user_id');
    $data['users'] = $userModel->where('id !=', $currentUserId)->findAll();

    return view('auth/dashboard', $data);
}


    public function logout()
    {
        session()->destroy();
        return redirect()->to('login');
    }
}
