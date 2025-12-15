@extends('layout')

@section('content')
<style>
    .search-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 2rem 1rem;
    }
    
    .search-header {
        text-align: center;
        margin-bottom: 2.5rem;
    }
    
    .search-header h2 {
        color: #2C3639;
        font-weight: 700;
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }
    
    .search-header p {
        color: #3F4E4F;
        font-size: 1rem;
    }
    
    .search-form {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(44, 54, 57, 0.1);
        margin-bottom: 2rem;
    }
    
    .search-input-group {
        display: flex;
        gap: 0.5rem;
    }
    
    .search-input-group input {
        flex: 1;
        padding: 0.875rem 1.25rem;
        border: 2px solid #3F4E4F;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: #f8f9fa;
    }
    
    .search-input-group input:focus {
        outline: none;
        border-color: #A27858;
        background: white;
        box-shadow: 0 0 0 3px rgba(162, 120, 88, 0.1);
    }
    
    .search-btn {
        padding: 0.875rem 2rem;
        background: #A27858;
        border: none;
        border-radius: 10px;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .search-btn:hover {
        background: #8a6547;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(162, 120, 88, 0.3);
    }
    
    .results-header {
        margin-bottom: 1.5rem;
    }
    
    .results-header h4 {
        color: #2C3639;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    
    .results-count {
        color: #3F4E4F;
        font-size: 0.9rem;
    }
    
    .song-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        box-shadow: 0 3px 15px rgba(44, 54, 57, 0.08);
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }
    
    .song-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 25px rgba(44, 54, 57, 0.15);
        border-color: #A27858;
    }
    
    .song-title {
        color: #2C3639;
        font-weight: 700;
        font-size: 1.25rem;
        margin-bottom: 0.5rem;
    }
    
    .song-artist {
        color: #3F4E4F;
        font-size: 1rem;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .song-artist i {
        color: #A27858;
    }
    
    .song-details {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        margin-top: 0.75rem;
    }
    
    .song-detail-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #3F4E4F;
        font-size: 0.9rem;
    }
    
    .song-detail-item i {
        color: #A27858;
    }
    
    .song-poster {
        width: 80px;
        height: 80px;
        border-radius: 10px;
        object-fit: cover;
        border: 2px solid #A27858;
    }
    
    .no-results {
        text-align: center;
        padding: 3rem 1rem;
        background: white;
        border-radius: 15px;
        box-shadow: 0 3px 15px rgba(44, 54, 57, 0.08);
    }
    
    .no-results i {
        font-size: 4rem;
        color: #A27858;
        margin-bottom: 1rem;
    }
    
    .no-results h5 {
        color: #2C3639;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    
    .no-results p {
        color: #3F4E4F;
    }
</style>

<div class="search-container">
    <div class="search-header">
        <h2><i class="bi bi-search me-2"></i>Cari Lagu</h2>
        <p>Temukan lagu favorit Anda dengan mudah</p>
    </div>

    <!-- FORM SEARCH -->
    <div class="search-form">
        <form action="{{ route('visitor.search.post') }}" method="POST">
            @csrf
            <div class="search-input-group">
                <input 
                    type="text" 
                    name="keyword" 
                    placeholder="Cari berdasarkan judul, artis, atau genre..." 
                    value="{{ $keyword ?? '' }}"
                    required
                >
                <button type="submit" class="search-btn">
                    <i class="bi bi-search me-2"></i>Cari
                </button>
            </div>
        </form>
    </div>

    <!-- HASIL SEARCH -->
    @isset($songs)
        <div class="results-header">
            <h4>Hasil Pencarian</h4>
            <div class="results-count">
                Ditemukan <strong>{{ $songs->count() }}</strong> lagu untuk "<strong>{{ $keyword }}</strong>"
            </div>
        </div>
        
        @forelse($songs as $song)
            <div class="song-card">
                <div class="d-flex gap-3">
                    @if($song->poster)
                        <img src="{{ asset($song->poster) }}" alt="{{ $song->title }}" class="song-poster">
                    @else
                        <div class="song-poster" style="background: #A27858; display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem;">
                            <i class="bi bi-music-note-beamed"></i>
                        </div>
                    @endif
                    <div class="flex-grow-1">
                        <div class="song-title">{{ $song->title }}</div>
                        <div class="song-artist">
                            <i class="bi bi-person"></i>
                            {{ $song->artist }}
                        </div>
                        <div class="song-details">
                            @if($song->album)
                                <div class="song-detail-item">
                                    <i class="bi bi-disc"></i>
                                    <span>{{ $song->album }}</span>
                                </div>
                            @endif
                            @if($song->genre)
                                <div class="song-detail-item">
                                    <i class="bi bi-tags"></i>
                                    <span>{{ $song->genre }}</span>
                                </div>
                            @endif
                            @if($song->release_year)
                                <div class="song-detail-item">
                                    <i class="bi bi-calendar"></i>
                                    <span>{{ $song->release_year }}</span>
                                </div>
                            @endif
                            @if($song->duration)
                                <div class="song-detail-item">
                                    <i class="bi bi-clock"></i>
                                    <span>{{ $song->duration }}s</span>
                                </div>
                            @endif
                            @if($song->rating)
                                <div class="song-detail-item">
                                    <i class="bi bi-star-fill" style="color: #ffc107;"></i>
                                    <span>{{ $song->rating }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="no-results">
                <i class="bi bi-search"></i>
                <h5>Tidak ada hasil ditemukan</h5>
                <p>Maaf, tidak ada lagu yang cocok dengan pencarian "<strong>{{ $keyword }}</strong>"</p>
            </div>
        @endforelse
    @endisset

</div>

@endsection
