<x-GlobalLayout title="Artikel">
    <div class="container my-5">
        <h1 class="mb-4 fw-bold text-center">Artikel Terbaru</h1>

        {{-- Search Form --}}
        <form method="GET" action="/article" class="mb-4">
            <div class="input-group">
                <input type="text" 
                       name="search" 
                       class="form-control" 
                       placeholder="Cari artikel..." 
                       value="{{ request('search') }}">
                <button class="btn btn-outline-primary" type="submit">Cari</button>
            </div>
        </form>

        {{-- Articles List --}}
        <div class="row">
            @forelse ($articles as $article)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        @if ($article->image)
                            <img src="{{ asset('storage/' . $article->image) }}" 
                                 class="card-img-top" 
                                 alt="{{ $article->title }}" 
                                 style="height: 200px; object-fit: cover;">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ Str::limit($article->title, 60) }}</h5>
                            <p class="text-muted small mb-2">
                                Oleh <strong>{{ $article->author }}</strong><br>
                                {{ $article->created_at->translatedFormat('d M Y') }}
                            </p>
                            <p class="card-text flex-grow-1">
                                {{ Str::limit(strip_tags($article->body), 100) }}
                            </p>
                            <a href="/article/{{  $article->id }}" class="btn btn-primary mt-auto">
                                Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="text-muted">Tidak ada artikel ditemukan.</p>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-center">
            {{ $articles->withQueryString()->links() }}
        </div>
    </div>
</x-GlobalLayout>
