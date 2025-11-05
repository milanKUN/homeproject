 <!-- Header -->
 <header class="banner-header banner-img valign bg-img" data-overlay-dark="3" data-background="<?= base_url(); ?>userpanel/img/banner/05.jpg" data-stellar-background-ratio="0.5">
 	<div class="container">
 		<div class="row">
 			<div class="col-md-7 offset-md-5 text-right caption mt-60 animate-box" data-animate-effect="fadeInUp">
 				<h5>Location</h5>
 				<h1>Contact</h1>
 			</div>
 		</div>
 	</div>
 </header>
 <!-- Contact -->
 <section class="section-padding">
 	<div class="container">
 		<div class="row mb-90">
 			<div class="col-md-6 mb-30 animate-box" data-animate-effect="fadeInUp">
 				<h6>Contact Info</h6>
 				<p><?= strip_tags($settings[0]->company_slogan); ?></p>
 				<p><b>Phone :</b> +<?= $settings[0]->phone; ?></p>
 				<p><b>Email :</b> <?= $settings[0]->email; ?></p>
 				<p><b>Address :</b> <?= strip_tags($settings[0]->address); ?></p>
 			</div>
 			<div class="col-md-6 animate-box" data-animate-effect="fadeInUp">
 				<h6>Contact Form</h6>
 				<p>Interested to work wiht us?</p>

 				<form method="post">
 					<div class="row">
 						<div class="col-12">
 							<div class="alert alert-success contact__msg" style="display: none;" role="alert"></div>
 						</div>
 					</div>
 					<div class="row">
 						<div class="col-md-6 form-group">
 							<input name="name" type="text" placeholder="Your Name *" required>
 						</div>
 						<div class="col-md-6 form-group">
 							<input name="email" type="email" placeholder="Your Email *" required>
 						</div>
 						<div class="col-md-6 form-group">
 							<input name="phone" type="text" placeholder="Your Number *" required>
 						</div>
 						<div class="col-md-6 form-group">
 							<input name="subject" type="text" placeholder="Subject *" required>
 						</div>
 						<div class="col-md-12 form-group">
 							<textarea name="message" cols="30" rows="4" placeholder="Message *" required></textarea>
 						</div>
 						<div class="col-md-12">
 							<input type="submit" value="Send Message">
 						</div>
 					</div>
 				</form>


 			</div>
 		</div>
 		<!-- Map Section-->
 		<div class="row">
 			<div class="col-md-12 mb-30 animate-box" data-animate-effect="fadeInUp">
 				<?= $settings[0]->map; ?>
 			</div>
 		</div>
 	</div>
 </section>
 <!-- Footer -->
