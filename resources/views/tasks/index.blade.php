<!DOCTYPE html>
<html>
<head>
    <title>Daftar To-Do List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        /* CARD STYLE untuk Task */
        .task-card {
            background-color: #f0f0f0;
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
        }

        .task-card.done {
            text-decoration: line-through;
            color: green;
            opacity: 0.7;
        }

        .task-buttons button {
            padding: 5px 10px;
            font-size: 12px;
            border-radius: 3px;
            cursor: pointer;
            margin-left: 5px;
        }

        /* LIST CONTAINER */
        .list-container {
            max-width: 800px;
            margin: 0 auto;
        }

        table.lists {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        table.lists th, table.lists td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        table.lists th {
            background-color: #4CAF50;
            color: white;
        }

        /* FORM STYLING */
        .form-group {
            margin-bottom: 15px;
        }

        .form-row {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }

        input[type="text"], select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            flex-grow: 1;
        }
        
        button.add-list {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        
        /* ACTION BUTTONS */
        .action-button {
            padding: 6px 10px;
            margin: 2px;
            border: none;
            border-radius: 4px;
            color: white;
            cursor: pointer;
            font-size: 13px;
        }
        .btn-edit { background-color: #ff9800; }
        .btn-delete { background-color: #f44336; }
        .btn-task { background-color: #2196F3; }

    </style>
</head>
<body>

<div class="list-container">
    <h1>📝 To-Do List Application</h1>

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
                    <th>List</th>
                    <th>Prioritas</th>
                    <th>Tanggal Target</th>
                    <th>Aksi List</th>
                </tr>
            </thead>
            <tbody>
            @foreach ($lists as $list)
                <tr>
                    <td>
                        <strong>{{ $list->name }}</strong>
                        <small> (Dibuat: {{ $list->created_at ? \Carbon\Carbon::parse($list->created_at)->format('d/m/Y') : 'N/A' }})</small>
                        
                        <form style="display:flex; margin-top: 10px;" method="POST" action="{{ route('tasks.store') }}">
                            @csrf
                            <input type="hidden" name="lists_id" value="{{ $list->lists_id }}">
                            <input type="text" name="title" placeholder="Tambahkan Task baru..." required style="flex-grow: 1; border-radius: 5px 0 0 5px;">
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
                                                {{ $task->status == 'done' ? 'Undo' : 'Selesai' }}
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
                    <td style="text-transform: capitalize;">{{ $list->priority }}</td>
                    <td>{{ $list->date ? \Carbon\Carbon::parse($list->date)->format('d/m/Y') : 'N/A' }}</td>
                    <td>
                        <button class="action-button btn-edit" onclick="alert('Fitur Edit List belum diimplementasikan!')">Edit</button>

                        <form action="{{ route('lists.destroy', $list->lists_id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-button btn-delete" onclick="return confirm('Yakin ingin menghapus list {{ $list->name }} dan semua tugasnya?')">Hapus</button>
                        </form>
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