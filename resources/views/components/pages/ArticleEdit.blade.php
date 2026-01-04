<x-DashGlobeLayout :title="'Edit Artikel'">
    <div class="card mx-auto" style="max-width: 600px;">
        <div class="card-body">
            <h3 class="card-title mb-4">Edit Artikel</h3>
            <form action="{{ route('articles.update', $article->id) }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT') <!-- Use PUT method for updating -->

                <div class="mb-3">
                    <label for="title" class="form-label">Judul</label>
                    <input type="text" 
                           name="title" 
                           id="title" 
                           class="form-control @error('title') is-invalid @enderror" 
                           value="{{ old('title', $article->title) }}" 
                           required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="body" class="form-label">Isi Artikel</label>
                    <textarea name="body" 
                              id="body" 
                              rows="6" 
                              class="form-control @error('body') is-invalid @enderror" 
                              required>{{ old('body', $article->body) }}</textarea>
                    @error('body')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="author" class="form-label">Penulis</label>
                    <input type="text" 
                           name="author" 
                           id="author" 
                           class="form-control @error('author') is-invalid @enderror" 
                           value="{{ old('author', $article->author) }}" 
                           required>
                    @error('author')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">Gambar (opsional)</label>
                    <input type="file" 
                           name="image" 
                           id="image" 
                           accept="image/*"
                           class="form-control @error('image') is-invalid @enderror">
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" 
                           name="is_published" 
                           id="is_published" 
                           value="1" 
                           class="form-check-input" 
                           {{ $article->is_published ? 'checked' : '' }}>
                    <label for="is_published" class="form-check-label">Terbitkan langsung</label>
                </div>

                <button type="submit" class="btn btn-primary">Update Artikel</button>
                <a href="{{ route('articles.index') }}" class="btn btn-secondary ms-2">Batal</a>
            </form>
        </div>
    </div>
</x-DashGlobeLayout>