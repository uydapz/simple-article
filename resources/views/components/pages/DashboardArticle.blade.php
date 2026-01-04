<x-DashGlobeLayout :title="'Bilik Artikel'">
    <Alert />

    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('articles.create') }}" class="btn btn-primary d-flex align-items-center">
            <i class="bi bi-plus-lg me-2"></i> Tambah Artikel
        </a>
    </div>

    <div class="row" id="articles-list">
        @foreach ($articles as $article)
            <div class="col-md-4 mb-4 article-card" data-status="{{ $article->is_published ? 'published' : 'draft' }}">
                <div class="card h-100 shadow-sm border-0 rounded-3 article-hover">
                    @if ($article->image)
                        <img src="{{ asset('storage/' . $article->image) }}" class="card-img-top object-fit-cover"
                            alt="{{ $article->title }}" style="height: 180px;" />
                    @else
                        <img src="https://via.placeholder.com/400x180?text=No+Image"
                            class="card-img-top object-fit-cover" alt="No image" style="height: 180px;" />
                    @endif
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-truncate" title="{{ $article->title }}">{{ $article->title }}</h5>
                        <small class="text-muted mb-1" title="Penulis dan tanggal publikasi">
                            <i class="bi bi-person-fill"></i> {{ $article->author }}
                            &nbsp;&middot;&nbsp;
                            <i class="bi bi-calendar3"></i> {{ $article->created_at->translatedFormat('d M Y') }}
                        </small>
                        <small class="text-muted mb-2" title="Terakhir diubah">
                            <i class="bi bi-clock-history"></i> {{ $article->updated_at->diffForHumans() }}
                        </small>
                        <p class="card-text flex-grow-1">
                            {{ Str::limit(strip_tags($article->body), 130) }}
                        </p>
                        <a href="{{ route('articles.show', $article->id) }}"
                            class="btn btn-link p-0 mb-3 align-self-start">Read more &raquo;</a>
                        <div class="mt-auto d-flex justify-content-between">
                            <a href="{{ route('articles.edit', $article->id) }}"
                                class="btn btn-sm btn-warning d-flex align-items-center" data-bs-toggle="tooltip"
                                title="Edit Artikel">
                                <i class="bi bi-pencil-fill me-1"></i> Edit
                            </a>
                            <form id="delete-form-{{ $article->id }}"
                                action="{{ route('articles.destroy', $article->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-danger d-flex align-items-center"
                                    data-bs-toggle="tooltip" title="Hapus Artikel"
                                    onclick="confirmDelete({{ $article->id }})">
                                    <i class="bi bi-trash-fill me-1"></i> Hapus
                                </button>
                            </form>

                        </div>
                        @if ($article->is_published)
                            <span class="badge bg-success mt-3 align-self-start"
                                title="Status Publikasi">Published</span>
                        @else
                            <span class="badge bg-secondary mt-3 align-self-start" title="Status Publikasi">Draft</span>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(articleId) {
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: "Artikel ini akan dihapus permanen.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + articleId).submit();
                }
            });
        }
    </script>

    <style>
        .article-hover:hover {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, .15) !important;
            transform: translateY(-5px);
            transition: all 0.3s ease;
        }

        .card-img-top.object-fit-cover {
            object-fit: cover;
        }

        .btn-link {
            font-weight: 600;
            font-size: 0.95rem;
            color: #0d6efd;
            text-decoration: none;
        }

        .btn-link:hover {
            text-decoration: underline;
            color: #0a58ca;
        }
    </style>
</x-DashGlobeLayout>
