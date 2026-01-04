<x-GlobalLayout :title="$article->title">
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                @if ($article->image)
                    <img src="{{ asset('storage/' . $article->image) }}" 
                         class="img-fluid rounded mb-4 shadow" 
                         alt="{{ $article->title }}">
                @endif

                <h1 class="fw-bold mb-3">{{ $article->title }}</h1>
                <p class="text-muted mb-2">
                    Oleh <strong>{{ $article->author }}</strong> • {{ $article->created_at->translatedFormat('d M Y') }}
                </p>

                <hr>

                <article class="mt-4" style="line-height: 1.8;">
                    {!! nl2br(e($article->body)) !!}
                </article>

                <div class="mt-5">
                    <a href="/article" class="btn btn-outline-primary">
                        ← Kembali ke daftar artikel
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-GlobalLayout>
