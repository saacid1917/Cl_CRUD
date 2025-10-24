<?php

namespace App\Controllers;
use App\Models\UserModel;

class Home extends BaseController
{
    public function index()
{
    $model = new \App\Models\UserModel();
    $data['users'] = $model->findAll();

    echo view('/inc/header');
    echo view('home', $data);
    echo view('/inc/footer');
}
    public function create()
    {
        $model = new UserModel();
        $model->insert([
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
        ]);
        session()->setFlashdata('success', 'User added successfully.');
        return redirect()->to('/');
    }

    public function update()
    {
        $model = new UserModel();
        $id = $this->request->getPost('updateId');
        $model->update($id, [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
        ]);
        session()->setFlashdata('success', 'User updated successfully.');
        return redirect()->to('/');
    }

    public function delete($id)
    {
        $model = new UserModel();
        $model->delete($id);
        session()->setFlashdata('success', 'User deleted successfully.');
        return redirect()->to('/');
    }
}
