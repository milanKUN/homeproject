 <header class="banner-header banner-img valign bg-img" data-overlay-dark="7" data-background="<?= base_url(); ?>userpanel/img/gallery/01.jpg" data-stellar-background-ratio="0.5">
 	<div class="container">
 		<div class="row">
 			<div class="col-md-7 offset-md-5 text-right caption mt-60 animate-box" data-animate-effect="fadeInUp">
 				<h5>Welcome</h5>
 				<h1>About Us</h1>
 			</div>
 		</div>
 	</div>
 </header>
 <!--  About -->
 <section class="proto-services section-padding">
 	<div class="container">
 		<div class="row">
 			<div class="col-md-12 mb-30">
 				<span class="section-subtitle"><?= $cms1[0]->section; ?></span>
 				<h2 class="section-title"><?= $cms1[0]->title; ?></h2>
 			</div>
 		</div>
 		<div class="row">
 			<div class="col-md-7">
 				<div class="row">
 					<div class="col-md-3 animate-box" data-animate-effect="fadeInUp">
 						<span class="line-one"></span>
 					</div>
 					<div class="col-md-8 animate-box mb-60" data-animate-effect="fadeInUp">
 						<?= $cms1[0]->details; ?>
 					</div>
 				</div>
 			</div>
 			<div class="col-md-5 animate-box" data-animate-effect="fadeInUp">
 				<div class="jophoto-about-img">
 					<div class="img"> <img src="<?= base_url(); ?>uploads/cms/<?= $cms1[0]->image1; ?>" alt=""> </div>
 				</div>
 			</div>
 		</div>
 	</div>
 </section>
 <!-- Testimonials -->
 <div class="testimonails bg-img section-padding" data-overlay-dark="5" data-background="<?= base_url(); ?>userpanel/img/banner/05.jpg">
 	<div class="container">
 		<div class="row">
 			<div class="col-md-8 offset-md-2 text-center over  mt-30 mb-30">
 				<div class="owl-carousel owl-theme">

 					<?php foreach ($review as $rev) { ?>
 						<div class="citem">
 							<div class="client-img">
 								<img src="<?= base_url(); ?>uploads/Review/<?= $rev->client_image; ?>" alt="<?= $rev->client_name; ?>">
 							</div>
 							<h5><?= $rev->client_name; ?></h5>
 							<!-- <h6>Wedding Shooting</h6> -->
 							<p><?= strip_tags($rev->client_comment); ?></p>
 						</div>
 					<?php } ?>

 				</div>
 			</div>
 		</div>
 	</div>
 </div>
 <!-- Team -->
 <section class="team section-padding">
 	<div class="container">
 		<div class="row">
 			<div class="col-md-12 mb-30">
 				<h2 class="section-title">Our Team</h2>
 			</div>
 		</div>
 		<div class="row">
 			<div class="col-md-12 owl-carousel owl-theme animate-box" data-animate-effect="fadeInUp">

 				<?php foreach ($our_team as $team) { ?>
 					<div class="item">
 						<div class="img"> <img src="<?= base_url(); ?>uploads/Team/<?= $team->member_image; ?>" alt=" <?= $team->position; ?> <?= $team->name; ?> "> </div>
 						<div class="info">
 							<h6><?= $team->name; ?></h6>
 							<p><?= $team->position; ?></p>
 						</div>
 					</div>
 				<?php } ?>


 			</div>
 		</div>
 	</div>
 </section>
 <!-- Footer -->
