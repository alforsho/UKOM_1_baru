<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TaskController extends Controller
{
    // CREATE (Menyimpan Task Baru)
    public function store(Request $request)
    {
        $request->validate([
            'lists_id' => 'required|exists:lists,lists_id',
            'title' => 'required|string|max:255',
        ]);

        DB::table('tasks')->insert([
            'lists_id' => $request->lists_id,
            'title' => $request->title,
            'status' => 'pending', // Default status
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        return redirect()->back()->with('success', 'Task berhasil ditambahkan!');
    }

    // UPDATE (Mengubah Status Task: done/pending)
    public function toggle($id)
    {
        $task = DB::table('tasks')->where('tasks_id', $id)->first();

        if (!$task) {
            return redirect()->back()->with('error', 'Task tidak ditemukan.');
        }

        // Tentukan status baru (progress diabaikan dalam toggle ini, fokus done/pending)
        $new_status = ($task->status == 'done') ? 'pending' : 'done';

        DB::table('tasks')->where('tasks_id', $id)->update([
            'status' => $new_status,
            'updated_at' => Carbon::now(),
        ]);

        return redirect()->back()->with('success', 'Status task berhasil diubah!');
    }

    // DELETE (Menghapus Task)
    public function destroy($id)
    {
        DB::table('tasks')->where('tasks_id', $id)->delete();
        return redirect()->back()->with('success', 'Task berhasil dihapus!');
    }
}