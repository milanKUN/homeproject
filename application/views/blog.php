 <!-- Header -->
 <header class="banner-header banner-img valign bg-img" data-overlay-dark="3" data-background="<?= base_url(); ?>userpanel/img/banner/05.jpg" data-stellar-background-ratio="0.5">
 	<div class="container">
 		<div class="row">
 			<div class="col-md-7 offset-md-5 text-right caption mt-60">
 				<h5>Current Read</h5>
 				<h1>News &amp; Blog</h1>
 			</div>
 		</div>
 	</div>
 </header>
 <!-- Blog  -->
 <section class="section-padding">
 	<div class="container">
 		<div class="row" id="blog-posts">
 			<?php if (!empty($blogs)): ?>
 				<?php foreach ($blogs as $b): ?>
 					<div class="col-md-6 animate-box blog-item" data-id="<?= $b->id ?>" data-animate-effect="fadeInUp">
 						<div class="blog-entry">
 							<a href="<?= base_url('blog-details/' . $b->blog_slug) ?>" class="blog-img">
 								<img src="<?= base_url('uploads/blog/' . $b->blog_image) ?>" class="img-fluid" alt="<?= htmlspecialchars($b->blog_title) ?>">
 							</a>
 							<div class="desc">
 								<span><?= date('M d, Y', strtotime($b->date)) ?> | <?= htmlspecialchars($b->blog_title) ?></span>
 								<h3><a href="<?= base_url('blog-details/' . $b->blog_slug) ?>"><?= htmlspecialchars($b->blog_title) ?></a></h3>
 								<p><?= substr(strip_tags($b->blog_details), 0, 150) ?>...</p>
 							</div>
 						</div>
 					</div>
 				<?php endforeach; ?>
 			<?php endif; ?>
 		</div>

 		<div class="row text-center mt-4">
 			<div class="col-md-12">
 				<button id="load-more" class="btn btn-primary">Load More</button>
 			</div>
 		</div>
 	</div>

 </section>
