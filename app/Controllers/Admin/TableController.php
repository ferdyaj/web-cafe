<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TableModel;

class TableController extends BaseController
{
    protected $tableModel;

    public function __construct()
    {
        $this->tableModel = new TableModel();
    }

    public function index()
    {
        $data = [
            'title'  => 'Kelola Meja',
            'tables' => $this->tableModel->orderBy('table_number', 'ASC')->findAll(),
        ];
        return view('admin/tables/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Meja',
        ];
        return view('admin/tables/form', $data);
    }

    public function store()
    {
        $rules = [
            'table_number' => 'required|integer|is_unique[tables.table_number]',
            'capacity'     => 'required|integer|greater_than[0]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->tableModel->save([
            'table_number' => (int) $this->request->getPost('table_number'),
            'qr_token'     => $this->tableModel->generateToken(),
            'capacity'     => (int) $this->request->getPost('capacity'),
            'is_active'    => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/admin/tables')->with('success', 'Meja berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $table = $this->tableModel->find($id);
        if (!$table) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Edit Meja',
            'table' => $table,
        ];
        return view('admin/tables/form', $data);
    }

    public function update($id)
    {
        $existing = $this->tableModel->find($id);
        $rules = [
            'table_number' => 'required|integer',
            'capacity'     => 'required|integer|greater_than[0]',
        ];

        // Only check unique if table_number changed
        $newNumber = (int) $this->request->getPost('table_number');
        if ($newNumber !== (int) $existing['table_number']) {
            $rules['table_number'] .= '|is_unique[tables.table_number]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->tableModel->update($id, [
            'table_number' => $newNumber,
            'capacity'     => (int) $this->request->getPost('capacity'),
            'is_active'    => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/admin/tables')->with('success', 'Meja berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->tableModel->delete($id);
        return redirect()->to('/admin/tables')->with('success', 'Meja berhasil dihapus.');
    }

    public function generateQR($id)
    {
        $table = $this->tableModel->find($id);
        if (!$table) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title'   => 'QR Code - Meja ' . $table['table_number'],
            'table'   => $table,
            'menuUrl' => site_url('menu/' . $table['qr_token']),
        ];
        return view('admin/tables/qrcode', $data);
    }

    public function regenerateToken($id)
    {
        $this->tableModel->update($id, [
            'qr_token' => $this->tableModel->generateToken(),
        ]);
        return redirect()->to('/admin/tables/qrcode/' . $id)->with('success', 'QR Token berhasil di-regenerate.');
    }
}
