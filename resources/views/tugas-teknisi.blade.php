
@extends('template')

@section('content')
    <div class="p-6">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Tugas Teknisi</h1>
                    <p class="text-gray-500 mt-1">Kelola data tugas teknisi Anda</p>
                </div>
                @if(auth()->user()->hasRole('admin'))
                <button
                type="button"
                    class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md transition duration-200 flex items-center gap-2 cursor-pointer"
                    onclick="modalform.showModal()">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Tambah Tugas Teknisi
                </button>
                @endif
            </div>
        </div>
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                {{ $errors->first() }}
            </div>
        @endif

        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <!-- Table Section -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">No</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Nama Teknisi</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Deskripsi</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Deadline</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Prioritas</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Status</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($tasks as $index => $task)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ ($tasks->currentPage() - 1) * $tasks->perPage() + $loop->iteration }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900 font-medium">{{ $task->user->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $task->description }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">{{ $task->deadline }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                @if ($task->priority == 'low')
                                    <span class="inline-block px-3 py-1 text-xs font-semibold text-blue-800 bg-blue-100 rounded-full">Rendah</span>
                                @elseif ($task->priority == 'medium')
                                    <span class="inline-block px-3 py-1 text-xs font-semibold text-yellow-800 bg-yellow-100 rounded-full">Sedang</span>
                                @else
                                    <span class="inline-block px-3 py-1 text-xs font-semibold text-red-800 bg-red-100 rounded-full">Tinggi</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm">
                                @if ($task->status == 'pending')
                                    <span class="inline-block px-3 py-1 text-xs font-semibold text-gray-800 bg-gray-100 rounded-full">Pending</span>
                                @elseif ($task->status == 'in_progress')
                                    <span class="inline-block px-3 py-1 text-xs font-semibold text-blue-800 bg-blue-100 rounded-full">In Progress</span>
                                @else
                                    <span class="inline-block px-3 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">Completed</span>
                                @endif
                               
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if(auth()->user()->hasRole('admin'))
                                    <button onclick="openEditDialog({{ $task->id }}, '{{ addslashes($task->description) }}', '{{ $task->deadline }}', '{{ $task->priority }}', '{{ $task->status }}', {{ $task->user_id }})"
                                        class="text-blue-600 hover:text-blue-800 font-medium text-sm mr-3">
                                        Edit
                                    </button>
                                    <button onclick="openDeleteDialog({{ $task->id }})"
                                        class="text-red-600 hover:text-red-800 font-medium text-sm">
                                        Hapus
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                <svg class="w-12 h-12 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                    </path>
                                </svg>
                                Tidak ada data tugas teknisi yang tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Section -->
        <div class="mt-6">
            {{ $tasks->links('pagination::tailwind') }}
        </div>
    </div>
    <dialog id="modalform" class="modal">
        <div class="modal-box">
            <h3 class="text-lg font-bold">Tambah Tugas Teknisi</h3>
            <form method="post" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label for="nama_produk" class="block text-sm font-medium text-gray-700">Pilih Teknisi</label>
                    <select
                        class="select w-full my-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                        autofocus="false" name="user_id">
                        <option disabled {{ old('user_id') ? '' : 'selected' }}>Pilih Teknisi</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea id="description" name="description"
                        class="w-full px-3 my-2 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">{{ old('description') }}</textarea>
                </div>
                <div>
                    <label for="deadline" class="block text-sm font-medium text-gray-700">Deadline</label>
                    <input type="datetime-local" id="deadline" name="deadline"
                        class="input w-full px-3 my-2 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" value="{{ old('deadline') }}">
                </div>
                <div>
                    <label for="priority" class="block text-sm font-medium text-gray-700">Priority</label>
                    <select id="priority" name="priority"
                        class="select w-full px-3 my-2 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                        <option value="" {{ old('priority') ? '' : 'selected' }}>Pilih Prioritas</option>
                        <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Rendah</option>
                        <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Sedang</option>
                        <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>Tinggi</option>
                    </select>
                </div>
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                    <select id="status" name="status"
                        class="select w-full px-3 my-2 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                        <option value="" {{ old('status') ? '' : 'selected' }}>Pilih Status</option>
                        <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>
                <div class="flex justify-end gap-4">
                    <button type="button" onclick="modalform.close()"
                        class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium rounded-lg transition duration-200">Batal</button>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition duration-200">Simpan</button>
                </div>
            </form>
        </div>
    </dialog>

    <dialog id="editModal" class="modal">
        <div class="modal-box">
            <h3 class="text-lg font-bold">Edit Tugas Teknisi</h3>
            <form id="editForm" method="post" class="mt-4 space-y-4" action="/tugas-teknisi/123">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-gray-700">Pilih Teknisi</label>
                    <select class="select w-full my-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" name="user_id" id="edit_user_id">
                        <option disabled>Pilih Teknisi</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea id="edit_description" name="description" class="w-full px-3 my-2 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Deadline</label>
                    <input type="datetime-local" id="edit_deadline" name="deadline" class="input w-full px-3 my-2 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Priority</label>
                    <select id="edit_priority" name="priority" class="select w-full px-3 my-2 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                        <option value="">Pilih Prioritas</option>
                        <option value="low">Rendah</option>
                        <option value="medium">Sedang</option>
                        <option value="high">Tinggi</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Status</label>
                    <select id="edit_status" name="status" class="select w-full px-3 my-2 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                        <option value="">Pilih Status</option>
                        <option value="pending">Pending</option>
                        <option value="in_progress">In Progress</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
                <div class="flex justify-end gap-4">
                    <button type="button" onclick="editModal.close()" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium rounded-lg transition duration-200">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition duration-200">Update</button>
                </div>
            </form>
        </div>
    </dialog>

    <dialog id="deleteModal" class="modal">
        <div class="modal-box">
            <h3 class="text-lg font-bold text-red-600">Konfirmasi Hapus Tugas</h3>
            <p class="mb-6">Apakah Anda yakin ingin menghapus tugas ini? Tindakan ini tidak dapat dibatalkan.</p>
            <form id="deleteForm" method="post" class="flex justify-end gap-4">
                @csrf
                @method('DELETE')
                <button type="button" onclick="deleteModal.close()" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium rounded-lg transition duration-200">Batal</button>
                <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition duration-200">Hapus</button>
            </form>
        </div>
    </dialog>

    <script>
        function openEditDialog(id, description, deadline, priority, status, user_id) {
            document.getElementById('editForm').action = `/tugas-teknisi/${id}`;
            document.getElementById('edit_description').value = description;
            document.getElementById('edit_deadline').value = deadline;
            document.getElementById('edit_priority').value = priority;
            document.getElementById('edit_status').value = status;
            document.getElementById('edit_user_id').value = user_id;
            editModal.showModal();
        }

        function openDeleteDialog(id) {
            document.getElementById('deleteForm').action = `/tugas-teknisi/${id}`;
            deleteModal.showModal();
        }
    </script>
    
@endsection
