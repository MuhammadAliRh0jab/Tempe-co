<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<!-- Boxicons -->
	<link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
    <script src="https://kit.fontawesome.com/be564c12f5.js" crossorigin="anonymous"></script>

	<!-- My CSS -->
	<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

	<title>Admin Dashboard | Tempe.co</title>
    
    <style>
        :root {
            --primary: #000;
            --secondary: #333;
            --light: #fff;
            --dark: #000;
        }
        body { font-family: 'Outfit', sans-serif; background: #f4f7f6; }
        #sidebar { background: #fff; box-shadow: 2px 0 10px rgba(0,0,0,0.05); }
        #sidebar .brand { color: var(--primary); font-weight: 700; padding: 20px; text-decoration: none; display: flex; align-items: center; gap: 10px; }
        #sidebar .side-menu li a { display: flex; align-items: center; gap: 10px; padding: 12px 20px; color: #666; transition: all 0.3s; text-decoration: none; border-radius: 10px; margin: 5px 15px; }
        #sidebar .side-menu li.active a { background: var(--primary); color: #fff; }
        #content nav { background: #fff; padding: 15px 30px; display: flex; align-items: center; justify-content: space-between; }
        .btn-del { background: #e74c3c; color: #fff; padding: 6px 12px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 600; }
        .btn-add { background: var(--primary); color: #fff; padding: 10px 20px; border-radius: 10px; text-decoration: none; font-weight: 600; }
        .table-data .order table th { background: #f9f9f9; padding: 15px; text-align: left; color: #666; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; }
        .table-data .order table td { padding: 15px; border-bottom: 1px solid #eee; }
    </style>
</head>
<body>


	<!-- SIDEBAR -->
	<section id="sidebar">
		<a href="{{ route('welcome') }}" class="brand">
			<img src="{{ asset('img/logo.png') }}" width="40" height="40" class="rounded-circle" alt="">
			<span class="text">Tempe.co</span>
		</a>
		<ul class="side-menu top">
			<li class="{{ request()->routeIs('admin.home') ? 'active' : '' }}">
				<a href="{{ route('admin.home') }}">
					<i class='bx bxs-dashboard' ></i>
					<span class="text">Dashboard</span>
				</a>
			</li>
			<li class="{{ request()->routeIs('admin.katalog') ? 'active' : '' }}">
				<a href="{{ route('admin.katalog') }}">
					<i class='bx bxs-shopping-bag-alt' ></i>
					<span class="text">Katalog</span>
				</a>
			</li>
		</ul>
		<ul class="side-menu">
			<li>
				<a href="{{ route('logout') }}" class="logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
					<i class='bx bxs-log-out-circle' ></i>
					<span class="text">Logout</span>
				</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
			</li>
		</ul>
	</section>
	<!-- SIDEBAR -->



	<!-- CONTENT -->
	<section id="content">
		<!-- NAVBAR -->
		<nav>
			<i class='bx bx-menu' ></i>
			<a href="#" class="profile">
				<i class="fa-solid fa-circle-user fs-3 text-dark"></i>
			</a>
		</nav>
		<!-- NAVBAR -->

		@yield('content')
	</section>
	<!-- CONTENT -->
	

	<script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>
