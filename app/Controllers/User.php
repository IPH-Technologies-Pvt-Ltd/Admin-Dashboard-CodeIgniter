<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class User extends BaseController
{
    public function index()
    {
        //
    }
    public function auth()
    {
        $session = session();
        $model = new UserModel();
        $email = $this->request->getVar('signin-email');
        $password = $this->request->getVar('signin-password');
        $data = $model->where('email', $email)->first();
        if ($data) {
            $pass = $data['password'];
            $verify_pass = password_verify($password, $pass);
            if ($verify_pass) {
                $ses_data = [
                    'id'       => $data['id'],
                    'name'     => $data['name'],
                    'email'    => $data['email'],
                    'adm_logged_in'     => 'admin',
                ];
                $session->set($ses_data);
                return redirect()->to('admin/dashboard');
            } else {
                $session->setFlashdata('msg', 'Wrong Password');
                return redirect()->to('/admin');
            }
        } else {
            $session->setFlashdata('msg', 'Email not Found');
            return redirect()->to('/admin');
        }
    }
    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/admin');
    }
}
