<x-DashGlobeLayout :title="'Bilik Konten'">
    <div class="row">
        <div class="mb-3 text-end">
            <button class="btn btn-danger btn-sm" onclick="hapusSemua()">🗑️ Hapus Semua Konten Dibaca</button>
        </div>

        {{-- Kolom Belum Dibaca --}}
        <div class="col-md-6">
            <h5 class="text-primary">📥 Belum Dibaca</h5>

            {{-- Saran --}}
            <h6 class="mt-3">🟢 Saran</h6>
            @foreach ($belumDibaca[0] ?? [] as $konten)
                <div class="card mb-3 p-3 border-primary">
                    <div class="card-body">
                        <strong>Nama: {{ $konten->nama }}</strong><br>
                        <strong>Ident: {{ $konten->ident }}</strong><br>
                        <small>No telepon: {{ $konten->no_telp }}</small><br>
                        <p>Isi konten: {{ $konten->konten }}</p>
                        <button class="btn btn-warning btn-sm" onclick="konfirmasi({{ $konten->id }})"
                            data-toggle="tooltip" title="Tandai sebagai sudah dibaca">Sudah Dibaca</button>
                    </div>
                </div>
            @endforeach

            {{-- Kritik --}}
            <h6 class="mt-3">🟡 Kritik</h6>
            @foreach ($belumDibaca[1] ?? [] as $konten)
                <div class="card mb-3 p-3 border-warning">
                    <div class="card-body">
                        <strong>Nama: {{ $konten->nama }}</strong><br>
                        <strong>Ident: {{ $konten->ident }}</strong><br>
                        <small>No telepon: {{ $konten->no_telp }}</small><br>
                        <p>Isi konten: {{ $konten->konten }}</p>
                        <button class="btn btn-warning btn-sm" onclick="konfirmasi({{ $konten->id }})"
                            data-toggle="tooltip" title="Tandai sebagai sudah dibaca">Sudah Dibaca</button>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Kolom Sudah Dibaca --}}
        <div class="col-md-6">
            <h5 class="text-success">✅ Sudah Dibaca</h5>

            {{-- Saran --}}
            <h6 class="mt-3">🟢 Saran</h6>
            @foreach ($sudahDibaca[0] ?? [] as $konten)
                <div class="card mb-3 p-3 border-success">
                    <div class="card-body">
                        <strong>Nama: {{ $konten->nama }}</strong><br>
                        <strong>Ident: {{ $konten->ident }}</strong><br>
                        <small>No telepon: {{ $konten->no_telp }}</small><br>
                        <p>Isi konten: {{ $konten->konten }}</p>
                    </div>
                </div>
            @endforeach

            {{-- Kritik --}}
            <h6 class="mt-3">🟡 Kritik</h6>
            @foreach ($sudahDibaca[1] ?? [] as $konten)
                <div class="card mb-3 p-3 border-warning">
                    <div class="card-body">
                        <strong>Nama: {{ $konten->nama }}</strong><br>
                        <strong>Ident: {{ $konten->ident }}</strong><br>
                        <small>No telepon: {{ $konten->no_telp }}</small><br>
                        <p>Isi konten: {{ $konten->konten }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <script>
        function konfirmasi(id) {
            fetch(`/dashboard/konten/${id}/konfirmasi`, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    alert(data.message);
                    location.reload();
                });
        }

        // Initialize tooltips
        $(function() {
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function konfirmasi(id) {
            fetch(`/dashboard/konten/${id}/konfirmasi`, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Sukses!',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => location.reload());
                });
        }

        function hapusSemua() {
            Swal.fire({
                title: 'Yakin ingin menghapus semua konten yang sudah dibaca?',
                text: "Tindakan ini tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus semua!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/dashboard/konten/hapus-semua`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json'
                            }
                        })
                        .then(res => res.json())
                        .then(data => {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: data.message,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => location.reload());
                        });
                }
            });
        }

        // Tooltip init
        $(function() {
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>

</x-DashGlobeLayout>
