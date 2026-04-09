<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ListController extends Controller
{
    // READ (Tampilan Utama)
    public function index()
    {
        // 1. Ambil semua List
        // Diurutkan berdasarkan prioritas (tinggi > sedang > rendah), lalu tanggal, lalu ID terbaru
        $lists = DB::table('lists')
            ->orderByRaw("FIELD(priority, 'tinggi', 'sedang', 'rendah')")
            ->orderBy('date', 'ASC')
            ->orderBy('lists_id', 'DESC')
            ->get();

        // 2. Ambil semua Tasks dan kelompokkan berdasarkan lists_id (Eager Loading manual)
        $tasks_by_list = DB::table('tasks')->get()->groupBy('lists_id');
        
        // 3. Gabungkan Tasks ke dalam List yang sesuai
        foreach ($lists as $list) {
            // Tambahkan property 'tasks' ke objek $list, diurutkan (misalnya berdasarkan status)
            $tasks = $tasks_by_list->get($list->lists_id) ?? collect();
            
            // Urutkan tasks: pending/progress di atas done
            $list->tasks = $tasks->sortBy(function ($task) {
                if ($task->status == 'done') return 2;
                if ($task->status == 'progress') return 0;
                return 1;
            });
        }

        // Kirim data List (yang sudah membawa Task) ke view
        return view('lists.index', compact('lists'));
    }

    // CREATE (Menyimpan List Baru)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'priority' => 'required|in:tinggi,sedang,rendah',
            'date' => 'required|date',
        ]);

        DB::table('lists')->insert([
            'name' => $request->name,
            'priority' => $request->priority,
            'date' => $request->date,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        return redirect()->back()->with('success', 'List baru berhasil ditambahkan!');
    }

    // DELETE (Menghapus List)
    public function destroy($id)
    {
        // ON DELETE CASCADE di database akan otomatis menghapus tasks terkait
        DB::table('lists')->where('lists_id', $id)->delete();
        return redirect()->back()->with('success', 'List berhasil dihapus!');
    }
    
    // UPDATE (Contoh Edit/Update Sederhana - HANYA PENGARAHAN UNTUK MEMPERMUDAH)
    public function edit($id) 
    {
        $list = DB::table('lists')->where('lists_id', $id)->first();
        if (!$list) {
             return redirect()->route('lists.index')->with('error', 'List tidak ditemukan!');
        }
        // Asumsi: View edit list tidak dibuat, hanya redirect ke index dengan data list yang akan diedit
        return redirect()->route('lists.index', ['edit_list_id' => $id]);
    }

    public function update(Request $request, $id) 
    {
        // Logika update (misal: jika ada form edit di index)
        $request->validate([
            'name' => 'required|string|max:255',
            'priority' => 'required|in:tinggi,sedang,rendah',
            'date' => 'required|date',
        ]);

        DB::table('lists')->where('lists_id', $id)->update([
            'name' => $request->name,
            'priority' => $request->priority,
            'date' => $request->date,
            'updated_at' => Carbon::now(),
        ]);

        return redirect()->route('lists.index')->with('success', 'List berhasil diperbarui!');
    }
}