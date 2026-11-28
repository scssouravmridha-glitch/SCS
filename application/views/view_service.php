<div class="banner-slider" style="background-image: url(<?php echo base_url(); ?>public/uploads/<?php echo $setting['banner_service']; ?>)">
	<div class="bg"></div>
	<div class="bannder-table">
		<div class="banner-text">
			<h1>Products</h1>
		</div>
	</div>
</div>

<div class="services-area pt_10 pb_40">
	<div class="container">
		<div class="row">
			<?php
			foreach($service as $row) {
				?>
				<div class="col-md-3 col-sm-6 col-xs-12 ">
					<div class="services-item text-center">
						    <img src="<?php echo base_url(); ?>public/uploads/<?php echo $row['photo']; ?>" class="img-fluid">
						<div class="text-justify">
							<h4 class=" product_title"><a href="<?php echo base_url(); ?>service/view/<?php echo $row['id']; ?>"><?php echo $row['heading']; ?></a></h4>
							<div class="product_desc"><?php echo $row['short_content']; ?></div>
							<div class="services-link">
								<a style="background-color:#ffffff !important" href="<?php echo base_url(); ?>service/view/<?php echo $row['id']; ?>">Buy Now <i class="fa fa-angle-double-right"></i></a>
							</div>
						</div>
					</div>
				</div>
				<?php
			}
			?>
		</div>
	</div>
</div>