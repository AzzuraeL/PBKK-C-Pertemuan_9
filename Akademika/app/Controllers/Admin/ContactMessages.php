<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ContactMessageModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ContactMessages extends BaseController
{
    public function index(): string
    {
        return view('admin/campus/messages', [
            'title'        => 'Pesan Hubungi Kami',
            'activeNav'    => 'contact_messages',
            'sectionLabel' => 'Portal Kampus',
            'records'      => (new ContactMessageModel())->orderBy('id', 'DESC')->findAll(),
            'success'      => service('session')->getFlashdata('success'),
        ]);
    }

    public function setStatus(int $id)
    {
        $model = new ContactMessageModel();
        $record = $model->find($id) ?? throw PageNotFoundException::forPageNotFound();
        $next = $record['status'] === 'unread' ? 'read' : 'unread';
        $model->update($id, ['status' => $next]);

        return redirect()->to(site_url('admin/contact-messages'), 303)->with('success', 'Status pesan diperbarui.');
    }

    public function delete(int $id)
    {
        $model = new ContactMessageModel();
        $model->find($id) ?? throw PageNotFoundException::forPageNotFound();
        $model->delete($id);

        return redirect()->to(site_url('admin/contact-messages'), 303)->with('success', 'Pesan berhasil dihapus.');
    }
}
