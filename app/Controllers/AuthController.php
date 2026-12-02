<?php

namespace App\Controllers;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->has('alma_user')) {
            return redirect()->to(base_url('dashboard'));
        }

        return view('auth/login', [
            'pageTitle'    => 'Masuk ke Workspace ALMA',
            'demoAccounts' => $this->userModel->getActiveDemoAccounts(),
        ]);
    }

    public function attemptLogin()
    {
        $identity = trim((string) $this->request->getPost('identity'));
        $password = (string) $this->request->getPost('password');

        if ($identity === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Username/Email dan kata sandi wajib diisi.');
        }

        $user = $this->userModel->findByIdentityWithRole($identity);

        if (! $user || ! password_verify($password, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Kredensial tidak valid. Periksa kembali username/email dan kata sandi Anda.');
        }

        if ((int) $user['is_active'] !== 1) {
            return redirect()->back()->withInput()->with('error', 'Akun Anda sedang dinonaktifkan. Hubungi Kepala Laboratorium.');
        }

        $this->userModel->update((int) $user['id'], [
            'last_login_at' => date('Y-m-d H:i:s'),
        ]);

        $payload = $this->userModel->buildSessionPayload($user);
        session()->regenerate();
        session()->set('alma_user', $payload);

        return redirect()->to(base_url('dashboard'))
            ->with('success', 'Selamat datang kembali, ' . $payload['greeting_name'] . '!');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'))
            ->with('success', 'Anda telah berhasil keluar dari sesi ALMA.');
    }
}
