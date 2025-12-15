@extends('layout')

@section('full-width')
<style>
    .login-wrapper {
        min-height: calc(100vh - 80px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 3rem 1rem;
        background: transparent;
        position: relative;
        z-index: 1;
    }
    
    .login-card {
        max-width: 450px;
        width: 100%;
        border: none;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(44, 54, 57, 0.2);
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        background: #DCD7C9;
        position: relative;
        z-index: 10;
    }
    
    .login-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 25px 70px rgba(44, 54, 57, 0.3);
    }
    
    .login-header {
        background: linear-gradient(135deg, #2C3639 0%, #3F4E4F 100%);
        padding: 2.5rem 2rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    
    .login-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: pulse 3s ease-in-out infinite;
    }
    
    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 0.5; }
        50% { transform: scale(1.1); opacity: 0.8; }
    }
    
    .login-header-content {
        position: relative;
        z-index: 1;
    }
    
    .login-header h4 {
        margin: 0;
        font-weight: 700;
        letter-spacing: 0.5px;
        font-size: 1.75rem;
    }
    
    .login-header p {
        margin-top: 0.75rem;
        opacity: 0.95;
        font-size: 0.95rem;
    }
    
    .login-body {
        padding: 2.5rem;
        background: #DCD7C9;
        position: relative;
        z-index: 1;
    }
    
    .form-group {
        margin-bottom: 1.75rem;
    }
    
    .form-label {
        font-weight: 600;
        color: #2C3639;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        font-size: 0.95rem;
    }
    
    .form-label i {
        margin-right: 0.5rem;
        color: #A27858;
    }
    
    .input-group-custom {
        position: relative;
    }
    
    .input-icon {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: #A27858;
        z-index: 10;
        font-size: 1.1rem;
    }
    
    .form-control-custom {
        width: 100%;
        padding: 1rem 1rem 1rem 3rem;
        border: 2px solid #3F4E4F;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: #fff;
    }
    
    .form-control-custom:focus {
        outline: none;
        border-color: #A27858;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(162, 120, 88, 0.1);
        transform: translateY(-1px);
    }
    
    .btn-login {
        width: 100%;
        padding: 1rem;
        background: #A27858;
        border: none;
        border-radius: 12px;
        color: white;
        font-weight: 700;
        font-size: 1.05rem;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        margin-top: 1rem;
        position: relative;
        overflow: hidden;
    }
    
    .btn-login::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }
    
    .btn-login:hover::before {
        width: 300px;
        height: 300px;
    }
    
    .btn-login:hover {
        transform: translateY(-3px);
        background: #8a6547;
        box-shadow: 0 12px 30px rgba(162, 120, 88, 0.4);
        color: white;
    }
    
    .btn-login:active {
        transform: translateY(-1px);
    }
    
    .btn-login span {
        position: relative;
        z-index: 1;
    }
    
    .alert-custom {
        padding: 0;
        margin-bottom: 1.5rem;
        font-size: 0.95rem;
        background: transparent;
        color: #A27858;
        border: none;
        text-align: center;
    }
    
    .music-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        display: block;
        animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
</style>

<div class="login-wrapper">
    <div class="card login-card">
        <div class="login-header text-white">
            <div class="login-header-content">
                <span class="music-icon">🎵</span>
                <h4>Selamat Datang</h4>
                <p class="mb-0">Masuk ke akun MusicVault Anda</p>
            </div>
        </div>

        <div class="login-body">
            @if(session('error'))
                <div class="alert-custom">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label">
                        <i class="bi bi-envelope"></i>Email
                    </label>
                    <div class="input-group-custom">
                        <i class="bi bi-envelope input-icon"></i>
                        <input 
                            type="email" 
                            name="email" 
                            class="form-control form-control-custom" 
                            placeholder="nama@email.com"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="bi bi-lock"></i>Password
                    </label>
                    <div class="input-group-custom">
                        <i class="bi bi-lock-fill input-icon"></i>
                        <input 
                            type="password" 
                            name="password" 
                            class="form-control form-control-custom" 
                            placeholder="Masukkan password"
                            required
                        >
                    </div>
                </div>

                <button type="submit" class="btn btn-login">
                    <span>
                        <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                    </span>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
