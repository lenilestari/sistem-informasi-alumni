<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use Illuminate\Http\Request;

class AlumniController extends Controller
{
    // Public list (DataTable page)
    public function index()
    {
        return view('alumni.index');
    }

    // JSON data for DataTables (public)
    public function data(Request $request)
    {
        // Jika Yajra DataTables terpasang, gunakan langsung agar optimal
        if (class_exists(\Yajra\DataTables\DataTables::class)) {
            $query = Alumni::query()->select([
                'id','nis','nama_siswa','nama_orang_tua','tempat_tanggal_lahir','sttp_nomor_tahun','sekolah_asal','pekerjaan_kuliah','user_id','updated_at'
            ]);
            return app('datatables')->eloquent($query)->toJson();
        }

        $columns = [
            'nis',
            'nama_siswa',
            'nama_orang_tua',
            'tempat_tanggal_lahir',
            'sttp_nomor_tahun',
            'sekolah_asal',
            'pekerjaan_kuliah',
        ];

        $draw = (int) $request->input('draw', 1);
        $start = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        $searchValue = (string) ($request->input('search.value', '') ?? '');
        $orderColIndex = (int) ($request->input('order.0.column', 0) ?? 0);
        $orderDir = $request->input('order.0.dir', 'asc') === 'desc' ? 'desc' : 'asc';
        $orderCol = $columns[$orderColIndex] ?? 'updated_at';

        $baseQuery = Alumni::query();
        $recordsTotal = (clone $baseQuery)->count();

        if ($searchValue !== '') {
            $baseQuery->where(function ($q) use ($searchValue) {
                $like = "%".str_replace(["%","_"], ["\\%","\\_"], $searchValue)."%";
                $q->where('nis', 'like', $like)
                  ->orWhere('nama_siswa', 'like', $like)
                  ->orWhere('nama_orang_tua', 'like', $like)
                  ->orWhere('tempat_tanggal_lahir', 'like', $like)
                  ->orWhere('sttp_nomor_tahun', 'like', $like)
                  ->orWhere('sekolah_asal', 'like', $like)
                  ->orWhere('pekerjaan_kuliah', 'like', $like);
            });
        }

        $recordsFiltered = (clone $baseQuery)->count();

        $data = $baseQuery
            ->orderBy($orderCol, $orderDir)
            ->skip($start)
            ->take($length > 0 ? $length : $recordsFiltered)
            ->get(['id','nis','nama_siswa','nama_orang_tua','tempat_tanggal_lahir','sttp_nomor_tahun','sekolah_asal','pekerjaan_kuliah','user_id']);

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    // Show create form (only role user can create; super_admin cannot)
    public function create(Request $request)
    {
        $user = $request->user();
        abort_unless($user && $user->hasRole('user'), 403);
        return view('alumni.create');
    }

    public function store(Request $request)
    {
        $user = $request->user();
        abort_unless($user && $user->hasRole('user'), 403);

        $data = $request->validate([
            'nis' => ['required','string','max:255','unique:daftar_alumni,nis'],
            'nama_siswa' => ['required','string','max:255'],
            'nama_orang_tua' => ['required','string','max:255'],
            'tempat_tanggal_lahir' => ['required','string','max:255'],
            'sttp_nomor_tahun' => ['required','string','max:255'],
            'sekolah_asal' => ['required','string','max:255'],
            'pekerjaan_kuliah' => ['required','string','max:255'],
        ]);

        $data['user_id'] = $user->id;
        Alumni::create($data);

        return redirect()->route('alumni.index')->with('success', 'Data alumni berhasil ditambahkan.');
    }

    public function edit(Request $request, Alumni $alumni)
    {
        $user = $request->user();
        abort_unless(($user && $user->hasRole('super_admin')) || ($user && $alumni->user_id === $user->id), 403);
        return view('alumni.edit', compact('alumni'));
    }

    public function update(Request $request, Alumni $alumni)
    {
        $user = $request->user();
        abort_unless(($user && $user->hasRole('super_admin')) || ($user && $alumni->user_id === $user->id), 403);

        $data = $request->validate([
            'nis' => ['required','string','max:255','unique:daftar_alumni,nis,'.$alumni->id],
            'nama_siswa' => ['required','string','max:255'],
            'nama_orang_tua' => ['required','string','max:255'],
            'tempat_tanggal_lahir' => ['required','string','max:255'],
            'sttp_nomor_tahun' => ['required','string','max:255'],
            'sekolah_asal' => ['required','string','max:255'],
            'pekerjaan_kuliah' => ['required','string','max:255'],
        ]);

        $alumni->update($data);
        return redirect()->route('alumni.index')->with('success', 'Data alumni berhasil diperbarui.');
    }

    public function destroy(Request $request, Alumni $alumni)
    {
        $user = $request->user();
        abort_unless(($user && $user->hasRole('super_admin')) || ($user && $alumni->user_id === $user->id), 403);
        $alumni->delete();
        return redirect()->route('alumni.index')->with('success', 'Data alumni berhasil dihapus.');
    }
}
