<?php

namespace Modules\Helpdesk\Repositories\Pelaporan;

use App\Models\HelpdeskPelaporan;
use Modules\Helpdesk\Repositories\Pelaporan\PelaporanRepositoryInterface;

class PelaporanRepository implements PelaporanRepositoryInterface
{
    protected $model;

    public function __construct(HelpdeskPelaporan $model)
    {
        $this->model = $model;
    }

    public function getQuery()
    {
        // Method ini yang akan dipanggil oleh DataTables di Controller
        return $this->model->select(['id', 'kode_tiket', 'judul', 'deskripsi', 'kategori', 'lokasi', 'prioritas', 'status', 'created_at']);
    }

    public function find($id)
    {
        return $this->model->findOrFail($id);
    }

    public function store(array $data)
    {
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $item = $this->find($id);
        $item->update($data);
        return $item;
    }

    public function delete($id)
    {
        return $this->find($id)->delete();
    }
}