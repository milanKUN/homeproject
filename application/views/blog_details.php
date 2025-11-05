 <!-- Header -->
 <header class="banner-header banner-img valign bg-img" data-overlay-dark="3" data-background="img/banner/05.jpg" data-stellar-background-ratio="0.5">
 	<div class="container">
 		<div class="row">
 			<div class="col-md-7 offset-md-5 text-right caption mt-60 animate-box" data-animate-effect="fadeInUp">
 				<h1><?= $blog_details[0]->blog_title; ?></h1>
 				<p><a href="<?= base_url('our-blog'); ?>">Blog / <?= $blog_details[0]->blog_title; ?></a></p>
 			</div>
 		</div>
 	</div>
 </header>
 <!-- Post -->
 <section class="section-padding">
 	<div class="container">
 		<div class="row">
 			<div class="col-md-12 animate-box" data-animate-effect="fadeInUp">
 				<img class="mb-30" src="<?= base_url(); ?>uploads/blog/<?= $blog_details[0]->blog_image; ?>"
 					alt="<?= $blog_details[0]->blog_title; ?>">
 				<?= $blog_details[0]->blog_details; ?>
 			</div>
 		</div>

 		<!-- Share Buttons -->
 		<!-- Share Buttons -->
 		<div class="share-buttons mt-30">
 			<?php
				// Current blog details
				$url = urlencode(base_url('blog-details/' . $blog_details[0]->blog_slug)); // e.g., alique-wedding-morbi
				$title = urlencode($blog_details[0]->blog_title);
				$description = urlencode(strip_tags($blog_details[0]->blog_details));
				$image = urlencode(base_url('uploads/blog/' . $blog_details[0]->blog_image));
				?>

 			<!-- Facebook Share -->
 			<a href="https://www.facebook.com/sharer/sharer.php?u=<?= $url ?>"
 				target="_blank"
 				class="btn btn-primary">
 				<i class="fa fa-facebook"></i> Share on Facebook
 			</a>

 			<!-- WhatsApp Share -->
 			<a href="https://api.whatsapp.com/send?text=<?= $title ?> - <?= $url ?>"
 				target="_blank"
 				class="btn btn-success">
 				<i class="fa fa-whatsapp"></i> Share on WhatsApp
 			</a>
 		</div>



 	</div>
 </section>
 <!-- Footer -->
