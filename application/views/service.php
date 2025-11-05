<!-- Header -->
<header class="banner-header banner-img valign bg-img" data-overlay-dark="8" data-background="<?= base_url(); ?>userpanel/img/banner/03.jpg" data-stellar-background-ratio="0.5">
	<div class="container">
		<div class="row">
			<div class="col-md-7 offset-md-5 text-right caption mt-60 animate-box" data-animate-effect="fadeInUp">
				<h5>What We Do</h5>
				<h1>Services</h1>
			</div>
		</div>
	</div>
</header>
<!-- Services -->
<section class="proto-services section-padding">
	<div class="container">
		<div class="row">
			<?php
			if (!empty($service)) {
				foreach ($service as $srow) {
			?>
					<div class="col-md-4 animate-box" data-animate-effect="fadeInUp">
						<div class="services-con">
							<div class="services-title">
								<h4><?= $srow->service_title; ?></h4>
							</div> <img src="<?= base_url(); ?>uploads/service/<?= $srow->service_image; ?>" alt="<?= $srow->service_title; ?>" />
							<a href="<?= base_url(); ?>service-details/<?= $srow->service_slug; ?>"></a>
						</div>
					</div>

			<?php }
			} ?>
		</div>
		<div class="row">
			<div class="col-md-12 mt-30 text-center">
				<h6>Interested to work with us?</h6>
				<p>+<?= $settings[0]->phone; ?><br>
					<br><?= $settings[0]->email; ?>
				</p>
				<a href="<?= base_url();?>contuct-us/" class="butn butn-dark"> <span>Contact Us</span></a>
			</div>
		</div>
	</div>
</section>
<!-- Pricing -->
<!-- <section class="section-padding mb-30">
	<div class="container">
		<div class="row">
			<div class="col-md-12 mb-30">
				<span class="section-subtitle">Packages</span>
				<h2 class="section-title">Pricing</h2>
			</div>
		</div>
		<div class="row">
			<div class="col-md-4">
				<div class="price-box">
					<div class="price-box-inner img-grayscale" style="background-image: url(<?= base_url(); ?>userpanel/img/pricing/1.jpg)">
						<ul>
							<li class="pricing-title">
								<h3 class="pricing-pt-title">Standart</h3>
							</li>
							<li class="pricing-prices"> <sup class="pricing-dolar">$</sup> <span class="pricing-price">300</span> </li>
							<li class="pricing-content">
								<ul>
									<li>3 Hours Session</li>
									<li>Photo Editing</li>
									<li>50 Digital Images</li>
									<li>Online Gallery</li>
								</ul>
							</li>
						</ul>
					</div>
				</div>
			</div>
			<div class="col-md-4">
				<div class="price-box">
					<div class="price-box-inner" style="background-image: url(<?= base_url(); ?>userpanel/img/pricing/2.jpg)">
						<ul>
							<li class="pricing-title">
								<h3 class="pricing-pt-title">Premium</h3>
							</li>
							<li class="pricing-prices"> <sup class="pricing-dolar">$</sup> <span class="pricing-price">450</span> </li>
							<li class="pricing-content">
								<ul>
									<li>6 Hours Session</li>
									<li>Photo Editing</li>
									<li>100 Digital Images</li>
									<li>Online Gallery</li>
								</ul>
							</li>
						</ul>
					</div>
				</div>
			</div>
			<div class="col-md-4">
				<div class="price-box">
					<div class="price-box-inner" style="background-image: url(<?= base_url(); ?>userpanel/img/pricing/3.jpg)">
						<ul>
							<li class="pricing-title">
								<h3 class="pricing-pt-title">Platinum</h3>
							</li>
							<li class="pricing-prices"> <sup class="pricing-dolar">$</sup> <span class="pricing-price">750</span> </li>
							<li class="pricing-content">
								<ul>
									<li>12 Hours Session</li>
									<li>Photo Editing</li>
									<li>250 Digital Images</li>
									<li>Online Gallery</li>
								</ul>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
</section> -->
<!-- Footer -->
