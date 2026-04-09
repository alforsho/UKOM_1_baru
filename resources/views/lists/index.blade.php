<!DOCTYPE html>
<html>
<head>
    <title>To-Do List Lengkap</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f8; padding: 20px; }
        .container { max-width: 900px; margin: 0 auto; }
        h1, h2 { text-align: center; color: #333; }
        
        /* Message (Success/Error) */
        .message { padding: 10px; margin-bottom: 20px; border-radius: 5px; text-align: center; }
        .message.success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        
        /* List Form */
        .add-list-form { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 30px; }
        .form-row { display: flex; gap: 10px; margin-bottom: 15px; }
        input[type="text"], input[type="date"], select { padding: 10px; border: 1px solid #ccc; border-radius: 5px; flex-grow: 1; }
        button.add-list { padding: 10px 20px; background-color: #4CAF50; color: white; border: none; border-radius: 5px; cursor: pointer; }
        
        /* List Table */
        table.lists { width: 100%; border-collapse: collapse; background-color: #fff; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        table.lists th, table.lists td { padding: 12px; border: 1px solid #ddd; text-align: left; vertical-align: top; }
        table.lists th { background-color: #4CAF50; color: white; }
        
        /* Priority Colors */
        .priority-tinggi { color: white; background-color: #f44336; padding: 3px 6px; border-radius: 4px; font-weight: bold; }
        .priority-sedang { color: #333; background-color: #ffc107; padding: 3px 6px; border-radius: 4px; }
        .priority-rendah { color: #333; background-color: #9e9e9e; padding: 3px 6px; border-radius: 4px; }

        /* Task Styling */
        .task-input-form { display:flex; margin-top: 10px; }
        .task-card { background-color: #f9f9f9; padding: 8px; margin-top: 5px; border-radius: 5px; display: flex; justify-content: space-between; align-items: center; font-size: 14px; border: 1px solid #eee; }
        .task-card.done { text-decoration: line-through; color: green; opacity: 0.7; background-color: #e6ffe6; }
        .task-buttons form { display: inline; margin-left: 5px; }
        .task-buttons button { padding: 4px 8px; font-size: 11px; border-radius: 3px; cursor: pointer; }

        /* Action Buttons */
        .action-button { padding: 6px 10px; margin: 2px; border: none; border-radius: 4px; color: white; cursor: pointer; font-size: 13px; }
        .btn-edit { background-color: #ff9800; }
        .btn-delete { background-color: #f44336; }
        .btn-task { background-color: #2196F3; }
    </style>
</head>
<body>

<div class="container">
    <h1>📝 To-Do List </h1>

    @if(session('success'))
        <div class="message success">
            {{ session('success') }}
        </div>
    @endif

    <h2>Tambah List Baru</h2>
    <form class="add-list-form" method="POST" action="{{ route('lists.store') }}">
        @csrf
        <div class="form-row">
            <input type="text" name="name" placeholder="Nama List (Ex: Belanjaan, Pekerjaan)" required>
            <select name="priority">
                <option value="rendah">Prioritas Rendah</option>
                <option value="sedang">Prioritas Sedang</option>
                <option value="tinggi">Prioritas Tinggi</option>
            </select>
            <input type="date" name="date" required>
        </div>
        <button type="submit" class="add-list">Tambah List</button>
    </form>

    <hr>

    <h2>Daftar List (Kategori)</h2>
    @if($lists->count())
        <table class="lists">
            <thead>
                <tr>
                    <th>List & Tasks</th>
                    <th>Prioritas</th>
                    <th>Tanggal Target</th>
                    <th>Aksi List</th>
                </tr>
            </thead>
            <tbody>
            @foreach ($lists as $list)
                <tr>
                    <td>
                        <h4>{{ $list->name }}</h4>
                        <small>Dibuat: {{ Carbon\Carbon::parse($list->created_at)->format('d M Y') }}</small>
                        
                        <form class="task-input-form" method="POST" action="{{ route('tasks.store') }}">
                            @csrf
                            <input type="hidden" name="lists_id" value="{{ $list->lists_id }}">
                            <input type="text" name="title" placeholder="Tambahkan Task baru..." required style="border-radius: 5px 0 0 5px;">
                            <button type="submit" class="action-button btn-task" style="border-radius: 0 5px 5px 0;">+</button>
                        </form>

                        @if($list->tasks->count())
                            <ul style="list-style: none; padding: 0; margin-top: 10px;">
                            @foreach($list->tasks as $task)
                                <li class="task-card {{ $task->status == 'done' ? 'done' : '' }}">
                                    <span>{{ $task->title }} ({{ ucfirst($task->status) }})</span>
                                    <div class="task-buttons">
                                        <form action="{{ route('tasks.toggle', $task->tasks_id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="action-button btn-task">
                                                {{ $task->status == 'done' ? 'Pending' : 'Done' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('tasks.destroy', $task->tasks_id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-button btn-delete">Hapus</button>
                                        </form>
                                    </div>
                                </li>
                            @endforeach
                            </ul>
                        @else
                            <p style="font-size: 12px; margin-top: 5px; color: #777;">Belum ada tugas di list ini.</p>
                        @endif
                    </td>
                    <td>
                        <span class="priority-{{ $list->priority }}">{{ ucfirst($list->priority) }}</span>
                    </td>
                    <td>
                        {{ Carbon\Carbon::parse($list->date)->format('d M Y') }}
                    </td>
                    <td>
                        <form action="{{ route('lists.destroy', $list->lists_id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-button btn-delete" onclick="return confirm('Yakin ingin menghapus list {{ $list->name }} dan semua tugasnya?')">Hapus</button>
                        </form>
                        <button class="action-button btn-edit" onclick="alert('Untuk mengedit, Anda bisa membuat form terpisah. Gunakan metode PUT/PATCH ke route lists.update')">Edit</button>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @else
        <p style="text-align: center; color: #555;">Belum ada List yang dibuat. Silakan tambahkan satu di atas!</p>
    @endif
</div>

</body>
</html>