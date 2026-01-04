<x-DashGlobeLayout :title="$article->title">
    <div class="container my-5">
        <div class="card shadow-lg">
            @if ($article->image)
                <img src="{{ asset('storage/' . $article->image) }}" 
                     class="card-img-top img-fluid" 
                     alt="Gambar Artikel" 
                     style="max-height: 400px; object-fit: cover;">
            @endif

            <div class="card-body">
                <h1 class="card-title h3 fw-bold">{{ $article->title }}</h1>
                <p class="text-muted mb-3">
                    Oleh <strong>{{ $article->author }}</strong> • {{ $article->created_at->format('d M Y') }}
                </p>

                <div class="mb-4" style="white-space: pre-line;">
                    {!! nl2br(e($article->body)) !!}
                </div>

                <span class="badge {{ $article->is_published ? 'bg-success' : 'bg-secondary' }}">
                    {{ $article->is_published ? 'Telah Diterbitkan' : 'Draft' }}
                </span>

                <div class="mt-4">
                    <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-warning me-2">
                        ✏️ Edit
                    </a>
                    <a href="{{ route('articles.index') }}" class="btn btn-secondary">
                        ← Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-DashGlobeLayout>
