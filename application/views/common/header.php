<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>eProperty Guru</title>
	<!--External css link-->
	<link rel="stylesheet" href="<?= base_url();?>userpanel/css/style.css">
	<!-- Font Awesome CDN -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

<body>

	<!-- Header section start-->
	<header id="header">
		<div class="logo">
			<a href="<?= base_url(); ?>">
				<img src="<?= base_url();?>uploads/settings/<?= $settings[0]->logo; ?>" alt="Logo" />
			</a>
		</div>

		<nav class="desktop-links">
			<a href="#" class="btn">New Projects</a>
			<a href="#"><i class="fa-regular fa-heart"></i> Saved</a>

			<div class="dropdown">
				<a href="#" class="dropdown-toggle">
					<i class="fa-solid fa-box"></i> Package
					<i class="fa-solid fa-caret-down"></i>
				</a>
				<div class="dropdown-menu">
					<a href="<?= base_url(); ?>">For Developers</a>
					<a href="<?= base_url(); ?>">For Brokers</a>
					<a href="<?= base_url(); ?>">For Owners</a>
					<a href="<?= base_url(); ?>">For Interior Designers</a>
				</div>
			</div>

			<a href="<?= base_url(); ?>"><strong>Post Property</strong><span>FREE</span></a>
		</nav>

		<a href="<?= base_url(); ?>" class="mobile-post">Post Property <sup>FREE</sup></a>

		<div class="profile-menu" onclick="toggleSidebar()">
			<span>☰</span>
			<div class="avatar"><i class="fa-solid fa-user"></i></div>
		</div>
	</header>

	<div id="overlay" class="overlay" onclick="toggleSidebar()"></div>

	<div id="sidebar" class="sidebar">
		<div class="close-btn" onclick="toggleSidebar()">☒</div>
		<h2 style="display: none;">Welcome</h2>
		<div class="sidebar-person">
			<img src="<?= base_url(); ?>userpanel/images/medium.jpg" alt="">
			<h2>Sudip Pandit</h2>
		</div>

		<a href="<?= base_url(); ?>" class="login-btn" style="display: none;"><i class="fa-solid fa-right-to-bracket"></i> Log
			In</a>
		<div class="desktop-menu">
			<a href="#"><i class="fa-solid fa-house"></i> Home</a>
			<a href="#"><i class="fa-regular fa-heart"></i> Saved</a>
			<a href="<?= base_url(); ?>"><i class="fa-regular fa-user"></i> My Dashboard</a>
			<a href="#"><i class="fa-solid fa-building"></i> Buy</a>
			<a href="#"><i class="fa-solid fa-hand-holding-usd"></i> Rent</a>
			<a href="#"><i class="fa-solid fa-helmet-safety"></i> Interior Designer</a>
		</div>
		<div class="desktop-only">
			<a href="<?= base_url(); ?>"><i class="fa-regular fa-circle-question"></i> Help</a>
			<a href="#"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
		</div>

		<nav>
			<a href="#"><i class="fa-solid fa-list-check"></i> New Projects</a>


			<!-- ===== MOBILE DROPDOWN ===== -->
			<div class="mobile-dropdown">
				<button onclick="toggleMobileDropdown(event)">
					<span class="dropdown-label"><i class="fa-solid fa-box"></i> Package</span>
					<i class="fa-solid fa-caret-down"></i>
				</button>
				<div class="mobile-dropdown-content">
					<a href="<?= base_url(); ?>">For Developers</a>
					<a href="<?= base_url(); ?>">For Brokers</a>
					<a href="<?= base_url(); ?>">For Owners</a>
					<a href="<?= base_url(); ?>">For Interior Designers</a>
				</div>
			</div>

			<a href="#"><i class="fa-regular fa-circle-question"></i> Help</a>
			<a href="#"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
		</nav>
	</div>
