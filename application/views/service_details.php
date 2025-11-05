 <!-- Header -->
 <header class="banner-header banner-img valign bg-img" data-overlay-dark="7" data-background="<?= base_url(); ?>userpanel/img/banner/06.jpg" data-stellar-background-ratio="0.5">
 	<div class="container">
 		<div class="row">
 			<div class="col-md-7 offset-md-5 text-right caption mt-60 animate-box" data-animate-effect="fadeInUp">
 				<h5>Services</h5>
 				<h1><?= $service_details[0]->service_title; ?></h1>
 				<p><?= $settings[0]->company_name; ?></p>
 			</div>
 		</div>
 	</div>
 </header>
 <!-- Services Page -->
 <section class="section-padding">
 	<div class="container">
 		<div class="row">
 			<div class="col-md-8">
 				<?= $service_details[0]->service_details; ?>
 			</div>
 			<div class="col-md-4">
 				<p>
 					<br> <b>Phone :</b> <?= $settings[0]->phone; ?>
 					<br> <b>Email :</b> <?= $settings[0]->email; ?>
 					<br> <b>Location :</b> <?= strip_tags($settings[0]->address); ?>
 				</p>
 			</div>
 		</div>
 		<div class="row jophoto-photos mt-30" id="jophoto-section-photos">

 			<?php
				if (!empty($images)) {
					foreach ($images as $img) { ?>
 					<div class="col-md-6">
 						<a href="<?= base_url(); ?>uploads/gallery/<?= $img->image; ?>" class="d-block jophoto-photo-item" data-caption="Eleanor & Stefano" data-fancybox="gallery">
 							<img src="<?= base_url(); ?>uploads/gallery/<?= $img->image; ?>" alt="<?= $service_details[0]->service_title; ?>" class="img-fluid">
 							<div class="photo-text-more"> <span class="ti-fullscreen"></span> </div>
 						</a>
 					</div>
 			<?php }
				} ?>


 		</div>
 	</div>
 </section>
 <!-- Footer -->
