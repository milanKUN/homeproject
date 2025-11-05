<!----Home banner section start----->
<section class="banner" style="background: url(<?= base_url(); ?>/uploads/banner/<?= $banner[0]->image; ?>) no-repeat center / cover;">
	<div class="overlay"></div>
	<div class="banner-content">
		<h1><?= $banner[0]->heading; ?></h1>
		<p><?= $banner[0]->sub_title; ?></p>

		<!-- Tabs -->
		<div class="tabs">
			<button class="tab-btn active" onclick="switchTab(event)">Buy</button>
			<button class="tab-btn" onclick="switchTab(event)">Rent</button>
			<button class="tab-btn" onclick="switchTab(event)">Commercial</button>
			<button class="tab-btn" onclick="switchTab(event)">ROI Deals</button>
			<button class="tab-btn" onclick="switchTab(event)">CAFE/LOUNGES</button>
			<button class="tab-btn" onclick="switchTab(event)">PG/CO-LIVING</button>
			<button class="tab-btn" onclick="switchTab(event)">Plots</button>


		</div>

		<!-- Search Box with Dropdown -->
		<div class="search-box">
			<select>
				<option value="">Select City</option>
				<option value="agra">Agra</option>
				<option value="ahmedabad">Ahmedabad</option>
				<option value="ajmer">Ajmer</option>
				<option value="amritsar">Amritsar</option>
				<option value="bangalore">Bengaluru</option>
				<option value="bhopal">Bhopal</option>
				<option value="bhubaneswar">Bhubaneswar</option>
				<option value="chandigarh">Chandigarh</option>
				<option value="chennai">Chennai</option>
				<option value="delhi">Delhi</option>
				<option value="faridabad">Faridabad</option>
				<option value="ghaziabad">Ghaziabad</option>
				<option value="gurgaon">Gurgaon</option>
				<option value="hyderabad">Hyderabad</option>
				<option value="jaipur">Jaipur</option>
				<option value="jamshedpur">Jamshedpur</option>
				<option value="kanpur">Kanpur</option>
				<option value="kochi">Kochi</option>
				<option value="kolkata">Kolkata</option>
				<option value="lucknow">Lucknow</option>
				<option value="mumbai">Mumbai</option>
				<option value="mysuru">Mysuru</option>
				<option value="nagpur">Nagpur</option>
				<option value="patna">Patna</option>
				<option value="pune">Pune</option>
				<option value="raipur">Raipur</option>
				<option value="ranchi">Ranchi</option>
				<option value="srinagar">Srinagar</option>
				<option value="surat">Surat</option>
				<option value="visakhapatnam">Visakhapatnam</option>
				<option value="ranchi">Abu Dubai</option>
				<option value="srinagar">Navi Mumbai</option>
				<option value="surat">Thene</option>
				<option value="visakhapatnam">Chennai</option>
				<option value="visakhapatnam">Nodia</option>

			</select>

			<button>Search</button>
		</div>

	</div>
</section>

<!---Property Edge section start-->
<section class="housing-section">
	<div class="housing-header">
		<div>
			<h2><?= $cms2[0]->title; ?></h2>
			<p><?= $cms2[0]->sub_title; ?></p>
		</div>
		<!-- Desktop Button -->
		<!-- <button class="explore-btn">Explore Services ➜</button> -->
	</div>

	<div class="housing-cards">
		<!-- Card 1 -->
		<div class="card">
			<div class="icon-bg"></div>
			<i class="fas fa-home card-icon"></i>
			<h3>Buy Property</h3>
			<p>Verified Homes, Trusted Sellers</p>
		</div>

		<!-- Card 2 -->
		<div class="card">
			<div class="icon-bg"></div>
			<i class="fas fa-key card-icon"></i>
			<h3>Property Rent</h3>
			<p>Find Homes to Rent Instantly</p>
		</div>

		<!-- Card 3 -->
		<div class="card">
			<div class="icon-bg"></div>
			<i class="fas fa-building card-icon"></i>
			<h3>Commercial Properties</h3>
			<p>Find ideal spaces for your business today</p>
		</div>
  
		<!-- Card 4 -->
		<div class="card">
			<div class="icon-bg"></div>
			<i class="fas fa-coffee card-icon"></i>
			<h3>Cafe/Lounge Comfort</h3>
			<p>Chill, chat, and enjoy your favorite drinks in style</p>
		</div>

		<!-- Card 5 -->
		<div class="card">
			<div class="icon-bg"></div>
			<i class="fas fa-users card-icon"></i>
			<h3>CPG/Co-living</h3>
			<p>Find your perfect shared living space instantly</p>
		</div>
	</div>

	<!-- Mobile Button -->
	<!-- <button class="explore-btn mobile-btn">Explore Services ➜</button> -->
</section>

<!---Top Picks section start-->  
<?php
if ($slider1[0]->status == 'On') {
?>
	<div class="top-picks">
		<h2>Property's Top Picks</h2>
		<p>Explore top living options with us</p>

		<button class="slider-arrow left" id="prevBtn">&#10094;</button>
		<button class="slider-arrow right" id="nextBtn">&#10095;</button>

		<div class="card-slider" id="cardSlider"></div>
	</div>
<?php } ?>

<!-----slider section start-->
<?php
if ($slider2[0]->status == 'On') {
?>
	<div class="slider-container">
		<div class="slider-header">
			<h2>Prominent projects to explore</h2>
			<p>Best projects to look out for</p>
		</div>

		<div class="card-slider-wrapper">
			<button class="slider-btn left">
				<i class="fas fa-chevron-left"></i>
			</button>
			<div class="card-slider" id="card-slider-show">

				<!-- Card 1 -->
				<div class="card-show">
					<img src="<?= base_url(); ?>userpanel/images/banner.jpg" alt="Project 1">
					<div class="card-content">
						<div class="card-header">
							<h3>Noma Nilaya</h3>
							<span class="price">₹2.01 Cr - 3.42 Cr</span>
						</div>
						<p>by Noma Constructions</p>
						<p>4, 5 BHK Villas</p>
						<p>Nacharam, East Hyderabad</p>
					</div>
				</div>

				<!-- Card 2 -->
				<div class="card-show">
					<img src="<?= base_url(); ?>userpanel/images/pexels-pixabay-269077.jpg" alt="Project 2">
					<div class="card-content">
						<div class="card-header">
							<h3>Jains Central Park East</h3>
							<span class="price">₹82.79 L - 1.33 Cr</span>
						</div>
						<p>by Jain Constructions</p>
						<p>2, 3 BHK Apartments</p>
						<p>Pochram, Secunderabad</p>
					</div>
				</div>

				<!-- Card 3 -->
				<div class="card-show">
					<img src="<?= base_url(); ?>userpanel/images/pexels-pixabay-302769.jpg" alt="Project 3">
					<div class="card-content">
						<div class="card-header">
							<h3>Elite Heights</h3>
							<span class="price">₹1.5 Cr - 2.8 Cr</span>
						</div>
						<p>by Elite Builders</p>
						<p>3, 4 BHK Apartments</p>
						<p>Gachibowli, Hyderabad</p>
					</div>
				</div>

				<!-- Card 4 -->
				<div class="card-show">
					<img src="<?= base_url(); ?>userpanel/images/banner.jpg" alt="Project 4">
					<div class="card-content">
						<div class="card-header">
							<h3>Green Valley Homes</h3>
							<span class="price">₹95 L - 1.6 Cr</span>
						</div>
						<p>by GV Developers</p>
						<p>2, 3 BHK Villas</p>
						<p>Kompally, Hyderabad</p>
					</div>
				</div>
			</div>
			<button class="slider-btn right">
				<i class="fas fa-chevron-right"></i>
			</button>
		</div>
	</div>
<?php } ?>

<!----------Top highlighted projects start-------------->
<?php
if ($slider3[0]->status == 'On') {
?>
	<section class="slider-section">
		<div class="slider-header-high">
			<h2>Top highlighted projects</h2>
			<p>Noteworthy projects to watch</p>
		</div>

		<div class="slider-container-high">
			<button class="slider-btn left">
				<i class="fas fa-angle-left"></i>
			</button>
			<div class="card-slider" id="card-slider-high">

				<!-- Card 1 -->
				<div class="card-high">
					<img src="<?= base_url(); ?>userpanel/images/pexels-pixabay-269077.jpg" alt="Project 1">
					<div class="card-content-high">
						<div class="card-text-top">
							<h3>Vaarahi Vivarea</h3>
							<p>by Vaarahi Constructions</p>
						</div>
						<div class="card-bottom">
							<div class="details">2, 3 BHK Apartments<br>Kambipura, Mysore-Bangalore Road</div>
							<div class="price-high">₹75.94 L - 1.12 Cr</div>
						</div>
					</div>
				</div>

				<!-- Card 2 -->
				<div class="card-high">
					<img src="<?= base_url(); ?>userpanel/images/pexels-pixabay-302769.jpg" alt="Project 2">
					<div class="card-content-high">
						<div class="card-text-top">
							<h3>Wellington at Pride World City</h3>
							<p>by Pride Group</p>
						</div>
						<div class="card-bottom">
							<div class="details">3 BHK Apartment<br>Charholi Budruk, Pune</div>
							<div class="price-high">₹1.07 Cr - 1.17 Cr</div>
						</div>
					</div>
				</div>

				<!-- Card 3 -->
				<div class="card-high">
					<img src="https://via.placeholder.com/380x240.png?text=Project+2" alt="Project 2">
					<div class="card-content-high">
						<div class="card-text-top">
							<h3>Wellington at Pride World City</h3>
							<p>by Pride Group</p>
						</div>
						<div class="card-bottom">
							<div class="details">3 BHK Apartment<br>Charholi Budruk, Pune</div>
							<div class="price-high">₹1.07 Cr - 1.17 Cr</div>
						</div>
					</div>
				</div>

				<!-- Card 4 -->
				<div class="card-high">
					<img src="https://via.placeholder.com/380x240.png?text=Project+2" alt="Project 2">
					<div class="card-content-high">
						<div class="card-text-top">
							<h3>Wellington at Pride World City</h3>
							<p>by Pride Group</p>
						</div>
						<div class="card-bottom">
							<div class="details">3 BHK Apartment<br>Charholi Budruk, Pune</div>
							<div class="price-high">₹1.07 Cr - 1.17 Cr</div>
						</div>
					</div>
				</div>

			</div>
			<button class="slider-btn right">
				<i class="fas fa-chevron-right"></i>
			</button>
		</div>
	</section>
<?php } ?>
<!------------------Trusted developers slider section start----------->
<?php
if ($slider4[0]->status == 'On') {
?>
	<section class="slider-section-devlop">
		<div class="slider-header-devlop">
			<h2>Projects by trusted developers</h2>
			<p>Exclusive showcase of top projects</p>
		</div>

		<div class="slider-container-devlop">
			<!-- Left Button -->
			<button class="slider-btn-devlop left">
				<i class="fas fa-angle-left"></i>
			</button>

			<!-- Card Slider -->
			<div class="card-slider-devlop" id="card-slider-devlop">

				<!-- Card 1 -->
				<div class="card-devlop">
					<img src="<?= base_url(); ?>userpanel/images/pexels-pixabay-269077.jpg" alt="Project 1">
					<div class="card-content-devlop">
						<div class="card-text-top-devlop">
							<h3>Vaarahi Vivarea</h3>
							<p>by Vaarahi Constructions</p>
						</div>
						<div class="card-bottom-devlop">
							<div class="details-devlop">
								2, 3 BHK Apartments<br>Kambipura, Mysore-Bangalore Road
							</div>
							<div class="price-devlop">₹75.94 L - 1.12 Cr</div>
						</div>
					</div>
				</div>

				<!-- Card 2 -->
				<div class="card-devlop">
					<img src="<?= base_url(); ?>userpanel/images/pexels-pixabay-302769.jpg" alt="Project 2">
					<div class="card-content-devlop">
						<div class="card-text-top-devlop">
							<h3>Wellington at Pride World City</h3>
							<p>by Pride Group</p>
						</div>
						<div class="card-bottom-devlop">
							<div class="details-devlop">
								3 BHK Apartment<br>Charholi Budruk, Pune
							</div>
							<div class="price-devlop">₹1.07 Cr - 1.17 Cr</div>
						</div>
					</div>
				</div>

				<!-- Card 3 -->
				<div class="card-devlop">
					<img src="<?= base_url(); ?>userpanel/images/pexels-pixabay-302769.jpg" alt="Project 3">
					<div class="card-content-devlop">
						<div class="card-text-top-devlop">
							<h3>Sunrise Residency</h3>
							<p>by Sunrise Developers</p>
						</div>
						<div class="card-bottom-devlop">
							<div class="details-devlop">
								2, 3.5 BHK Apartments<br>Electronic City, Bangalore
							</div>
							<div class="price-devlop">₹98 L - 1.45 Cr</div>
						</div>
					</div>
				</div>

				<!-- Card 4 -->
				<div class="card-devlop">
					<img src="https://via.placeholder.com/380x240.png?text=Project+4" alt="Project 4">
					<div class="card-content-devlop">
						<div class="card-text-top-devlop">
							<h3>Skyline Towers</h3>
							<p>by Skyline Builders</p>
						</div>
						<div class="card-bottom-devlop">
							<div class="details-devlop">
								Studio, 1, 2 BHK Apartments<br>Gujarat International Tec City
							</div>
							<div class="price-devlop">₹85.44 L - 1.86 Cr</div>
						</div>
					</div>
				</div>

			</div>

			<!-- Right Button -->
			<button class="slider-btn-devlop right">
				<i class="fas fa-chevron-right"></i>
			</button>
		</div>
	</section>
<?php } ?>

<!---------------Featured Devloper-------------->
<?php
if ($slider5[0]->status == 'On') {
?>
	<section class="Feat_Develop-section">
		<h2>Featured Developers</h2>
		<p>Exclusive showcase of top projects</p>
		<div class="Feat_Develop-slider-container">
			<div class="Feat_Develop-slider">

				<!-- CARD 1 -->
				<div class="Feat_Develop-card">
					<div class="Feat_Develop-card-header">
						<img src="https://housing-images.n7net.in/aa7e7725/d47684e56b2c4bd3d098d32769c11f61/v0/medium.png"
							class="Feat_Develop-logo" />
						<div class="Feat_Develop-info">
							<h3>Casagrand Builder Private Limited</h3>
							<p>2004 | 167 Projects</p>
						</div>
					</div>
					<p class="Feat_Develop-desc">Casagrand Builder Private Limited is a real estate enterprise committed to
						building aspirations and delivering value...</p>

					<div class="Feat_Develop-tabs">
						<button class="Feat_Develop-tab active"
							data-img="https://housing-images.n7net.in/4f2250e8/eeb32945a4ae2903acf6fffb120a74a1/v0/medium/casagrand_mercury-perambur-chennai-casagrand_builder_private_limited.jpg"
							data-name="Casagrand Mercury" data-location="Perambur, Chennai" data-price="₹1.0 Cr – 3.4 Cr">Casagrand
							Mercury</button>

						<button class="Feat_Develop-tab"
							data-img="https://housing-images.n7net.in/4f2250e8/2bec93290405be15dd91b75a91e7ed59/v0/medium/casagrand_casamia-pallavaram-chennai-casagrand_builder_private_limited.jpg"
							data-name="Casagrand Casamia" data-location="Pallavaram, Chennai" data-price="₹98 L – 2.1 Cr">Casagrand
							Casamia</button>
					</div>

					<div class="Feat_Develop-image-box">
						<img
							src="https://housing-images.n7net.in/4f2250e8/eeb32945a4ae2903acf6fffb120a74a1/v0/medium/casagrand_mercury-perambur-chennai-casagrand_builder_private_limited.jpg"
							class="Feat_Develop-main-img" />
						<div class="Feat_Develop-project-info">
							<strong>Casagrand Mercury</strong>
							<span>Perambur, Chennai</span>
							<span>₹1.0 Cr – 3.4 Cr</span>
						</div>
					</div>
				</div>

				<!-- CARD 2 -->
				<div class="Feat_Develop-card">
					<div class="Feat_Develop-card-header">
						<img src="https://housing-images.n7net.in/0b8ad14c/9340170ff09142120d79082b696f0cdd/v0/medium.png"
							class="Feat_Develop-logo" />
						<div class="Feat_Develop-info">
							<h3>Chandrarang Developers Pvt. Ltd.</h3>
							<p>2002 | 28 Projects</p>
						</div>
					</div>
					<p class="Feat_Develop-desc">Chandrarang Group founded in 1992, has set new trends and benchmarks of
						architectural excellence in Pune...</p>

					<div class="Feat_Develop-tabs">
						<button class="Feat_Develop-tab active"
							data-img="https://housing-images.n7net.in/4f2250e8/ff7788fd5b5ad85d6de51302dd5ac293/v0/medium/10_elite_akasa-pimple_gurav-pune-chandrarang_developers_%26_builders_pvt_ltd.jpeg"
							data-name="10 Elite Akasa" data-location="Pimple Gurav, Pune" data-price="₹87 L – 1.6 Cr">10 Elite
							Akasa</button>
						<button class="Feat_Develop-tab"
							data-img="https://housing-images.n7net.in/4f2250e8/3f0f97a3094c5503f6bd7c056bd29b77/v0/medium/chandrarang_serenity-wakad-pune-chandrarang_developers_%26_builders_pvt_ltd.jpeg"
							data-name="Serenity" data-location="Wakad, Pune" data-price="₹1.1 Cr – 2.2 Cr">Serenity</button>
					</div>

					<div class="Feat_Develop-image-box">
						<img
							src="https://housing-images.n7net.in/4f2250e8/ff7788fd5b5ad85d6de51302dd5ac293/v0/medium/10_elite_akasa-pimple_gurav-pune-chandrarang_developers_%26_builders_pvt_ltd.jpeg"
							class="Feat_Develop-main-img" />
						<div class="Feat_Develop-project-info">
							<strong>10 Elite Akasa</strong>
							<span>Pimple Gurav, Pune</span>
							<span>₹87 L – 1.6 Cr</span>
						</div>
					</div>
				</div>

				<!-- CARD 3 -->
				<div class="Feat_Develop-card">
					<div class="Feat_Develop-card-header">
						<img src="https://housing-images.n7net.in/0b8ad14c/0b8431e979434f0f8578e3cc515445e9/v0/medium.jpg"
							class="Feat_Develop-logo" />
						<div class="Feat_Develop-info">
							<h3>Gangotree Homes</h3>
							<p>1997 | 16 Projects</p>
						</div>
					</div>
					<p class="Feat_Develop-desc">At Gangotree Homes, we believe that real estate is more than just construction —
						it’s about creating spaces that inspire...</p>

					<div class="Feat_Develop-tabs">
						<button class="Feat_Develop-tab active"
							data-img="https://housing-images.n7net.in/4f2250e8/0ab270ed4a66bcec99ae5d5c456de574/v0/medium/gangotree_aabha-baner-pune-gangotree_homes.jpeg"
							data-name="Gangotree Aabha" data-location="Baner, Pune" data-price="₹1.3 Cr – 2.8 Cr">Aabha</button>
						<button class="Feat_Develop-tab"
							data-img="https://housing-images.n7net.in/4f2250e8/ec6829e6383ce178fe9d998717cd945e/v0/medium/casuarina_countryside_residences-kurunji_1-pune-gangotree_homes.jpeg"
							data-name="Casuarina Countryside" data-location="Kurunji, Pune"
							data-price="₹92 L – 1.6 Cr">Casuarina</button>
					</div>

					<div class="Feat_Develop-image-box">
						<img
							src="https://housing-images.n7net.in/4f2250e8/0ab270ed4a66bcec99ae5d5c456de574/v0/medium/gangotree_aabha-baner-pune-gangotree_homes.jpeg"
							class="Feat_Develop-main-img" />
						<div class="Feat_Develop-project-info">
							<strong>Gangotree Aabha</strong>
							<span>Baner, Pune</span>
							<span>₹1.3 Cr – 2.8 Cr</span>
						</div>
					</div>
				</div>

				<!-- CARD 4 -->
				<div class="Feat_Develop-card">
					<div class="Feat_Develop-card-header">
						<img src="https://housing-images.n7net.in/0b8ad14c/9340170ff09142120d79082b696f0cdd/v0/medium.png"
							class="Feat_Develop-logo" />
						<div class="Feat_Develop-info">
							<h3>Chandrarang Developers Pvt. Ltd.</h3>
							<p>2002 | 28 Projects</p>
						</div>
					</div>
					<p class="Feat_Develop-desc">Chandrarang Group founded in 1992, has set new trends and benchmarks of
						architectural excellence in Pune...</p>

					<div class="Feat_Develop-tabs">
						<button class="Feat_Develop-tab active"
							data-img="https://housing-images.n7net.in/4f2250e8/ff7788fd5b5ad85d6de51302dd5ac293/v0/medium/10_elite_akasa-pimple_gurav-pune-chandrarang_developers_%26_builders_pvt_ltd.jpeg"
							data-name="10 Elite Akasa" data-location="Pimple Gurav, Pune" data-price="₹87 L – 1.6 Cr">10 Elite
							Akasa</button>
						<button class="Feat_Develop-tab"
							data-img="https://housing-images.n7net.in/4f2250e8/3f0f97a3094c5503f6bd7c056bd29b77/v0/medium/chandrarang_serenity-wakad-pune-chandrarang_developers_%26_builders_pvt_ltd.jpeg"
							data-name="Serenity" data-location="Wakad, Pune" data-price="₹1.1 Cr – 2.2 Cr">Serenity</button>
					</div>

					<div class="Feat_Develop-image-box">
						<img
							src="https://housing-images.n7net.in/4f2250e8/ff7788fd5b5ad85d6de51302dd5ac293/v0/medium/10_elite_akasa-pimple_gurav-pune-chandrarang_developers_%26_builders_pvt_ltd.jpeg"
							class="Feat_Develop-main-img" />
						<div class="Feat_Develop-project-info">
							<strong>10 Elite Akasa</strong>
							<span>Pimple Gurav, Pune</span>
							<span>₹87 L – 1.6 Cr</span>
						</div>
					</div>
				</div>
			</div>

			<!-- Slider buttons -->
			<button class="slider-btn-Featured left">
				<i class="fas fa-angle-left"></i>
			</button>
			<button class="slider-btn-Featured right">
				<i class="fas fa-chevron-right"></i>
			</button>
		</div>
	</section>
<?php } ?>

<!--------seller properties start-->
<?php
if ($slider6[0]->status == 'On') {
?>
	<section class="properties-section">
		<div class="section-header">
			<h2>Top sell properties</h2>
			<p>Fresh listings to check out</p>
		</div>

		<div class="slider-container-new">
			<button class="slider-btn left" id="prevBtn1">&#10094;</button>

			<div class="slider" id="propertySlider">
				<!-- Property Card 1 -->
				<div class="property-card">
					<img src="<?= base_url(); ?>userpanel/images/pexels-pixabay-269077.jpg" alt="Property 1">
					<div class="property-info">
						<h3>Green Boulevard</h3>
						<p>1, 2, 3 BHK Apartments</p>
						<p>Sarjapur, Bangalore</p>
						<h4>₹30.0 L - 74.0 L</h4>
						<button class="contact-btn">Contact</button>
					</div>
				</div>

				<!-- Property Card 2 -->
				<div class="property-card">
					<img src="<?= base_url(); ?>userpanel/images/pexels-pixabay-302769.jpg" alt="Property 2">
					<div class="property-info">
						<h3>Casagrand Flagship</h3>
						<p>2, 3, 4 BHK Apartments</p>
						<p>Pallikaranai, Chennai</p>
						<h4>₹74.0 L - 1.33 Cr</h4>
						<button class="contact-btn">Contact</button>
					</div>
				</div>

				<!-- Property Card 3 -->
				<div class="property-card">
					<img src="<?= base_url(); ?>userpanel/images/pexels-pixabay-269077.jpg" alt="Property 3">
					<div class="property-info">
						<h3>ROF Amaltas</h3>
						<p>1, 3 BHK Apartments</p>
						<p>Gurgaon, Sector 92</p>
						<h4>₹30.53 L - 63.02 L</h4>
						<button class="contact-btn">Contact</button>
					</div>
				</div>

				<!-- Property Card 4 -->
				<div class="property-card">
					<img src="<?= base_url(); ?>userpanel/images/pexels-pixabay-269077.jpg" alt="Property 4">
					<div class="property-info">
						<h3>Dynamic Linea</h3>
						<p>1, 1.5 BHK Apartments</p>
						<p>Undri, Pune</p>
						<h4>₹21.61 L - 31.72 L</h4>
						<button class="contact-btn">Contact</button>
					</div>
				</div>
			</div>

			<button class="slider-btn right" id="nextBtn1">&#10095;</button>
		</div>
	</section>
<?php } ?>
<!--------Recommended sellers start-->
<?php
if ($slider7[0]->status == 'On') {
?>
	<section class="slider-section-seller">
		<h2 class="section-heading-seller">Recommended Sellers</h2>
		<p class="section-subtitle-seller">Top brokers and agents</p>

		<div class="slider-wrapper-seller">
			<!--------=========1st card ============-->
			<div class="slider-seller" id="sliderSeller1">

				<div class="card-seller">
					<div class="seller-header-seller">
						<img src="<?= base_url(); ?>userpanel/images/logo.png" alt="Link Properties">
						<div>
							<div class="seller-name-seller">Link Properties</div>
							<span class="badge-seller">HOUSING EXPERT PRO</span>
						</div>
					</div>
					<div class="location-seller">
						<ul>Sector 4</ul>
						<ul>Dwarka</ul>
					</div>
					<div class="stats-seller"><strong>16 years</strong> Experience · <strong>388</strong> Properties</div>
				</div>

				<div class="card-seller">
					<div class="seller-header-seller">
						<img src="https://via.placeholder.com/50" alt="Guru Ji Homes">
						<div>
							<div class="seller-name-seller">Guru Ji Homes</div>
							<span class="badge-seller">HOUSING EXPERT PRO</span>
						</div>
					</div>
					<div class="location-seller">
						<ul>Dwarka Mor</ul>
						<ul>Razapur Khurd</ul>
					</div>
					<div class="stats-seller"><strong>2 years</strong> Experience · <strong>57</strong> Properties</div>
				</div>

				<div class="card-seller">
					<div class="seller-header-seller">
						<img src="https://via.placeholder.com/50" alt="Hans India Real Estate">
						<div>
							<div class="seller-name-seller">Hans India Real Estate</div>
							<span class="badge-seller">HOUSING EXPERT PRO</span>
						</div>
					</div>
					<div class="location-seller">
						<ul>Dwarka Mor</ul>
						<ul>Razapur Khurd</ul>
					</div>
					<div class="stats-seller"><strong>16 years</strong> Experience · <strong>34</strong> Properties</div>
				</div>

				<div class="card-seller">
					<div class="seller-header-seller">
						<img src="https://via.placeholder.com/50" alt="Sikka Estates">
						<div>
							<div class="seller-name-seller">Sikka Estates</div>
							<span class="badge-seller">HOUSING EXPERT</span>
						</div>
					</div>
					<div class="location-seller">
						<ul>Dwarka Mor</ul>
						<ul>Razapur Khurd</ul>
					</div>
					<div class="stats-seller"><strong>10 years</strong> Experience · <strong>36</strong> Properties</div>
				</div>

				<div class="card-seller">
					<div class="seller-header-seller">
						<img src="https://via.placeholder.com/50" alt="Anuj Saluja">
						<div>
							<div class="seller-name-seller">Anuj Saluja</div>
							<span class="badge-seller">HOUSING EXPERT</span>
						</div>
					</div>
					<div class="location-seller">
						<ul>Dwarka Mor</ul>
						<ul>Razapur Khurd</ul>
					</div>
					<div class="stats-seller"><strong>10 years</strong> Experience · <strong>66</strong> Properties</div>
				</div>

			</div>
			<!--------=========2nd card ============-->
			<div class="slider-seller" id="sliderSeller2">

				<div class="card-seller">
					<div class="seller-header-seller">
						<img src="<?= base_url(); ?>userpanel/images/logo.png" alt="Link Properties">
						<div>
							<div class="seller-name-seller">Link Properties</div>
							<span class="badge-seller">HOUSING EXPERT PRO</span>
						</div>
					</div>
					<div class="location-seller">
						<ul>Sector 4</ul>
						<ul>Dwarka</ul>
					</div>
					<div class="stats-seller"><strong>16 years</strong> Experience · <strong>388</strong> Properties</div>
				</div>

				<div class="card-seller">
					<div class="seller-header-seller">
						<img src="https://via.placeholder.com/50" alt="Guru Ji Homes">
						<div>
							<div class="seller-name-seller">Guru Ji Homes</div>
							<span class="badge-seller">HOUSING EXPERT PRO</span>
						</div>
					</div>
					<div class="location-seller">
						<ul>Dwarka Mor</ul>
						<ul>Razapur Khurd</ul>
					</div>
					<div class="stats-seller"><strong>2 years</strong> Experience · <strong>57</strong> Properties</div>
				</div>

				<div class="card-seller">
					<div class="seller-header-seller">
						<img src="https://via.placeholder.com/50" alt="Hans India Real Estate">
						<div>
							<div class="seller-name-seller">Hans India Real Estate</div>
							<span class="badge-seller">HOUSING EXPERT PRO</span>
						</div>
					</div>
					<div class="location-seller">
						<ul>Dwarka Mor</ul>
						<ul>Razapur Khurd</ul>
					</div>
					<div class="stats-seller"><strong>16 years</strong> Experience · <strong>34</strong> Properties</div>
				</div>

				<div class="card-seller">
					<div class="seller-header-seller">
						<img src="https://via.placeholder.com/50" alt="Sikka Estates">
						<div>
							<div class="seller-name-seller">Sikka Estates</div>
							<span class="badge-seller">HOUSING EXPERT</span>
						</div>
					</div>
					<div class="location-seller">
						<ul>Dwarka Mor</ul>
						<ul>Razapur Khurd</ul>
					</div>
					<div class="stats-seller"><strong>10 years</strong> Experience · <strong>36</strong> Properties</div>
				</div>

				<div class="card-seller">
					<div class="seller-header-seller">
						<img src="https://via.placeholder.com/50" alt="Anuj Saluja">
						<div>
							<div class="seller-name-seller">Anuj Saluja</div>
							<span class="badge-seller">HOUSING EXPERT</span>
						</div>
					</div>
					<div class="location-seller">
						<ul>Dwarka Mor</ul>
						<ul>Razapur Khurd</ul>
					</div>
					<div class="stats-seller"><strong>10 years</strong> Experience · <strong>66</strong> Properties</div>
				</div>

			</div>


			<!-- ARROWS -->
			<div class="arrow-seller arrow-left-seller" id="prevSeller">&#10094;</div>
			<div class="arrow-seller arrow-right-seller" id="nextSeller">&#10095;</div>
		</div>
	</section>
<?php } ?>

<!-------------Newly-added properties start----------------------->
<?php
if ($slider8[0]->status == 'On') {
?>
	<section class="properties-section">
		<div class="section-header">
			<h2>Newly-added properties</h2>
			<p>Fresh listings to check out</p>
		</div>

		<div class="slider-container-new">
			<button class="slider-btn left" id="prevBtn1">&#10094;</button>

			<div class="slider" id="propertySlider">
				<!-- Property Card 1 -->
				<div class="property-card">
					<img src="<?= base_url(); ?>userpanel/images/pexels-pixabay-269077.jpg" alt="Property 1">
					<div class="property-info">
						<h3>Green Boulevard</h3>
						<p>1, 2, 3 BHK Apartments</p>
						<p>Sarjapur, Bangalore</p>
						<h4>₹30.0 L - 74.0 L</h4>
						<button class="contact-btn">Contact</button>
					</div>
				</div>

				<!-- Property Card 2 -->
				<div class="property-card">
					<img src="<?= base_url(); ?>userpanel/images/pexels-pixabay-302769.jpg" alt="Property 2">
					<div class="property-info">
						<h3>Casagrand Flagship</h3>
						<p>2, 3, 4 BHK Apartments</p>
						<p>Pallikaranai, Chennai</p>
						<h4>₹74.0 L - 1.33 Cr</h4>
						<button class="contact-btn">Contact</button>
					</div>
				</div>

				<!-- Property Card 3 -->
				<div class="property-card">
					<img src="<?= base_url(); ?>userpanel/images/pexels-pixabay-269077.jpg" alt="Property 3">
					<div class="property-info">
						<h3>ROF Amaltas</h3>
						<p>1, 3 BHK Apartments</p>
						<p>Gurgaon, Sector 92</p>
						<h4>₹30.53 L - 63.02 L</h4>
						<button class="contact-btn">Contact</button>
					</div>
				</div>

				<!-- Property Card 4 -->
				<div class="property-card">
					<img src="<?= base_url(); ?>userpanel/images/pexels-pixabay-269077.jpg" alt="Property 4">
					<div class="property-info">
						<h3>Dynamic Linea</h3>
						<p>1, 1.5 BHK Apartments</p>
						<p>Undri, Pune</p>
						<h4>₹21.61 L - 31.72 L</h4>
						<button class="contact-btn">Contact</button>
					</div>
				</div>
			</div>

			<button class="slider-btn right" id="nextBtn1">&#10095;</button>
		</div>
	</section>
<?php } ?>

<!----------------sell property section start--------------->
<?php
if ($slider9[0]->status == 'On') {
?>
	<section class="sell-section">
		<h2>Have a property to sell?</h2>

		<div class="sell-box">
			<div class="sell-content">
				<p>List your property & connect with clients faster!</p>
				<a href="sell.html">Sell your Property</a>
			</div>

			<!-- This image will be visible only on mobile -->
			<div class="sell-image">
				<img src="<?= base_url(); ?>userpanel/images/property-img2.png" alt="Sell Property">
			</div>
		</div>
	</section>
<?php } ?>
<!-------============Plans code start======================-->
<?php
if ($slider10[0]->status == 'On') {
?>
	<section class="plan-view">
		<h2 class="plans-heading">Get 10x Leads by Upgrading to Our Plans</h2>
		<p class="plans-subheading">Choose the best plan to increase your property visibility</p>

		<div class="plans-container">
			<!-- Agent Plan -->
			<div class="plan-card" style="background-image: url('<?= base_url(); ?>userpanel/images/pexels-pixabay-269077.jpg');">
				<div class="card-body">
					<div class="plan-title">
						<h4>Broker Plan</h4>
					</div>
					<div class="plan-desc">
						<p>Boost your client reach and showcase listings effectively.</p>
					</div>
					<div class="plan-footer">
						<a href="broker.html"><button>Visit Now</button></a>
					</div>
				</div>
			</div>

			<!-- Developer Plan -->
			<div class="plan-card"
				style="background-image: url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=600&q=80');">
				<div class="card-body">
					<div class="plan-title">
						<h4>Developer Plan</h4>
					</div>
					<div class="plan-desc">
						<p>Promote your new projects to thousands of potential buyers.</p>
					</div>
					<div class="plan-footer">
						<a href="developer.html"><button>Visit Now</button></a>
					</div>
				</div>
			</div>

			<!-- Owners Plan -->
			<div class="plan-card" style="background-image: url('<?= base_url(); ?>userpanel/images/pexels-pixabay-302769.jpg');">
				<div class="card-body">
					<div class="plan-title">
						<h4>Owners Plan</h4>
					</div>
					<div class="plan-desc">
						<p>List your property and attract serious buyers faster.</p>
					</div>
					<div class="plan-footer">
						<a href="owner.html"><button>Visit Now</button></a>
					</div>
				</div>
			</div>

			<!-- Interior Designer Plan -->
			<div class="plan-card" style="background-image: url('<?= base_url(); ?>userpanel/images/banner.jpg');">
				<div class="card-body">
					<div class="plan-title">
						<h4>Interior Designer Plan</h4>
					</div>
					<div class="plan-desc">
						<p>Showcase your designs and get more high-value clients.</p>
					</div>
					<div class="plan-footer">
						<a href="designer.html"><button>Visit Now</button></a>
					</div>
				</div>
			</div>
		</div>
	</section>
<?php } ?>


<?php
if ($slider11[0]->status == 'On') {
?>
	<!-------============News and Articles code start======================-->
	<section class="news-section">
		<div class="news-header">
			<div>
				<h2><?= $cms1[0]->title; ?></h2>
				<p><?= $cms1[0]->sub_title; ?></p>
			</div>
			<button class="explore-btn">Explore Services ➜</button>
		</div>

		<div class="news-slider">
			<button class="slider-btn prev">&#10094;</button>

			<div class="news-cards">
				<!-- Card 1 -->
				<?php
				foreach ($news as $newsrow) {

				?>
					<div class="news-card">
						<img src="<?= base_url(); ?>uploads/blog/<?= $newsrow->blog_image; ?>" alt="<?= $newsrow->blog_title; ?>">
						<div class="news-card-content">
							<h3><?= $newsrow->blog_title; ?></h3>
							<p><?= substr(strip_tags($newsrow->blog_details), 0, 60); ?>...</p>
							<div class="news-meta">
								<span>Dhwani Meharchandani</span>
								<span><?= date('M Y', strtotime($newsrow->date)); ?></span>
							</div>
						</div>
					</div>
				<?php } ?>

			</div>
			<button class="slider-btn next">&#10095;</button>
		</div>

		<!-- Mobile button -->
		<button class="explore-btn mobile-btn">Explore Services ➜</button>
	</section>
<?php } ?>
