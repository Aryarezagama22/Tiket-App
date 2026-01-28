<x-layouts.admin title="Manajemen Event">

    {{-- Toast Success --}}
   @if (session('success'))
    <div class="toast toast-bottom toast-center">
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    </div>
@endif


    <div class="container mx-auto p-10">

        {{-- Header Section --}}
        <div class="flex items-center justify-between mb-6 bg-base-100 p-6 rounded-xl shadow-sm">
            <div>
                <h1 class="text-3xl font-bold">Manajemen Event</h1>
                <p class="text-sm text-gray-500 mt-1">
                    Kelola seluruh event yang tersedia
                </p>
            </div>

            <a href="{{ route('admin.events.create') }}"
               class="btn btn-primary gap-2">
                ➕ Tambah Event
            </a>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto rounded-xl bg-base-100 p-6 shadow-sm">
            <table class="table table-zebra">
                <thead>
                    <tr class="text-sm">
                        <th>No</th>
                        <th>Event</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($events as $index => $event)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        {{-- Judul --}}
                        <td>
                            <div class="font-semibold">
                                {{ $event->judul }}
                            </div>
                            <div class="text-xs text-gray-400">
                                {{ $event->tanggal_waktu->format('H:i') }} WIB
                            </div>
                        </td>

                        {{-- Kategori --}}
                        <td>
                            <span class="badge badge-outline">
                                {{ $event->kategori->nama }}
                            </span>
                        </td>

                        {{-- Tanggal --}}
                        <td>
                            {{ $event->tanggal_waktu->format('d M Y') }}
                        </td>

                        {{-- Lokasi --}}
                        <td>
                            <span class="badge badge-secondary">
                                {{ $event->lokasi->nama_lokasi ?? '-' }}
                            </span>
                        </td>

                        {{-- Aksi --}}
                        <td class="text-center space-x-1">
                            <a href="{{ route('admin.events.show', $event->id) }}"
                               class="btn btn-xs btn-info">
                                Detail
                            </a>

                            <a href="{{ route('admin.events.edit', $event->id) }}"
                               class="btn btn-xs btn-warning">
                                Edit
                            </a>

                            <button
                                class="btn btn-xs btn-error"
                                onclick="openDeleteModal(this)"
                                data-id="{{ $event->id }}">
                                Hapus
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-6 text-gray-400">
                            Tidak ada event tersedia.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Delete Modal --}}
    <dialog id="delete_modal" class="modal">
        <form method="POST" class="modal-box">
            @csrf
            @method('DELETE')

            <h3 class="text-lg font-bold mb-2">Hapus Event</h3>
            <p class="text-sm text-gray-500 mb-4">
                Apakah Anda yakin ingin menghapus event ini?
            </p>

            <div class="modal-action">
                <button class="btn btn-error" type="submit">Hapus</button>
                <button class="btn" type="button"
                        onclick="delete_modal.close()">
                    Batal
                </button>
            </div>
        </form>
    </dialog>

    <script>
        function openDeleteModal(button) {
            const id = button.dataset.id;
            const form = document.querySelector('#delete_modal form');
            form.action = `/admin/events/${id}`;
            delete_modal.showModal();
        }
    </script>

</x-layouts.admin>
