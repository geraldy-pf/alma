<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;
use App\Models\CandidateModel;
use App\Models\MooraResultModel;

class CandidateController extends BaseController
{
    protected CandidateModel $candidateModel;

    public function __construct()
    {
        $this->candidateModel = new CandidateModel();
    }

    public function index()
    {
        $periodId   = (int) ($this->activePeriod['id'] ?? 0);
        $candidates = $this->candidateModel->getByPeriodWithCreator($periodId);

        return $this->renderAlma('candidates/index', [
            'activeMenu' => 'kandidat',
            'pageTitle'  => 'Data Kandidat',
            'breadcrumb' => 'Data Kandidat',
            'candidates' => $candidates,
            'nextCode'   => $this->candidateModel->generateNextCode($candidates),
            'isLocked'   => ($this->activePeriod['status'] ?? '') === 'dipublikasikan',
        ]);
    }

    public function store()
    {
        $periodId = (int) ($this->activePeriod['id'] ?? 0);
        if (($this->activePeriod['status'] ?? '') === 'dipublikasikan') {
            return redirect()->back()->with('error', 'Keputusan periode ini telah dipublikasikan. Buka kunci publikasi terlebih dahulu untuk menambah kandidat.');
        }

        $code    = strtoupper(trim((string) $this->request->getPost('code')));
        $nim     = trim((string) $this->request->getPost('nim'));
        $name    = trim((string) $this->request->getPost('full_name'));
        $prodi   = trim((string) $this->request->getPost('study_program')) ?: 'Teknik Informatika';
        $sem     = max(1, min(14, (int) $this->request->getPost('semester')));
        $ipk     = max(0.0, min(4.0, (float) str_replace(',', '.', (string) $this->request->getPost('ipk'))));
        $email   = trim((string) $this->request->getPost('email'));
        $phone   = trim((string) $this->request->getPost('phone'));
        $courses = trim((string) $this->request->getPost('preferred_courses'));
        $notes   = trim((string) $this->request->getPost('experience_notes'));
        $status  = in_array($this->request->getPost('status'), ['aktif', 'nonaktif'], true)
            ? $this->request->getPost('status') : 'aktif';

        if ($code === '' || $nim === '' || $name === '') {
            return redirect()->back()->withInput()->with('error', 'Kode kandidat, NIM, dan Nama Lengkap wajib diisi.');
        }

        if ($this->candidateModel->existsCodeInPeriod($periodId, $code)) {
            return redirect()->back()->withInput()->with('error', "Kode kandidat {$code} sudah terdaftar pada periode ini.");
        }

        if ($this->candidateModel->existsNimInPeriod($periodId, $nim)) {
            return redirect()->back()->withInput()->with('error', "NIM {$nim} sudah terdaftar pada periode ini.");
        }

        $this->candidateModel->insert([
            'period_id'         => $periodId,
            'code'              => $code,
            'nim'               => $nim,
            'full_name'         => $name,
            'study_program'     => $prodi,
            'semester'          => $sem,
            'ipk'               => $ipk,
            'email'             => $email ?: null,
            'phone'             => $phone ?: null,
            'preferred_courses' => $courses ?: null,
            'experience_notes'  => $notes ?: null,
            'status'            => $status,
            'created_by'        => $this->currentUser['id'],
        ]);

        if ($status === 'aktif') {
            $this->evaluationModel->reopenCompletedInPeriod($periodId);
            if (($this->activePeriod['status'] ?? '') === 'konsensus') {
                $this->periodModel->update($periodId, ['status' => 'penilaian']);
            }
        }

        (new ActivityLogModel())->record(
            $periodId,
            $this->currentUser['id'],
            'candidate_added',
            "Kandidat baru ditambahkan ({$code})",
            $name . ' · ' . $this->currentUser['full_name'],
            'blue',
            true,
            "Kandidat baru {$name} ({$code}) telah ditambahkan. Mohon periksa kelengkapan penilaian individual Anda.",
            'info',
            'kandidat'
        );

        return redirect()->to(base_url('kandidat'))->with('success', "Kandidat {$name} ({$code}) berhasil ditambahkan.");
    }

    public function update(int $id)
    {
        $periodId = (int) ($this->activePeriod['id'] ?? 0);
        if (($this->activePeriod['status'] ?? '') === 'dipublikasikan') {
            return redirect()->back()->with('error', 'Keputusan telah dipublikasikan. Data kandidat terkunci.');
        }

        $cand = $this->candidateModel->findInPeriod($id, $periodId);
        if (! $cand) {
            return redirect()->back()->with('error', 'Data kandidat tidak ditemukan.');
        }

        $code    = strtoupper(trim((string) $this->request->getPost('code')));
        $nim     = trim((string) $this->request->getPost('nim'));
        $name    = trim((string) $this->request->getPost('full_name'));
        $prodi   = trim((string) $this->request->getPost('study_program')) ?: 'Teknik Informatika';
        $sem     = max(1, min(14, (int) $this->request->getPost('semester')));
        $ipk     = max(0.0, min(4.0, (float) str_replace(',', '.', (string) $this->request->getPost('ipk'))));
        $email   = trim((string) $this->request->getPost('email'));
        $phone   = trim((string) $this->request->getPost('phone'));
        $courses = trim((string) $this->request->getPost('preferred_courses'));
        $notes   = trim((string) $this->request->getPost('experience_notes'));
        $status  = in_array($this->request->getPost('status'), ['aktif', 'nonaktif'], true)
            ? $this->request->getPost('status') : 'aktif';

        if ($code === '' || $nim === '' || $name === '') {
            return redirect()->back()->with('error', 'Kode kandidat, NIM, dan Nama Lengkap wajib diisi.');
        }

        if ($this->candidateModel->existsDuplicateOnUpdate($periodId, $id, $code, $nim)) {
            return redirect()->back()->with('error', 'Kode kandidat atau NIM sudah digunakan oleh kandidat lain pada periode ini.');
        }

        $this->candidateModel->update($id, [
            'code'              => $code,
            'nim'               => $nim,
            'full_name'         => $name,
            'study_program'     => $prodi,
            'semester'          => $sem,
            'ipk'               => $ipk,
            'email'             => $email ?: null,
            'phone'             => $phone ?: null,
            'preferred_courses' => $courses ?: null,
            'experience_notes'  => $notes ?: null,
            'status'            => $status,
        ]);

        (new MooraResultModel())->recalculateAllForPeriod($periodId);

        (new ActivityLogModel())->record(
            $periodId,
            $this->currentUser['id'],
            'candidate_updated',
            "Data kandidat diperbarui ({$code})",
            $name . ' · oleh ' . $this->currentUser['full_name'],
            'indigo'
        );

        return redirect()->to(base_url('kandidat'))->with('success', "Data kandidat {$name} berhasil diperbarui.");
    }

    public function delete(int $id)
    {
        $periodId = (int) ($this->activePeriod['id'] ?? 0);
        if (($this->activePeriod['status'] ?? '') === 'dipublikasikan') {
            return redirect()->back()->with('error', 'Keputusan telah dipublikasikan. Data kandidat tidak dapat dihapus.');
        }

        $cand = $this->candidateModel->findInPeriod($id, $periodId);
        if (! $cand) {
            return redirect()->back()->with('error', 'Data kandidat tidak ditemukan.');
        }

        $this->candidateModel->delete($id);
        (new MooraResultModel())->recalculateAllForPeriod($periodId);

        (new ActivityLogModel())->record(
            $periodId,
            $this->currentUser['id'],
            'candidate_deleted',
            "Kandidat dihapus ({$cand['code']})",
            $cand['full_name'] . ' · oleh ' . $this->currentUser['full_name'],
            'amber'
        );

        return redirect()->to(base_url('kandidat'))->with('success', "Kandidat {$cand['full_name']} berhasil dihapus.");
    }
}
