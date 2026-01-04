<x-GlobalLayout :title="$title ?? ''">
    <x-Hero />
    <x-Alert/>
    <!-- About Section -->
    <section id="about" class="about section">
        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <span>About Sandya Abyakta<br></span>
            <h2>About Sandya Abyakta</h2>
            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Animi optio iure iste placeat suscipit nesciunt?
            </p>
        </div><!-- End Section Title -->

        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-6 position-relative align-self-start" data-aos="fade-up" data-aos-delay="100">
                    <img src="assets/img/logo.png" class="img-fluid" alt="">
                    <iframe width="100%" height="315"
                        src="https://www.youtube.com/embed/CX9h3vjvCXw?si=MN18JDoBKDQCmmv7" frameborder="0"
                        allowfullscreen></iframe>
                </div>
                <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="200">
                    <h3>Lorem, ipsum dolor.</h3>
                    <p class="fst-italic">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Impedit a at soluta ab!
                    </p>
                    <ul>
                        <li><i class="bi bi-check2-all"></i> <span>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Debitis sint ducimus enim?</span>
                        </li>
                        <li><i class="bi bi-check2-all"></i> <span>Lorem ipsum dolor sit amet consectetur adipisicing elit. Nostrum voluptate consectetur esse obcaecati, voluptates fugiat!</span>
                        </li>
                        <li><i class="bi bi-check2-all"></i> <span>Lorem ipsum dolor sit amet consectetur adipisicing elit. Sunt odio odit, id officiis quia impedit nisi eveniet aut laboriosam.
                                mendalam.</span></li>
                    </ul>
                    <p>
                        Lorem ipsum dolor sit, amet consectetur adipisicing elit. Fugit nam eveniet quidem animi totam, nulla esse deserunt. Expedita impedit magnam numquam repellat ea sequi deserunt laborum earum consequatur repellendus quia hic, quod atque quos dolorem.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- /About Section -->

    <!-- Call To Action Section -->
    <section id="call-to-action" class="call-to-action section accent-background">

        <div class="container">
            <div class="row justify-content-center" data-aos="zoom-in" data-aos-delay="100">
                <div class="col-xl-10">
                    <div class="text-center">
                        <h3>Kunjungi website universitas kami</h3>
                        <p>"Temukan lebih banyak tentang kami dan lebih dekat dengan mengunjungi website kami. Semua
                            informasi, layanan, serta kabar terbaru tersedia hanya dengan satu klik!"</p>
                        <a class="cta-btn" href="https://unigamalang.ac.id">Kunjungi</a>
                    </div>
                </div>
            </div>
        </div>

    </section>
    <!-- /Call To Action Section -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <span>Contact Personal</span>
            <h2>Contact Personal</h2>
            <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Vero atque non ipsam iure optio nostrum.</p>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row gy-4">

                <div class="col-lg-5">

                    <div class="info-wrap">
                        <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
                            <i class="bi bi-geo-alt flex-shrink-0"></i>
                            <div>
                                <h3>Alamat</h3>
                                <p>Jl. Mertojoyo Blk. I, Merjosari, Kec. Lowokwaru, Kota Malang, Jawa Timur 65144</p>
                            </div>
                        </div>
                        <div id="map" style="height: 400px;"></div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <form action="#" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
                        <div class="row gy-4">
                            <div class="col-md-12">
                                <label for="name" class="pb-2">Nama</label>
                                <input type="text" name="name" id="name" class="form-control" required>
                            </div>
                            <div class="col-md-12">
                                <label for="message" class="pb-2">Pesan</label>
                                <textarea class="form-control" name="message" rows="10" id="message" required></textarea>
                            </div>

                            <div class="col-md-12 text-center">
                                <button type="button" class="btn btn-danger" id="form-submit">Send Message</button>
                            </div>

                        </div>
                    </form>
                </div><!-- End Contact Form -->
                <script>
                    document.addEventListener("DOMContentLoaded", function() {
                        document.getElementById("form-submit").addEventListener("click", function() {
                            const name = document.getElementById("name").value;
                            const message = document.getElementById("message").value;

                            const whatsappUrl =
                                `https://wa.me/#=Nama:%20${encodeURIComponent(name)}%0APesan:%20${encodeURIComponent(message)}`;
                            window.location.href = whatsappUrl;
                        });
                    });


                    document.addEventListener('DOMContentLoaded', function() {
                        // Inisialisasi peta
                        var map = L.map('map').setView([-7.940338224519391, 112.60240352236619], 15);

                        // Tambahkan layer peta (OpenStreetMap)
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                        }).addTo(map);

                        // Tambahkan marker (opsional)
                        L.marker([-7.94013274920939, 112.6024598668583]).addTo(map)
                            .bindPopup('UNIGA Malang')
                            .openPopup();
                    });
                </script>
            </div>

        </div>

    </section>
    <!-- /Contact Section -->
</x-GlobalLayout>
