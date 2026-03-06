<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mata Kuliah - KampusApp</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Open Sans', sans-serif; }
        .modal { transition: opacity 0.25s ease; }
        body.modal-active { overflow-x: hidden; overflow-y: hidden !important; }
    </style>
</head>

<body class="bg-background text-foreground min-h-screen pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Daftar Mata Kuliah</h1>
                <p class="text-muted-foreground mt-1">Kelola data kurikulum dan jadwal perkuliahan Anda.</p>
            </div>
            <button onclick="toggleModal('modal-create')" 
                class="inline-flex items-center px-5 py-2.5 bg-primary text-primary-foreground font-semibold rounded-radius shadow-sm hover:opacity-90 transition-all focus:ring-2 focus:ring-ring focus:ring-offset-2">
                <i data-lucide="plus" class="w-5 h-5 mr-2"></i>
                Tambah Mata Kuliah
            </button>
        </div>

        <!-- Success Message -->
        @if(session('success'))
        <div class="mb-6 p-4 bg-accent text-accent-foreground rounded-radius border border-primary/20 flex items-center animate-in fade-in slide-in-from-top-4">
            <i data-lucide="check-circle" class="w-5 h-5 mr-3 text-primary"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
        @endif

        <!-- Error Messages -->
        @if($errors->any())
        <div class="mb-6 p-4 bg-destructive/10 text-destructive rounded-radius border border-destructive/20 animate-in fade-in slide-in-from-top-4 text-sm">
            <div class="flex items-center mb-2">
                <i data-lucide="alert-circle" class="w-5 h-5 mr-2"></i>
                <span class="font-bold">Mohon perbaiki kesalahan berikut:</span>
            </div>
            <ul class="list-disc list-inside ml-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Table Card -->
        <div class="bg-card text-card-foreground rounded-radius border border-border overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-muted/50 border-b border-border">
                            <th class="px-6 py-4 font-semibold text-sm">KODE</th>
                            <th class="px-6 py-4 font-semibold text-sm">NAMA MATA KULIAH</th>
                            <th class="px-6 py-4 font-semibold text-sm text-center">SKS</th>
                            <th class="px-6 py-4 font-semibold text-sm text-center">SEMESTER</th>
                            <th class="px-6 py-4 font-semibold text-sm">JURUSAN</th>
                            <th class="px-6 py-4 font-semibold text-sm">RUANGAN</th>
                            <th class="px-6 py-4 font-semibold text-sm">DOSEN</th>
                            <th class="px-6 py-4 font-semibold text-sm text-right">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse($matkul as $m)
                        <tr class="hover:bg-muted/30 transition-colors group">
                            <td class="px-6 py-4 whitespace-nowrap font-mono text-xs font-bold text-primary">{{ $m->kode_mk }}</td>
                            <td class="px-6 py-4 whitespace-nowrap font-medium">{{ $m->nama_mk }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">{{ $m->sks }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">{{ $m->semester }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-muted-foreground">{{ $m->jurusan }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span class="px-2 py-1 bg-accent rounded-md text-accent-foreground text-xs font-semibold">{{ $m->ruangan ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm italic text-muted-foreground">{{ $m->dosen ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                <div class="flex items-center justify-end space-x-2">
                                    <button 
                                        onclick="openEditModal({{ json_encode($m) }})"
                                        class="p-2 text-muted-foreground hover:text-primary hover:bg-primary/10 rounded-full transition-all"
                                        title="Edit">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </button>
                                    <form action="{{ route('matkul.destroy', $m->id) }}" method="POST" class="inline" id="delete-form-{{ $m->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" 
                                            onclick="confirmDelete({{ $m->id }})"
                                            class="p-2 text-muted-foreground hover:text-destructive hover:bg-destructive/10 rounded-full transition-all"
                                            title="Hapus">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-muted-foreground">
                                <div class="flex flex-col items-center">
                                    <i data-lucide="folder-open" class="w-12 h-12 mb-4 opacity-20"></i>
                                    <p class="text-lg font-medium italic">Belum ada data mata kuliah.</p>
                                    <p class="text-sm">Klik tombol "Tambah Mata Kuliah" untuk memulai.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Create Modal -->
    <div id="modal-create" class="modal opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-50">
        <div class="modal-overlay absolute w-full h-full bg-secondary/60 backdrop-blur-sm" onclick="toggleModal('modal-create')"></div>
        
        <div class="modal-container bg-card w-11/12 md:max-w-lg mx-auto rounded-radius shadow-2xl z-50 overflow-y-auto border border-border animate-in zoom-in-95 duration-200">
            <div class="modal-content py-6 text-left px-8">
                <!-- Title -->
                <div class="flex justify-between items-center pb-6 border-b border-border">
                    <p class="text-2xl font-bold text-foreground">Tambah Mata Kuliah</p>
                    <button class="modal-close cursor-pointer z-50 hover:bg-muted p-2 rounded-full transition-all" onclick="toggleModal('modal-create')">
                        <i data-lucide="x" class="w-6 h-6"></i>
                    </button>
                </div>

                <!-- Body -->
                <form action="{{ route('matkul.store') }}" method="POST" class="mt-6 space-y-4">
                    @csrf
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-1">
                            <label class="block text-sm font-semibold mb-1 text-muted-foreground">Kode MK</label>
                            <input type="text" name="kode_mk" required maxlength="10"
                                class="w-full px-4 py-2.5 bg-input border border-border rounded-lg focus:ring-2 focus:ring-ring focus:border-transparent outline-none transition-all" placeholder="MK001">
                        </div>
                        <div class="col-span-1">
                            <label class="block text-sm font-semibold mb-1 text-muted-foreground">Jurusan</label>
                            <input type="text" name="jurusan" required
                                class="w-full px-4 py-2.5 bg-input border border-border rounded-lg focus:ring-2 focus:ring-ring focus:border-transparent outline-none transition-all" placeholder="Informatika">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1 text-muted-foreground">Nama Mata Kuliah</label>
                        <input type="text" name="nama_mk" required
                            class="w-full px-4 py-2.5 bg-input border border-border rounded-lg focus:ring-2 focus:ring-ring focus:border-transparent outline-none transition-all" placeholder="Pemrograman Web">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-1">
                            <label class="block text-sm font-semibold mb-1 text-muted-foreground">SKS</label>
                            <input type="number" name="sks" required min="1" max="6"
                                class="w-full px-4 py-2.5 bg-input border border-border rounded-lg focus:ring-2 focus:ring-ring focus:border-transparent outline-none transition-all" placeholder="3">
                        </div>
                        <div class="col-span-1">
                            <label class="block text-sm font-semibold mb-1 text-muted-foreground">Semester</label>
                            <input type="number" name="semester" required min="1" max="8"
                                class="w-full px-4 py-2.5 bg-input border border-border rounded-lg focus:ring-2 focus:ring-ring focus:border-transparent outline-none transition-all" placeholder="4">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-1">
                            <label class="block text-sm font-semibold mb-1 text-muted-foreground">Ruangan</label>
                            <input type="text" name="ruangan"
                                class="w-full px-4 py-2.5 bg-input border border-border rounded-lg focus:ring-2 focus:ring-ring focus:border-transparent outline-none transition-all" placeholder="Lab 1">
                        </div>
                        <div class="col-span-1">
                            <label class="block text-sm font-semibold mb-1 text-muted-foreground">Dosen Pengampu</label>
                            <input type="text" name="dosen"
                                class="w-full px-4 py-2.5 bg-input border border-border rounded-lg focus:ring-2 focus:ring-ring focus:border-transparent outline-none transition-all" placeholder="Budi, S.Kom">
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="flex justify-end pt-8 space-x-3">
                        <button type="button" onclick="toggleModal('modal-create')"
                            class="px-6 py-2.5 bg-muted text-foreground font-semibold rounded-radius hover:bg-muted/80 transition-all">Batal</button>
                        <button type="submit"
                            class="px-6 py-2.5 bg-primary text-primary-foreground font-semibold rounded-radius shadow-md hover:opacity-90 transition-all">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="modal-edit" class="modal opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-50">
        <div class="modal-overlay absolute w-full h-full bg-secondary/60 backdrop-blur-sm" onclick="toggleModal('modal-edit')"></div>
        
        <div class="modal-container bg-card w-11/12 md:max-w-lg mx-auto rounded-radius shadow-2xl z-50 overflow-y-auto border border-border scale-95 transition-transform duration-200">
            <div class="modal-content py-6 text-left px-8">
                <!-- Title -->
                <div class="flex justify-between items-center pb-6 border-b border-border">
                    <p class="text-2xl font-bold text-foreground">Edit Mata Kuliah</p>
                    <button class="modal-close cursor-pointer z-50 hover:bg-muted p-2 rounded-full transition-all" onclick="toggleModal('modal-edit')">
                        <i data-lucide="x" class="w-6 h-6"></i>
                    </button>
                </div>

                <!-- Body -->
                <form id="edit-form" method="POST" class="mt-6 space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-1">
                            <label class="block text-sm font-semibold mb-1 text-muted-foreground">Kode MK</label>
                            <input type="text" name="kode_mk" id="edit-kode_mk" required maxlength="10"
                                class="w-full px-4 py-2.5 bg-input border border-border rounded-lg focus:ring-2 focus:ring-ring focus:border-transparent outline-none transition-all">
                        </div>
                        <div class="col-span-1">
                            <label class="block text-sm font-semibold mb-1 text-muted-foreground">Jurusan</label>
                            <input type="text" name="jurusan" id="edit-jurusan" required
                                class="w-full px-4 py-2.5 bg-input border border-border rounded-lg focus:ring-2 focus:ring-ring focus:border-transparent outline-none transition-all">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1 text-muted-foreground">Nama Mata Kuliah</label>
                        <input type="text" name="nama_mk" id="edit-nama_mk" required
                            class="w-full px-4 py-2.5 bg-input border border-border rounded-lg focus:ring-2 focus:ring-ring focus:border-transparent outline-none transition-all">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-1">
                            <label class="block text-sm font-semibold mb-1 text-muted-foreground">SKS</label>
                            <input type="number" name="sks" id="edit-sks" required min="1" max="6"
                                class="w-full px-4 py-2.5 bg-input border border-border rounded-lg focus:ring-2 focus:ring-ring focus:border-transparent outline-none transition-all">
                        </div>
                        <div class="col-span-1">
                            <label class="block text-sm font-semibold mb-1 text-muted-foreground">Semester</label>
                            <input type="number" name="semester" id="edit-semester" required min="1" max="8"
                                class="w-full px-4 py-2.5 bg-input border border-border rounded-lg focus:ring-2 focus:ring-ring focus:border-transparent outline-none transition-all">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-1">
                            <label class="block text-sm font-semibold mb-1 text-muted-foreground">Ruangan</label>
                            <input type="text" name="ruangan" id="edit-ruangan"
                                class="w-full px-4 py-2.5 bg-input border border-border rounded-lg focus:ring-2 focus:ring-ring focus:border-transparent outline-none transition-all">
                        </div>
                        <div class="col-span-1">
                            <label class="block text-sm font-semibold mb-1 text-muted-foreground">Dosen Pengampu</label>
                            <input type="text" name="dosen" id="edit-dosen"
                                class="w-full px-4 py-2.5 bg-input border border-border rounded-lg focus:ring-2 focus:ring-ring focus:border-transparent outline-none transition-all">
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="flex justify-end pt-8 space-x-3">
                        <button type="button" onclick="toggleModal('modal-edit')"
                            class="px-6 py-2.5 bg-muted text-foreground font-semibold rounded-radius hover:bg-muted/80 transition-all">Batal</button>
                        <button type="submit"
                            class="px-6 py-2.5 bg-primary text-primary-foreground font-semibold rounded-radius shadow-md hover:opacity-90 transition-all">Update Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function toggleModal(modalId) {
            const modal = document.getElementById(modalId);
            const body = document.querySelector('body');
            
            if (modal.classList.contains('opacity-0')) {
                modal.classList.remove('opacity-0', 'pointer-events-none');
                modal.querySelector('.modal-container').classList.add('scale-100');
                modal.querySelector('.modal-container').classList.remove('scale-95');
                body.classList.add('modal-active');
            } else {
                modal.classList.add('opacity-0', 'pointer-events-none');
                modal.querySelector('.modal-container').classList.remove('scale-100');
                modal.querySelector('.modal-container').classList.add('scale-95');
                body.classList.remove('modal-active');
            }
        }

        function openEditModal(data) {
            const form = document.getElementById('edit-form');
            form.action = `/matkul/${data.id}`;
            
            document.getElementById('edit-kode_mk').value = data.kode_mk;
            document.getElementById('edit-nama_mk').value = data.nama_mk;
            document.getElementById('edit-jurusan').value = data.jurusan;
            document.getElementById('edit-sks').value = data.sks;
            document.getElementById('edit-semester').value = data.semester;
            document.getElementById('edit-ruangan').value = data.ruangan || '';
            document.getElementById('edit-dosen').value = data.dosen || '';
            
            toggleModal('modal-edit');
        }

        function confirmDelete(id) {
            if (confirm('Apakah Anda yakin ingin menghapus data mata kuliah ini?')) {
                // Since this is a simple demo, we use confirm alert as requested.
                // We actually need a DELETE route. I'll make sure it's added.
                const form = document.getElementById(`delete-form-${id}`);
                form.submit();
            }
        }
    </script>
</body>

</html>