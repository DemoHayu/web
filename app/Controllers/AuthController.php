<?php namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class AuthController extends Controller
{
    // --- METHOD REGISTRASI (GET) ---
    public function register()
    {
        // Tampilkan view/form registrasi
        return view('auth/register');
    }

    // --- METHOD SAVE REGISTRASI (POST) ---
    public function save()
    {
        $model = new UserModel();
        
        $data = [
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'role'     => 'admin' 
        ];

        // 1. Validasi Data
        if (! $model->validate($data)) {
            session()->setFlashdata('errors', $model->errors());
            return redirect()->back()->withInput();
        }

        // 2. Simpan Data (Password di-hash otomatis oleh UserModel)
        $model->save($data);
        
        // 3. Auto-login dan redirect ke Home
        $id   = $model->getInsertID();
        $user = $model->find($id);
        if ($user) {
            session()->set([
                'user_id'    => $user['id'],
                'username'   => $user['username'],
                'email'      => $user['email'],
                'role'       => $user['role'],
                'isLoggedIn' => true,
            ]);
        }
        session()->setFlashdata('success', 'Registrasi berhasil. Selamat datang!');
        return redirect()->to(base_url('admin'));
    }
    
    // --- METHOD LOGIN (GET) ---
    public function login()
    {
        // Tampilkan view form login
        return view('auth/login');
    }

    // --- METHOD AUTHENTICATE LOGIN (POST) ---
    public function authenticate()
    {
        $model = new UserModel();
        $usernameOrEmail = $this->request->getPost('username_email');
        $password = $this->request->getPost('password');

        // Cari pengguna berdasarkan username atau email
        $user = $model->where('username', $usernameOrEmail)
                      ->orWhere('email', $usernameOrEmail)
                      ->first();

        if ($user) {
            // Verifikasi Password 
            if (password_verify($password, $user['password'])) {
                
                // --- Poin Kunci: Manajamen Sesi ---
                $sessionData = [
                    'user_id'    => $user['id'],
                    'username'   => $user['username'],
                    'email'      => $user['email'],
                    'role'       => $user['role'], // Simpan peran (pelanggan/admin)
                    'isLoggedIn' => TRUE
                ];
                session()->set($sessionData);

                session()->setFlashdata('success', 'Login berhasil!');
                
                // Setelah login, arahkan ke halaman Admin
                return redirect()->to(base_url('admin'));

            } else {
                session()->setFlashdata('error', 'Kata sandi salah.');
                return redirect()->back()->withInput();
            }
        } else {
            session()->setFlashdata('error', 'Username atau Email tidak ditemukan.');
            return redirect()->back()->withInput();
        }
    }
    
    // --- METHOD LOGOUT (GET) ---
    public function logout()
    {
        // Hancurkan semua data sesi
        session()->destroy();
        
        session()->setFlashdata('success', 'Anda berhasil keluar.');
        return redirect()->to(base_url('login'));
    }
}
