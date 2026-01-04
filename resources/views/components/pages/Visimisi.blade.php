<x-GlobalLayout :title="$title ?? ''">
    <style>
        .visi-misi-section {
            background: #f9f9f9;
            padding: 60px 0;
        }

        .visi-title,
        .misi-title {
            font-size: 28px;
            font-weight: 700;
            color: #dc3545;
            margin-bottom: 20px;
        }

        .misi-list li {
            margin-bottom: 10px;
        }

        .visi-misi-section p,
        .misi-list {
            font-size: 16px;
        }

        @media (max-width: 767px) {

            .visi-title,
            .misi-title {
                text-align: center;
            }
        }
    </style>

    <section class="visi-misi-section" data-aos="fade-up">
        <div class="container">
            <div class="row align-items-start gy-4">
                <div class="col-md-6">
                    <h2 class="visi-title">Visi</h2>
                    <p class="lead">Mewujudkan Badan Eksekutif Mahasiswa (BEM) sebagai wadah aspirasi mahasiswa yang
                        inklusif, efektif, dan responsif. Melalui berbagai program dan kegiatan, BEM berkomitmen untuk
                        mengembangkan potensi mahasiswa agar menjadi individu yang kreatif, inovatif, kritis dan
                        berlandaskan, serta mampu memberikan kontribusi nyata bagi masyarakat dan bangsa.</p>
                </div>

                <div class="col-md-6">
                    <h3 class="misi-title">Misi</h3>
                    <ul class="misi-list list-unstyled">
                        <li><i class="bi bi-check-circle-fill text-danger me-2"></i> Meningkatkan komunikasi.</li>
                        <li><i class="bi bi-check-circle-fill text-danger me-2"></i> Menjadi jembatan antara mahasiswa
                            dan pihak kampus.</li>
                        <li><i class="bi bi-check-circle-fill text-danger me-2"></i> Meningkatkan kolektifitas dan
                            kolaboratif.</li>
                        <li><i class="bi bi-check-circle-fill text-danger me-2"></i> Responsif terhadap dinamika kampus.
                        </li>
                        <li><i class="bi bi-check-circle-fill text-danger me-2"></i> Responsif terhadap berbagai isu.
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</x-GlobalLayout>
