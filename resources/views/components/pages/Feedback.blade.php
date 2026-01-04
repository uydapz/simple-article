<x-GlobalLayout :title="$title ?? ''">
    <div class="container p-3">
        <style>
            label {
                font-size: 16px;
            }
        </style>
        <x-Alert />
        <x-CheckVal />
        <section id="contact" class="contact section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <span>Kritik Saran / Ask Something</span>
                <h3>Kritik Saran / Ask Something</h3>
                <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Vero atque non ipsam iure optio nostrum.
                </p>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-4">
                    <div class="col-lg-12">
                        <form id="registrationForm" action="/feedback/send" method="POST"
                            enctype="multipart/form-data">
                            @method('POST')
                            @csrf
                            <div class="row gy-4">
                                <div class="col-md-12">
                                    <label for="nama" class="form-label">Nama</label>
                                    <input type="text" class="form-control" id="nama" name="nama"
                                        placeholder="Nama" value="{{ old('nama') }}" />
                                </div>
                                <div class="col-md-12">
                                    <label for="type" class="form-label">Tipe konten</label>
                                    <select class="form-control" id="type" name="type">
                                        <option value="">-- Pilih Tipe --</option>
                                        <option value="1">Kritik</option>
                                        <option value="0">Saran</option>
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <label for="no_telp" class="form-label">No Telepon</label>
                                    <input type="number" class="form-control" id="no_telp" name="no_telp"
                                        placeholder="No Telepon" value="{{ old('no_telp') }}" />
                                </div>
                                <div class="col-md-12">
                                    <label for="tipe_pengirim" class="form-label">Tipe Pengirim</label>
                                    <select class="form-control" id="tipe_pengirim" name="tipe_pengirim">
                                        <option value="">-- Pilih Tipe --</option>
                                        <option value="internal">Internal</option>
                                        <option value="external">External</option>
                                    </select>
                                </div>
                                <div class="col-md-12" id="jurusan-field" style="display:none;">
                                    <label for="jurusan" class="form-label">Jurusan</label>
                                    <input type="text" class="form-control" id="jurusan"
                                        placeholder="Contoh: Teknik Informatika">
                                </div>

                                <div class="col-md-12" id="instansi-field" style="display:none;">
                                    <label for="instansi" class="form-label">Instansi</label>
                                    <input type="text" class="form-control" id="instansi"
                                        placeholder="Contoh: Universitas Brawijaya">
                                </div>

                                <!-- Field ident yang dikirim ke server -->
                                <input type="hidden" name="ident" id="ident">
                                <div class="col-md-12">
                                    <label for="konten" class="form-label">Pesan</label>
                                    <textarea type="text" class="form-control" id="konten" name="konten" placeholder="Kritik saran/pertanyaan"
                                        value="{{ old('konten') }}" rows="10" /></textarea>
                                </div>

                                <div class="col-md-12 text-center">
                                    <button type="submit" class="btn btn-danger" id="form-submit">Send
                                        Message</button>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </section>
    </div>
    <script>
        document.getElementById('tipe_pengirim').addEventListener('change', function() {
            const tipe = this.value;
            const jurusanField = document.getElementById('jurusan-field');
            const instansiField = document.getElementById('instansi-field');
            const identInput = document.getElementById('ident');

            if (tipe === 'internal') {
                jurusanField.style.display = 'block';
                instansiField.style.display = 'none';
                identInput.value = ''; // kosongkan dulu
            } else if (tipe === 'external') {
                jurusanField.style.display = 'none';
                instansiField.style.display = 'block';
                identInput.value = '';
            }
        });

        document.getElementById('registrationForm').addEventListener('submit', function() {
            const tipe = document.getElementById('tipe_pengirim').value;
            const identInput = document.getElementById('ident');

            if (tipe === 'internal') {
                identInput.value = document.getElementById('jurusan').value;
            } else if (tipe === 'external') {
                identInput.value = document.getElementById('instansi').value;
            }
        });
    </script>
</x-GlobalLayout>
