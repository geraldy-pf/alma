<?php

namespace App\Controllers;

use App\Database\Seeds\AlmaSeeder;
use App\Models\BordaResultModel;
use App\Models\CriteriaModel;
use App\Models\RoleModel;
use Config\Database;

class SettingsController extends BaseController
{
    public function index()
    {
        $periodId = (int) ($this->activePeriod['id'] ?? 0);

        return $this->renderAlma('settings/index', [
            'activeMenu' => 'pengaturan',
            'pageTitle'  => 'Pengaturan',
            'breadcrumb' => 'Pengaturan',
            'roles'      => (new RoleModel())->getAllOrdered(),
            'users'      => $this->userModel->getAllWithRoleAndEval($periodId),
        ]);
    }

    public function updateProfile()
    {
        $userId       = (int) ($this->currentUser['id'] ?? 0);
        $fullName     = trim((string) $this->request->getPost('full_name'));
        $greetingName = trim((string) $this->request->getPost('greeting_name'));
        $email        = trim((string) $this->request->getPost('email'));
        $nipNim       = trim((string) $this->request->getPost('nip_nim'));
        $initials     = strtoupper(substr(trim((string) $this->request->getPost('initials')), 0, 4));
        $avatarColor  = in_array($this->request->getPost('avatar_color'), ['blue', 'amber', 'indigo', 'emerald', 'rose'], true)
            ? $this->request->getPost('avatar_color') : 'blue';

        if ($fullName === '' || $email === '') {
            return redirect()->back()->with('error', 'Nama lengkap dan email wajib diisi.');
        }

        if ($this->userModel->isEmailTakenByOther($email, $userId)) {
            return redirect()->back()->with('error', 'Email tersebut sudah digunakan oleh akun lain.');
        }

        if ($initials === '') {
            $parts    = preg_split('/\s+/', preg_replace('/[^A-Za-z\s]/', '', $fullName));
            $initials = strtoupper(substr($parts[0] ?? 'A', 0, 1) . substr($parts[1] ?? 'L', 0, 1));
        }

        $this->userModel->update($userId, [
            'full_name'     => $fullName,
            'greeting_name' => $greetingName ?: $fullName,
            'email'         => $email,
            'nip_nim'       => $nipNim ?: null,
            'initials'      => $initials,
            'avatar_color'  => $avatarColor,
        ]);

        return redirect()->to(base_url('pengaturan'))->with('success', 'Profil Anda berhasil diperbarui.');
    }

    public function updatePassword()
    {
        $userId      = (int) ($this->currentUser['id'] ?? 0);
        $oldPassword = (string) $this->request->getPost('current_password');
        $newPassword = (string) $this->request->getPost('new_password');
        $confirmPass = (string) $this->request->getPost('confirm_password');

        $user = $this->userModel->find($userId);
        if (! $user || ! password_verify($oldPassword, $user['password_hash'])) {
            return redirect()->back()->with('error', 'Kata sandi saat ini tidak sesuai.');
        }

        if (strlen($newPassword) < 6) {
            return redirect()->back()->with('error', 'Kata sandi baru minimal 6 karakter.');
        }

        if ($newPassword !== $confirmPass) {
            return redirect()->back()->with('error', 'Konfirmasi kata sandi baru tidak cocok.');
        }

        $this->userModel->update($userId, [
            'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
        ]);

        return redirect()->to(base_url('pengaturan'))->with('success', 'Kata sandi akun berhasil diperbarui.');
    }

    public function storePeriod()
    {
        $name         = trim((string) $this->request->getPost('name'));
        $academicYear = trim((string) $this->request->getPost('academic_year'));
        $semester     = $this->request->getPost('semester') === 'Genap' ? 'Genap' : 'Ganjil';
        $labName      = trim((string) $this->request->getPost('laboratory_name')) ?: 'Laboratorium Sistem Informasi';
        $quota        = max(1, (int) $this->request->getPost('quota'));
        $copyCriteria = (bool) $this->request->getPost('copy_criteria');

        if ($name === '' || $academicYear === '') {
            return redirect()->back()->with('error', 'Nama periode dan tahun akademik wajib diisi.');
        }

        $prevPeriod  = $this->activePeriod;
        $newPeriodId = $this->periodModel->createPeriodAndActivate([
            'name'            => $name,
            'academic_year'   => $academicYear,
            'semester'        => $semester,
            'laboratory_name' => $labName,
            'quota'           => $quota,
        ]);

        if ($copyCriteria && $prevPeriod) {
            (new CriteriaModel())->copyFromPeriod((int) $prevPeriod['id'], $newPeriodId);
        }

        session()->set('active_period_id', $newPeriodId);

        return redirect()->to(base_url('pengaturan'))->with('success', "Periode seleksi baru ({$name}) berhasil dibuat dan diaktifkan.");
    }

    public function updatePeriod(int $id)
    {
        $name         = trim((string) $this->request->getPost('name'));
        $academicYear = trim((string) $this->request->getPost('academic_year'));
        $semester     = $this->request->getPost('semester') === 'Genap' ? 'Genap' : 'Ganjil';
        $labName      = trim((string) $this->request->getPost('laboratory_name'));
        $quota        = max(1, (int) $this->request->getPost('quota'));

        if ($name === '') {
            return redirect()->back()->with('error', 'Nama periode wajib diisi.');
        }

        $this->periodModel->update($id, [
            'name'            => $name,
            'academic_year'   => $academicYear,
            'semester'        => $semester,
            'laboratory_name' => $labName,
            'quota'           => $quota,
        ]);

        return redirect()->to(base_url('pengaturan'))->with('success', 'Pengaturan periode seleksi berhasil disimpan.');
    }

    public function activatePeriod(int $id)
    {
        $period = $this->periodModel->find($id);
        if (! $period) {
            return redirect()->back()->with('error', 'Periode tidak ditemukan.');
        }

        $this->periodModel->setPrimaryActive($id);
        session()->set('active_period_id', $id);

        return redirect()->to(base_url('pengaturan'))->with('success', "Periode {$period['name']} ditetapkan sebagai periode aktif utama.");
    }

    public function storeUser()
    {
        $roleId      = (int) $this->request->getPost('role_id');
        $username    = strtolower(trim((string) $this->request->getPost('username')));
        $email       = strtolower(trim((string) $this->request->getPost('email')));
        $fullName    = trim((string) $this->request->getPost('full_name'));
        $greeting    = trim((string) $this->request->getPost('greeting_name'));
        $nipNim      = trim((string) $this->request->getPost('nip_nim'));
        $initials    = strtoupper(substr(trim((string) $this->request->getPost('initials')), 0, 4));
        $avatarColor = trim((string) $this->request->getPost('avatar_color')) ?: 'blue';
        $password    = (string) $this->request->getPost('password');

        if ($username === '' || $email === '' || $fullName === '' || strlen($password) < 6) {
            return redirect()->back()->with('error', 'Username, Email, Nama Lengkap, dan Password (min 6 karakter) wajib diisi.');
        }

        if ($this->userModel->isUsernameOrEmailTaken($username, $email)) {
            return redirect()->back()->with('error', 'Username atau Email sudah terdaftar.');
        }

        if ($initials === '') {
            $initials = strtoupper(substr($fullName, 0, 2));
        }

        $this->userModel->insert([
            'role_id'       => $roleId,
            'username'      => $username,
            'email'         => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'full_name'     => $fullName,
            'greeting_name' => $greeting ?: $fullName,
            'nip_nim'       => $nipNim ?: null,
            'initials'      => $initials,
            'avatar_color'  => $avatarColor,
            'is_active'     => 1,
        ]);

        return redirect()->to(base_url('pengaturan'))->with('success', "Akun pengambil keputusan {$fullName} berhasil ditambahkan.");
    }

    public function updateUser(int $id)
    {
        $user = $this->userModel->find($id);
        if (! $user) {
            return redirect()->back()->with('error', 'Akun pengguna tidak ditemukan.');
        }

        $roleId      = (int) $this->request->getPost('role_id');
        $fullName    = trim((string) $this->request->getPost('full_name'));
        $greeting    = trim((string) $this->request->getPost('greeting_name'));
        $email       = strtolower(trim((string) $this->request->getPost('email')));
        $nipNim      = trim((string) $this->request->getPost('nip_nim'));
        $initials    = strtoupper(substr(trim((string) $this->request->getPost('initials')), 0, 4));
        $avatarColor = trim((string) $this->request->getPost('avatar_color')) ?: 'blue';
        $isActive    = ((int) $id === (int) $this->currentUser['id']) ? 1 : ((int) $this->request->getPost('is_active') ? 1 : 0);
        $newPass     = trim((string) $this->request->getPost('new_password'));

        $data = [
            'role_id'       => $roleId ?: $user['role_id'],
            'full_name'     => $fullName ?: $user['full_name'],
            'greeting_name' => $greeting ?: $fullName,
            'email'         => $email ?: $user['email'],
            'nip_nim'       => $nipNim ?: null,
            'initials'      => $initials ?: $user['initials'],
            'avatar_color'  => $avatarColor,
            'is_active'     => $isActive,
        ];

        if ($newPass !== '') {
            if (strlen($newPass) < 6) {
                return redirect()->back()->with('error', 'Password baru minimal 6 karakter.');
            }
            $data['password_hash'] = password_hash($newPass, PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $data);

        return redirect()->to(base_url('pengaturan'))->with('success', "Data akun {$data['full_name']} berhasil diperbarui.");
    }

    public function unlockEvaluation(int $evaluatorId)
    {
        $periodId = (int) ($this->activePeriod['id'] ?? 0);
        $this->evaluationModel->reopenEvaluator($periodId, $evaluatorId);

        if (in_array($this->activePeriod['status'] ?? '', ['konsensus', 'dipublikasikan'], true)) {
            $this->periodModel->update($periodId, ['status' => 'penilaian']);
            (new BordaResultModel())->deleteByPeriod($periodId);
        }

        return redirect()->to(base_url('pengaturan'))->with('success', 'Status penilaian berhasil dibuka kembali menjadi Draft.');
    }

    public function resetDemo()
    {
        $seeder = Database::seeder();
        $seeder->call(AlmaSeeder::class);
        session()->set('active_period_id', 1);

        return redirect()->to(base_url('dashboard'))->with('success', 'Data demonstrasi ALMA berhasil di-reset ke kondisi awal (2 dari 3 penilai selesai).');
    }
}
