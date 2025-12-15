<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MusicVault</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap5.min.css">
  <style>
    body {
      background: #DCD7C9;
      min-height: 100vh;
    }
    
    .navbar-modern {
      background: #2C3639 !important;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      padding: 1rem 0;
    }
    
    .navbar-brand-modern {
      font-size: 1.5rem;
      font-weight: 700;
      letter-spacing: 0.5px;
      transition: transform 0.3s ease;
    }
    
    .navbar-brand-modern:hover {
      transform: scale(1.05);
    }
    
    .nav-link-modern {
      color: rgba(255, 255, 255, 0.9) !important;
      font-weight: 500;
      margin: 0 0.5rem;
      padding: 0.5rem 1rem !important;
      border-radius: 8px;
      transition: all 0.3s ease;
    }
    
    .nav-link-modern:hover {
      background: #3F4E4F;
      color: white !important;
      transform: translateY(-2px);
    }
    
    .navbar-toggler {
      border: 2px solid rgba(255, 255, 255, 0.3);
      padding: 0.5rem 0.75rem;
    }
    
    .navbar-toggler-icon {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }
    
    .profile-dropdown {
      margin-left: auto;
    }
    
    .profile-btn {
      background: transparent;
      border: none;
      color: white;
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 0.5rem 1rem;
      border-radius: 10px;
      transition: all 0.3s ease;
      cursor: pointer;
    }
    
    .profile-btn:hover {
      background: #3F4E4F;
      color: white;
    }
    
    .profile-img {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid rgba(255, 255, 255, 0.3);
    }
    
    .profile-name {
      font-weight: 500;
      font-size: 0.95rem;
    }
    
    .dropdown-menu {
      border: none;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
      border-radius: 12px;
      padding: 0.5rem;
      margin-top: 0.5rem;
      min-width: 220px;
      background: #DCD7C9;
    }
    
    .dropdown-item {
      padding: 0.75rem 1rem;
      border-radius: 8px;
      color: #2C3639;
      transition: all 0.2s ease;
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }
    
    .dropdown-item:hover {
      background: #A27858;
      color: white;
    }
    
    .dropdown-item.logout {
      color: #dc3545;
    }
    
    .dropdown-item.logout:hover {
      background: #dc3545;
      color: white;
    }
    
    .dropdown-header {
      padding: 0.75rem 1rem;
      color: #2C3639;
      font-weight: 600;
      font-size: 0.85rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-modern">
    <div class="container">
      <a class="navbar-brand navbar-brand-modern text-white" href="{{ url('/dashboard') }}">
        <i class="bi bi-music-note-beamed me-2" style="font-size: 1.3rem;"></i>MusicVault
      </a>
      
      @if(session('user'))
      <div class="navbar-nav ms-auto me-3">
        <a class="nav-link nav-link-modern" href="{{ url('/dashboard') }}">
          <i class="bi bi-speedometer2 me-1" style="font-size: 1.1rem;"></i>Dashboard
        </a>
      </div>
      @php
        $user = optional(session('user'));
        $userName = $user->name ?? 'User';
        $userEmail = $user->email ?? '';
        $userImage = $user->image ?? null;
        $userInitial = strtoupper(substr($userName, 0, 1));
      @endphp
      <div class="profile-dropdown">
        <div class="dropdown">
          <button class="profile-btn dropdown-toggle" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            @if($userImage)
              <img src="{{ asset($userImage) }}" alt="Profile" class="profile-img" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid rgba(255, 255, 255, 0.3);">
            @else
              <div class="profile-img" style="width: 40px; height: 40px; border-radius: 50%; background: #A27858; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 18px; border: 2px solid rgba(255, 255, 255, 0.3);">
                {{ $userInitial }}
              </div>
            @endif
            <span class="profile-name">{{ $userName }}</span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
            <li class="dropdown-header">Profile</li>
            <li>
              <div class="dropdown-item" style="pointer-events: none;">
                @if($userImage)
                  <img src="{{ asset($userImage) }}" alt="Profile" class="profile-img" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid rgba(44, 54, 57, 0.2);">
                @else
                  <div class="profile-img" style="width: 50px; height: 50px; border-radius: 50%; background: #A27858; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 22px; border: 2px solid rgba(44, 54, 57, 0.2);">
                    {{ $userInitial }}
                  </div>
                @endif
                <div>
                  <div style="font-weight: 600; color: #2C3639;">{{ $userName }}</div>
                  <small style="color: #3F4E4F;">{{ $userEmail }}</small>
                </div>
              </div>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item" href="#">
                <i class="bi bi-gear"></i>
                <span>Setting</span>
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item logout" href="{{ url('/logout') }}">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
              </a>
            </li>
          </ul>
        </div>
      </div>
      @endif
    </div>
  </nav>

  @if(session('success'))
<div class="text-center py-2" style="background: #d4edda; color: #155724;">
  {{ session('success') }}
</div>
@endif


  <div class="main-content">
    @hasSection('full-width')
      @yield('full-width')
    @else
      <div class="container mt-4">
        @yield('content')
      </div>
    @endif
  </div>
  
  <style>
    .main-content {
      min-height: calc(100vh - 76px);
    }
  </style>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>
  @stack('scripts')
</body>
</html>
