 <!-- Header -->
 <header class="banner-header banner-img valign bg-img" data-overlay-dark="7" data-background="<?= base_url(); ?>userpanel/img/banner/04.jpg" data-stellar-background-ratio="0.5">
 	<div class="container">
 		<div class="row">
 			<div class="col-md-7 offset-md-5 text-right caption mt-60 animate-box" data-animate-effect="fadeInUp">
 				<h5>Portfolio</h5>
 				<h1>Gallery</h1>
 			</div>
 		</div>
 	</div>
 </header>
 <!-- Gallery -->
 <section class="jophoto-gallery section-padding ">
 	<div class="container">
 		<div class="row mb-20">
 			<div class="col-md-12 animate-box" data-animate-effect="fadeInUp">
 				<h6><?= $cms2[0]->title; ?></h6>
 				<?= $cms2[0]->details; ?>
 			</div>
 		</div>

 		<div class="row jophoto-photos" id="jophoto-section-photos">
 			<?php foreach ($images as $img): ?>
 				<div class="col-md-6 animate-box" data-animate-effect="fadeInUp">
 					<a href="<?= base_url('uploads/gallery/' . $img->image) ?>" class="d-block jophoto-photo-item" data-caption="Photo" data-fancybox="gallery">
 						<img src="<?= base_url('uploads/gallery/' . $img->image) ?>" alt="Image" class="img-fluid">
 						<div class="photo-text-more"><span class="ti-fullscreen"></span></div>
 					</a>
 				</div>
 			<?php endforeach; ?>
 		</div>

 		<?php if (!empty($images) && count($images) == 10): ?>
 			<div style="text-align:center; padding:20px;">
 				<a href="<?= base_url('home/gallery/' . $last_id) ?>" class="butn-dark mt-10">Load More</a>
 			</div>
 		<?php else: ?>
 			<div style="text-align:center; padding:20px;">No more images to load</div>
 		<?php endif; ?>


 	</div>
 </section>
