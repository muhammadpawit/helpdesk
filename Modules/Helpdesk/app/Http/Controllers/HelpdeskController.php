<?php

namespace Modules\Helpdesk\Http\Controllers;

use App\Exports\ModulExport;
use App\Helpers\DataTableHelper;
use App\Http\Controllers\Controller;
use App\Models\HelpdeskPelaporan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Helpdesk\Repositories\Pelaporan\PelaporanRepositoryInterface;
use Yajra\DataTables\DataTables;

class HelpdeskController extends Controller
{
    protected $pelaporanRepo;
    protected $model;
    protected $viewPath;

    public function __construct(PelaporanRepositoryInterface $pelaporanRepo)
    {
        $this->pelaporanRepo = $pelaporanRepo;
        $this->model     = HelpdeskPelaporan::class;
        $this->viewPath  = 'helpdesk::pelaporan.page';
    }

    public function index(Request $request)
    {
        $data['title'] = 'Daftar Pelaporan Helpdesk';
        
        if ($request->ajax()) {
            $query = $this->pelaporanRepo->getQuery(); 

            return DataTables::of($query)
                ->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    DataTableHelper::applySmartFilters($query, $request, $this->model);
                }, true) 
                ->editColumn('status', function($row) {
                    // Menggunakan Helper Status Badge
                    return DataTableHelper::statusBadge($row->status);
                })
                ->addColumn('action', function($row){
                    // Menggunakan Helper Action Buttons
                    return DataTableHelper::gridButtons($row->id, $row->title, 'helpdesk.index');
                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        }
        
        return view("{$this->viewPath}.index",$data);
    }
    

    

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'     => 'required|string|max:255',
            'prioritas' => 'required|in:rendah,sedang,tinggi,critical',
            'kategori'  => 'nullable|string', // Tambahan dari schema sebelumnya
            'lokasi'    => 'nullable|string', // Tambahan dari schema sebelumnya
            'deskripsi' => 'nullable|string',
        ]);

        try {
            // 1. Generate Kode Tiket Otomatis (Format: HD-YYYYMMDD-0001)
            $today = date('Ymd');
            $prefix = "HD-{$today}";

            // Cek nomor urut terakhir hari ini dari database
            $lastTicket = DB::table('helpdesk_pelaporan') // Sesuaikan nama tabel
                ->where('kode_tiket', 'like', "{$prefix}%")
                ->orderBy('id', 'desc')
                ->first();

            // Ambil urutan terakhir, tambah 1. Jika belum ada, mulai dari 1.
            $lastNumber = $lastTicket ? intval(substr($lastTicket->kode_tiket, -4)) : 0;
            $newNumber  = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
            
            // Kode Final
            $kodeTiket = "{$prefix}-{$newNumber}";

            // 2. Gabungkan data (Inject kode tiket & user_id)
            $dataToSave = array_merge($validated, [
                'kode_tiket' => $kodeTiket,
                'staff_id'    => Auth::id(), // Pastikan user pelapor tercatat
                'status'     => 'menunggu'
            ]);

            // 3. Simpan via Repository
            $this->pelaporanRepo->store($dataToSave);

            return response()->json([
                'success' => true,
                'message' => 'Laporan berhasil dibuat! Nomor Tiket: ' . $kodeTiket,
                'kode_tiket' => $kodeTiket // Kirim balik biar bisa ditampilkan di alert
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $item = $this->pelaporanRepo->find($id);
        
        if (!$item) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $item
        ]);
    }

    public function edit($id)
    {
        $data['module'] = $this->pelaporanRepo->find($id);
        return view('helpdesk::pelaporan.page.edit', $data);
    }

    public function update(Request $request, $id) 
    {
        $validated = $request->validate([
            'title'  => 'required|string|max:255',
            'url'    => 'required|string|unique:modul_aplikasi,url,' . $id,
            'status' => 'required|in:development,active,inactive',
            'icon'   => 'nullable|string|max:100',
        ]);

        try {
            $this->pelaporanRepo->update($id, $request->all());
            return response()->json(['success' => true, 'message' => 'Module berhasil diperbarui.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal: ' . $e->getMessage()], 500);
        }
    }

    public function destroy($id) 
    {
        // 1. Cari data module terlebih dahulu
        $module = $this->pelaporanRepo->find($id);

        if (!$module) {
            return response()->json([
                'success' => false, 
                'message' => 'Data tidak ditemukan.'
            ], 404);
        }

        // 2. Cek apakah statusnya 'tidak aktif'
        // Sesuaikan string 'tidak aktif' dengan value yang Anda simpan di database
        if ($module->status !== 'tidak aktif') {
            return response()->json([
                'success' => false, 
                'message' => 'Gagal! Hanya module dengan status Tidak Aktif yang dapat dihapus.'
            ], 422); // Error 422: Unprocessable Entity
        }

        try {
            // 3. Eksekusi hapus jika validasi lolos
            $this->pelaporanRepo->delete($id);
            
            return response()->json([
                'success' => true, 
                'message' => 'Module berhasil dihapus.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function exportExcel(Request $request) 
{
    // Mengambil keyword 'search' dari URL (?search=...)
    $search = $request->get('search');

    return Excel::download(
        // new ModulExport($this->pelaporanRepo, $search),
        // 'daftar-module-' . date('Ymd') . '.xlsx'
    );
}

public function exportPdf(Request $request)
{
    // 1. Ambil Query dari Repo
    $query = $this->pelaporanRepo->getQuery();

    // 2. Terapkan Smart Filter (Sama dengan Index & Excel)
    DataTableHelper::applySmartFilters($query, $request, $this->model);

    // 3. Tambahkan filter search box jika ada
    if ($request->filled('search')) {
        $search = $request->get('search');
        $query->where(function($q) use ($search) {
            $q->where($this->model .'.title', 'like', "%{$search}%")
              ->orWhere($this->model .'.url', 'like', "%{$search}%");
        });
    }

    // 4. Eksekusi Query
    $items = $query->get();

    // 5. Generate PDF
    $pdf = Pdf::loadView("{$this->viewPath}".'.pdf', compact('items'));
    $pdf->setPaper('a4', 'landscape');
    
    return $pdf->download('daftar-module-' . date('Ymd') . '.pdf');
}


public function dashboard()
    {
        $data['title'] = 'Dashboard Pelaporan Helpdesk';

        // 1. Total Semua Tiket
        $data['totalTiket'] = DB::table('helpdesk_pelaporan')->count();

        // ---------------------------------------------------------
        // 2. Statistik Status (Untuk Donut Chart & Kartu Atas)
        // ---------------------------------------------------------
        
        // Ambil data raw dari DB
        $rawStatus = DB::table('helpdesk_pelaporan')
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        // Kita definisikan semua kemungkinan status agar tidak error jika nol
        // Pastikan nama status ini SAMA PERSIS dengan di database (enum)
        $statuses = ['menunggu', 'diproses', 'ditahan', 'selesai', 'ditolak'];
        
        $data['stats'] = [];
        foreach ($statuses as $status) {
            // Jika ada di DB ambil nilainya, jika tidak 0
            $data['stats'][$status] = $rawStatus[$status] ?? 0;
        }

        // ---------------------------------------------------------
        // 3. Statistik Prioritas (Untuk Bar Chart)
        // ---------------------------------------------------------
        
        $rawPrioritas = DB::table('helpdesk_pelaporan')
            ->select('prioritas', DB::raw('count(*) as total'))
            ->groupBy('prioritas')
            ->orderBy('total', 'desc') // Urutkan dari terbanyak
            ->get();

        // Pisahkan Label dan Data supaya enak dipakai di JS/ApexCharts
        $data['chartPrioritas'] = [
            'labels' => $rawPrioritas->pluck('prioritas')->map(fn($item) => ucfirst($item))->toArray(),
            'series' => $rawPrioritas->pluck('total')->toArray()
        ];

        // ---------------------------------------------------------
        // Return View
        // ---------------------------------------------------------
        return view("{$this->viewPath}.dashboard", $data);
    }

}