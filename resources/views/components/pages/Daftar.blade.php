<x-GlobalLayout :title="$title ?? ''">
    <style>
        .section-title {
            border-bottom: 2px solid #fff;
            margin-bottom: 20px;
            padding-bottom: 5px;
            font-weight: bold;
        }

        .card {
            background-color: #b22222;
            border: none;
            border-radius: 15px;
            transition: transform 0.3s;
            height: 100%;
        }

        .card:hover {
            transform: scale(1.03);
        }

        .card img {
            width: 100%;
            height: auto;
            border-radius: 10px;
            object-fit: cover;
        }

        .name {
            font-size: 1.1rem;
            color: #fff;
            font-weight: 600;
        }

        .role {
            font-size: 0.95rem;
            color: #f8d7da;
        }

        @media (max-width: 576px) {
            .card img {
                width: 50%;
                height: auto;
                border-radius: 10px;
                object-fit: cover;
                display: block;
                margin: 0 auto;
            }

            .name {
                font-size: 1rem;
            }

            .role {
                font-size: 0.9rem;
            }
        }
    </style>

    <div class="container py-5">
        <!-- Presma & Wapres -->
        <div class="mb-5">
            <h3 class="section-title">Presiden & Wakil Presiden Mahasiswa</h3>
            <div class="row g-4 justify-content-center">
                @php
                    $presma = [
                        ['name' => 'Julianto', 'role' => 'Presiden Mahasiswa'],
                        ['name' => 'Olga Krisandya H', 'role' => 'Wakil Presiden Mahasiswa'],
                    ];
                @endphp
                @foreach ($presma as $p)
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <div class="card p-3 text-center">
                            <img src="{{ asset('assets/img/anggota/' . $p['name'] . '.png') }}" alt="{{ $p['name'] }}">
                            <div class="card-body">
                                <div class="name">{{ $p['name'] }}</div>
                                <div class="role">{{ $p['role'] }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Sekretaris & Menkeu -->
        <div class="mb-5">
            <h3 class="section-title">B.P.H</h3>
            <div class="row g-4 justify-content-center">
                @php
                    $bph = [
                        ['name' => 'Mutmainah', 'role' => 'Sekretaris Pimpinan'],
                        ['name' => 'Khoirun Nisa', 'role' => 'Menteri Keuangan'],
                    ];
                @endphp
                @foreach ($bph as $p)
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <div class="card p-3 text-center">
                            <img src="{{ asset('assets/img/anggota/' . $p['name'] . '.png') }}" alt="{{ $p['name'] }}">
                            <div class="card-body">
                                <div class="name">{{ $p['name'] }}</div>
                                <div class="role">{{ $p['role'] }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Mendagri -->
        <div class="mb-5">
            <h3 class="section-title">Menteri Dalam Negeri</h3>
            <div class="row g-4 justify-content-center">
                @php
                    $mendagri = [
                        ['name' => 'Hendra Muansyah', 'role' => 'Koordinator'],
                        ['name' => 'Marsha Kurniawan', 'role' => 'Anggota'],
                    ];
                @endphp
                @foreach ($mendagri as $p)
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <div class="card p-3 text-center">
                            <img src="{{ asset('assets/img/anggota/' . $p['name'] . '.png') }}" alt="{{ $p['name'] }}">
                            <div class="card-body">
                                <div class="name">{{ $p['name'] }}</div>
                                <div class="role">{{ $p['role'] }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Menlu -->
        <div class="mb-5">
            <h3 class="section-title">Menteri Luar Negeri</h3>
            <div class="row g-4 justify-content-center">
                @php
                    $menlu = [
                        ['name' => 'Achmad Dani Z', 'role' => 'Koordinator'],
                        ['name' => 'Muhammad Lukman', 'role' => 'Anggota'],
                        ['name' => 'Gilang Abdi H', 'role' => 'Anggota'],
                    ];
                @endphp
                @foreach ($menlu as $p)
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <div class="card p-3 text-center">
                            <img src="{{ asset('assets/img/anggota/' . $p['name'] . '.png') }}" alt="{{ $p['name'] }}">
                            <div class="card-body">
                                <div class="name">{{ $p['name'] }}</div>
                                <div class="role">{{ $p['role'] }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Mendikbud -->
        <div class="mb-5">
            <h3 class="section-title">Menteri Pendidikan & Kebudayaan</h3>
            <div class="row g-4 justify-content-center">
                @php
                    $mendikbud = [
                        ['name' => 'Sumailah', 'role' => 'Koordinator'],
                        ['name' => 'Bryna Callista', 'role' => 'Anggota'],
                        ['name' => 'Novilianty Eka W', 'role' => 'Anggota'],
                    ];
                @endphp
                @foreach ($mendikbud as $p)
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <div class="card p-3 text-center">
                            <img src="{{ asset('assets/img/anggota/' . $p['name'] . '.png') }}" alt="{{ $p['name'] }}">
                            <div class="card-body">
                                <div class="name">{{ $p['name'] }}</div>
                                <div class="role">{{ $p['role'] }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Menfokom -->
        <div class="mb-5">
            <h3 class="section-title">Menteri Informasi & Komunikasi</h3>
            <div class="row g-4 justify-content-center">
                @php
                    $menfokom = [
                        ['name' => 'Raudhatul Jannah', 'role' => 'Koordinator'],
                        ['name' => 'Anindya Jelita M', 'role' => 'Anggota'],
                        ['name' => 'Achmad Daffa S.F', 'role' => 'Anggota'],
                    ];
                @endphp
                @foreach ($menfokom as $p)
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <div class="card p-3 text-center">
                            <img src="{{ asset('assets/img/anggota/' . $p['name'] . '.png') }}" alt="{{ $p['name'] }}">
                            <div class="card-body">
                                <div class="name">{{ $p['name'] }}</div>
                                <div class="role">{{ $p['role'] }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</x-GlobalLayout>
