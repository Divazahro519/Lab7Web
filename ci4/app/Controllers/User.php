<?php

namespace App\Controllers;

use App\Models\UserModel;

class User extends BaseController
{
    // == PROSES LOGIN ==
    public function login()
    {
        $session = session();
        $data = [];

        if ($this->request->is('post')) {
            
            $userModel = new UserModel();
            $emailInput = $this->request->getPost('email');
            $passwordInput = $this->request->getPost('password');

            // Tetap mencari berdasarkan kolom: useremail
            $user = $userModel->where('useremail', $emailInput)->first();

            if ($user) {
                // Verifikasi password dari kolom: userpassword
                if (password_verify($passwordInput, $user['userpassword'])) {
                    
                    // SINKRONISASI SESSION KEY DENGAN AUTH FILTER
                    $sessionData = [
                        'id_user'   => $user['id'],
                        'username'  => $user['username'], 
                        'email'     => $user['useremail'],
                        'logged_in' => true, // <-- DIUBAH JADI logged_in AGAR DIKENALI FILTER
                    ];
                    $session->set($sessionData);

                    // Sukses tembus, dialihkan ke halaman utama admin
                    return redirect()->to('admin/artikel');

                } else {
                    $session->setFlashdata('error', 'Password yang Anda masukkan salah.');
                    return redirect()->to('user/login');
                }
            } else {
                $session->setFlashdata('error', 'Email tidak terdaftar dalam sistem.');
                return redirect()->to('user/login');
            }
        }

        $data['title'] = "Login Administrator";
        return view('user/login', $data);
    }

    // == HALAMAN & PROSES REGISTRASI ==
    public function register()
    {
        helper(['form']);
        $data = [];

        if ($this->request->is('post')) {
            
            $rules = [
                'username' => 'required|alpha_numeric|min_length[3]|is_unique[user.username]',
                'email'    => 'required|valid_email|is_unique[user.useremail]',
                'password' => 'required|min_length[5]',
                'confirm_password' => 'matches[password]'
            ];

            if ($this->validate($rules)) {
                $userModel = new UserModel(); 
                
                $userModel->save([
                    'username'     => $this->request->getPost('username'),
                    'useremail'    => $this->request->getPost('email'),
                    'userpassword' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                ]);

                session()->setFlashdata('success', 'Registrasi berhasil! Silakan login.');
                return redirect()->to('user/login');
            } else {
                $data['validation'] = $this->validator;
            }
        }

        $data['title'] = "Register Admin Baru";
        return view('user/register', $data);
    }

    // == PROSES LOGOUT ==
    public function logout()
    {
        session()->destroy();
        return redirect()->to('user/login');
    }
}