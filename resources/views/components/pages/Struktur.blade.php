<x-GlobalLayout :title="$title ?? ''">
    <style>
        body {
            background-color: #960b0b;
            color: white;
        }

        .jabatan-box {
            background-color: white;
            color: #960b0b;
            border-radius: 12px;
            padding: 12px 15px;
            text-align: center;
            font-weight: bold;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
            position: relative;
            margin-bottom: 20px;
        }

        .line-down::after {
            content: "";
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            height: 20px;
            width: 2px;
            background-color: white;
        }

        @media (max-width: 576px) {
            .jabatan-box {
                font-size: 14px;
                padding: 10px;
            }
        }
    </style>

    <div class="container py-5">

        <!-- Presma & Wapres -->
        <div class="row justify-content-center">
            <div class="col-12 col-md-5">
                <div class="jabatan-box line-down">Julianto<br><small>Presiden Mahasiswa</small></div>
            </div>
            <div class="col-12 col-md-5">
                <div class="jabatan-box line-down">Olga Krisandya H<br><small>Wakil Presiden</small></div>
            </div>
        </div>

        <!-- Sekpim & Menkeu -->
        <div class="row justify-content-center">
            <div class="col-12 col-md-5">
                <div class="jabatan-box line-down">Mutmainah<br><small>Sekretaris Pimpinan</small></div>
            </div>
            <div class="col-12 col-md-5">
                <div class="jabatan-box line-down">Khoirun Nisa<br><small>Menteri Keuangan</small></div>
            </div>
        </div>

        <!-- Mendagri -->
        <div class="row justify-content-center">
            <div class="col-12 col-md-4">
                <div class="jabatan-box line-down">Hendra Muansyah<br><small>Koordinator Mendagri</small></div>
            </div>
            <div class="col-12 col-md-4">
                <div class="jabatan-box line-down">Marsha Kurniawan<br><small>Anggota Mendagri</small></div>
            </div>
        </div>

        <!-- Menlu -->
        <div class="row justify-content-center">
            <div class="col-12 col-md-3">
                <div class="jabatan-box line-down">Achmad Dani Z<br><small>Koordinator Menlu</small></div>
            </div>
            <div class="col-12 col-md-3">
                <div class="jabatan-box line-down">Muhammad Lukman<br><small>Anggota Menlu</small></div>
            </div>
            <div class="col-12 col-md-3">
                <div class="jabatan-box line-down">Gilang Abdi H<br><small>Anggota Menlu</small></div>
            </div>
        </div>

        <!-- Mendikbud -->
        <div class="row justify-content-center">
            <div class="col-12 col-md-3">
                <div class="jabatan-box line-down">Sumailah<br><small>Koordinator Mendikbud</small></div>
            </div>
            <div class="col-12 col-md-3">
                <div class="jabatan-box line-down">Bryna Callista<br><small>Anggota Mendikbud</small></div>
            </div>
            <div class="col-12 col-md-3">
                <div class="jabatan-box line-down">Novilianty Eka W<br><small>Anggota Mendikbud</small></div>
            </div>
        </div>

        <!-- Menfokom -->
        <div class="row justify-content-center">
            <div class="col-12 col-md-3">
                <div class="jabatan-box">Raudhatul Jannah<br><small>Koordinator Menfokom</small></div>
            </div>
            <div class="col-12 col-md-3">
                <div class="jabatan-box">Anindya Jelita M<br><small>Anggota Menfokom</small></div>
            </div>
            <div class="col-12 col-md-3">
                <div class="jabatan-box">Achmad Daffa S.F<br><small>Anggota Menfokom</small></div>
            </div>
        </div>

    </div>
</x-GlobalLayout>
