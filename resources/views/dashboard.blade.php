@extends('layout')

@section('content')
<style>
    .dashboard-wrapper {
        padding: 3rem 0;
    }
    
    .dashboard-header {
        text-align: center;
        margin-bottom: 3rem;
    }
    
    .dashboard-header h1 {
        color: #2C3639;
        font-weight: 700;
        font-size: 2.5rem;
        margin-bottom: 0.5rem;
    }
    
    .dashboard-header p {
        color: #3F4E4F;
        font-size: 1.1rem;
    }
    
    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        max-width: 900px;
        margin: 0 auto;
    }
    
    .dashboard-card {
        background: #DCD7C9;
        border-radius: 20px;
        padding: 2.5rem;
        text-align: center;
        transition: all 0.3s ease;
        box-shadow: 0 10px 30px rgba(44, 54, 57, 0.1);
        border: 2px solid transparent;
        text-decoration: none;
        display: block;
        color: inherit;
    }
    
    .dashboard-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(44, 54, 57, 0.2);
        border-color: #A27858;
        text-decoration: none;
        color: inherit;
    }
    
    .dashboard-card-icon {
        font-size: 4rem;
        color: #A27858;
        margin-bottom: 1.5rem;
        display: block;
    }
    
    .dashboard-card h3 {
        color: #2C3639;
        font-weight: 700;
        font-size: 1.75rem;
        margin-bottom: 0.75rem;
    }
    
    .dashboard-card p {
        color: #3F4E4F;
        font-size: 1rem;
        margin: 0;
    }
    
    .welcome-message {
        background: linear-gradient(135deg, #2C3639 0%, #3F4E4F 100%);
        color: white;
        padding: 1.5rem;
        border-radius: 15px;
        margin-bottom: 2rem;
        text-align: center;
    }
    
    .welcome-message h4 {
        margin: 0;
        font-weight: 600;
    }
    
    .welcome-message p {
        margin: 0.5rem 0 0 0;
        opacity: 0.9;
    }
</style>

<div class="dashboard-wrapper">
    <div class="dashboard-header">
        <h1>🎵 Dashboard MusicVault</h1>
        <p>Selamat datang, {{ session('user')->name ?? 'User' }}!</p>
    </div>
    
    <div class="welcome-message">
        <h4>Pilih menu yang ingin Anda akses</h4>
        <p>Kelola data lagu atau user dengan mudah</p>
    </div>
    
    <div class="dashboard-cards">
        <a href="{{ url('/songs') }}" class="dashboard-card">
            <i class="bi bi-music-player-fill dashboard-card-icon"></i>
            <h3>Kelola Lagu</h3>
            <p>Lihat, tambah, edit, dan hapus data lagu</p>
        </a>
        
        <a href="{{ url('/user') }}" class="dashboard-card">
            <i class="bi bi-people-fill dashboard-card-icon"></i>
            <h3>Kelola User</h3>
            <p>Lihat, tambah, edit, dan hapus data user</p>
        </a>
    </div>
</div>
@endsection

