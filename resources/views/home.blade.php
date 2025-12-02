<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Taleo - Home</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

@livewireStyles
<style>
/* — styling tetap punyamu — */
</style>
</head>
<body>

<div class="navbar">
    <div class="sidebar-logo">Taleo</div>

    <div class="search-bar">
        <i class="fas fa-search" style="color:#777;"></i>
        <input type="text" placeholder="Search Taleo">
    </div>

    <div class="header-actions">
        <i class="fas fa-plus post-icon"></i>

        <div class="header-profile-menu">
            @php $initial = substr(Auth::user()->name, 0, 1); @endphp
            <img id="header-pfp" class="header-profile" src="https://via.placeholder.com/40/4CAF50/FFFFFF?text={{ $initial }}" alt="User PFP">
            
            <div id="profile-dropdown" class="profile-dropdown">
                <a href="#"><i class="fas fa-user-circle"></i> View Profile</a>
                <a href="#"><i class="fas fa-cog"></i> Settings</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" style="color:#f44336; border-top:1px solid #eee;"><i class="fas fa-sign-out-alt"></i> Logout</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="main-container">
    <div id="main-app">

        <!-- SIDEBAR KIRI -->
        <div class="sidebar">
            <div class="sidebar-menu">
                <a href="{{ route('home') }}" class="active"><i class="fas fa-home"></i> Home</a>
                <a href="#"><i class="fas fa-user"></i> Profile</a>
                <a href="#"><i class="fas fa-bell"></i> Notifications</a>
                <a href="#"><i class="fas fa-bookmark"></i> Bookmarks</a>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="main-content">

            <!-- LIVEWIRE BUAT POST -->
            <div style="padding:20px; background:white; border-radius:8px; box-shadow:0 2px 4px rgba(0,0,0,0.05); margin-bottom:20px;">
                <livewire:posts.create-post />
            </div>

            <!-- LIVEWIRE TIMELINE -->
            <livewire:posts.post-list />

        </div>

        <!-- RIGHT SIDEBAR -->
        <div id="right-sidebar">
            <div class="profile-mini-card">
                <img src="https://via.placeholder.com/70/4CAF50/FFFFFF?text={{ $initial }}" alt="PFP" style="width:70px;height:70px;border-radius:50%;margin-bottom:10px;border:3px solid #4CAF50;">
                <h3 style="margin:5px 0 0;">{{ Auth::user()->name }}</h3>
                <p style="margin:0;color:#777;font-size:14px;">@{{ Auth::user()->username }}</p>
                <a href="#" style="display:inline-block;background-color:#4CAF50;color:white;padding:8px 15px;border-radius:20px;margin-top:15px;text-decoration:none;font-weight:bold;">Lihat Profil</a>
            </div>

            <div style="margin-top:20px;padding:15px;background:white;border-radius:8px;box-shadow:0 2px 4px rgba(0,0,0,0.05);">
                <h4 style="color:#4CAF50;margin-top:0;">Siapa yang Harus Diikuti?</h4>
                <p style="font-size:14px;color:#777;">Saran teman-teman Anda akan muncul di sini.</p>
            </div>
        </div>

    </div>
</div>

@livewireScripts
<script>
/* Dropdown profile tetap punyamu */
</script>

</body>
</html>
