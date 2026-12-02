<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;
use App\Models\CriteriaModel;
use App\Models\MooraResultModel;

class CriteriaController extends BaseController
{
    protected CriteriaModel $criteriaModel;

    public function __construct()
    {
        $this->criteriaModel = new CriteriaModel();
    }

    public function index()
    {
        $periodId = (int) ($this->activePeriod['id'] ?? 0);
        $criteria = $this->criteriaModel->getByPeriodOrdered($periodId);

        return $this->renderAlma('criteria/index', [
            'activeMenu'  => 'kriteria',
            'pageTitle'   => 'Kriteria Penilaian',
            'breadcrumb'  => 'Kriteria Penilaian',
            'criteria'    => $criteria,
            'totalWeight' => $this->criteriaModel->calculateTotalWeight($criteria),
            'nextCode'    => $this->criteriaModel->generateNextCode($criteria),
            'nextOrder'   => count($criteria) + 1,
            'isLocked'    => ($this->activePeriod['status'] ?? '') === 'dipublikasikan',
        ]);
    }

    public function store()
    {
        $periodId = (int) ($this->activePeriod['id'] ?? 0);
        if (($this->activePeriod['status'] ?? '') === 'dipublikasikan') {
            return redirect()->back()->with('error', 'Keputusan telah dipublikasikan. Kriteria tidak dapat ditambah.');
        }

        $code   = strtoupper(trim((string) $this->request->getPost('code')));
        $name   = trim((string) $this->request->getPost('name'));
        $weight = max(1.0, min(100.0, (float) str_replace(',', '.', (string) $this->request->getPost('weight'))));
        $attr   = in_array($this->request->getPost('attribute'), ['benefit', 'cost'], true)
            ? $this->request->getPost('attribute') : 'benefit';
        $desc   = trim((string) $this->request->getPost('description'));
        $order  = max(1, (int) $this->request->getPost('sort_order'));

        if ($code === '' || $name === '') {
            return redirect()->back()->with('error', 'Kode dan Nama Kriteria wajib diisi.');
        }

        if ($this->criteriaModel->existsCodeInPeriod($periodId, $code)) {
            return redirect()->back()->with('error', "Kode kriteria {$code} sudah ada pada periode ini.");
        }

        $this->criteriaModel->insert([
            'period_id'      => $periodId,
            'code'           => $code,
            'name'           => $name,
            'weight'         => $weight,
            'attribute'      => $attr,
            'description'    => $desc ?: null,
            'rubric_scale_1' => trim((string) $this->request->getPost('rubric_scale_1')) ?: 'Sangat kurang',
            'rubric_scale_2' => trim((string) $this->request->getPost('rubric_scale_2')) ?: 'Kurang',
            'rubric_scale_3' => trim((string) $this->request->getPost('rubric_scale_3')) ?: 'Cukup',
            'rubric_scale_4' => trim((string) $this->request->getPost('rubric_scale_4')) ?: 'Baik',
            'rubric_scale_5' => trim((string) $this->request->getPost('rubric_scale_5')) ?: 'Sangat baik',
            'sort_order'     => $order,
        ]);

        $this->evaluationModel->reopenCompletedInPeriod($periodId);
        if (($this->activePeriod['status'] ?? '') === 'konsensus') {
            $this->periodModel->update($periodId, ['status' => 'penilaian']);
        }

        (new ActivityLogModel())->record(
            $periodId,
            $this->currentUser['id'],
            'criteria_added',
            "Kriteria penilaian ditambahkan ({$code})",
            "{$name} ({$weight}% · " . ucfirst($attr) . ')',
            'blue',
            true,
            "Kriteria baru {$code} - {$name} telah ditambahkan oleh Kepala Laboratorium. Pastikan total bobot mencapai 100% dan perbarui penilaian.",
            'warning',
            'kriteria'
        );

        return redirect()->to(base_url('kriteria'))->with('success', "Kriteria {$code} ({$name}) berhasil ditambahkan. Pastikan total bobot seluruh kriteria berjumlah 100%.");
    }

    public function update(int $id)
    {
        $periodId = (int) ($this->activePeriod['id'] ?? 0);
        if (($this->activePeriod['status'] ?? '') === 'dipublikasikan') {
            return redirect()->back()->with('error', 'Keputusan telah dipublikasikan. Kriteria terkunci.');
        }

        $crit = $this->criteriaModel->findInPeriod($id, $periodId);
        if (! $crit) {
            return redirect()->back()->with('error', 'Kriteria tidak ditemukan.');
        }

        $updateData = [
            'description'    => trim((string) $this->request->getPost('description')) ?: null,
            'rubric_scale_1' => trim((string) $this->request->getPost('rubric_scale_1')) ?: null,
            'rubric_scale_2' => trim((string) $this->request->getPost('rubric_scale_2')) ?: null,
            'rubric_scale_3' => trim((string) $this->request->getPost('rubric_scale_3')) ?: null,
            'rubric_scale_4' => trim((string) $this->request->getPost('rubric_scale_4')) ?: null,
            'rubric_scale_5' => trim((string) $this->request->getPost('rubric_scale_5')) ?: null,
        ];

        if (alma_can('can_crud_criteria')) {
            $code   = strtoupper(trim((string) $this->request->getPost('code')));
            $name   = trim((string) $this->request->getPost('name'));
            $weight = max(1.0, min(100.0, (float) str_replace(',', '.', (string) $this->request->getPost('weight'))));
            $attr   = in_array($this->request->getPost('attribute'), ['benefit', 'cost'], true)
                ? $this->request->getPost('attribute') : 'benefit';
            $order  = max(1, (int) $this->request->getPost('sort_order'));

            if ($code !== '' && $name !== '') {
                if ($this->criteriaModel->existsCodeInPeriod($periodId, $code, $id)) {
                    return redirect()->back()->with('error', "Kode kriteria {$code} sudah dipakai kriteria lain.");
                }

                $updateData['code']       = $code;
                $updateData['name']       = $name;
                $updateData['weight']     = $weight;
                $updateData['attribute']  = $attr;
                $updateData['sort_order'] = $order;
            }
        }

        $this->criteriaModel->update($id, $updateData);
        (new MooraResultModel())->recalculateAllForPeriod($periodId);

        (new ActivityLogModel())->record(
            $periodId,
            $this->currentUser['id'],
            'criteria_updated',
            "Kriteria {$crit['code']} diperbarui",
            ($updateData['name'] ?? $crit['name']) . ' · oleh ' . $this->currentUser['full_name'],
            'indigo'
        );

        return redirect()->to(base_url('kriteria'))->with('success', 'Data kriteria & rubrik penilaian berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $periodId = (int) ($this->activePeriod['id'] ?? 0);
        if (($this->activePeriod['status'] ?? '') === 'dipublikasikan') {
            return redirect()->back()->with('error', 'Keputusan telah dipublikasikan. Kriteria tidak dapat dihapus.');
        }

        $crit = $this->criteriaModel->findInPeriod($id, $periodId);
        if (! $crit) {
            return redirect()->back()->with('error', 'Kriteria tidak ditemukan.');
        }

        $this->criteriaModel->delete($id);
        (new MooraResultModel())->recalculateAllForPeriod($periodId);

        (new ActivityLogModel())->record(
            $periodId,
            $this->currentUser['id'],
            'criteria_deleted',
            "Kriteria {$crit['code']} dihapus",
            $crit['name'] . ' · oleh ' . $this->currentUser['full_name'],
            'amber'
        );

        return redirect()->to(base_url('kriteria'))->with('success', "Kriteria {$crit['code']} ({$crit['name']}) berhasil dihapus. Sesuaikan total bobot agar kembali 100%.");
    }
}
