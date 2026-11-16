<?php
include "navbar.php";
$i_id = $_SESSION['i_id'];
?>
<!-- Start - Content Body -->
<main class="content-body">
	<div class="container-fluid">

		<!-- Start - Page Title & Breadcrumb -->
		<div class="page-title">
			<h3>My Shares</h3>
		</div>
		<!-- End - Page Title & Breadcrumb -->

		<div class="row">
			<?php
			$stmt=$admin->ret("SELECT * FROM properties INNER JOIN investments ON investments.prop_id=properties.prop_id where inv_status='approved' AND payment='recieved'");
			while($prop=$stmt->fetch(PDO::FETCH_ASSOC)){
			
			?>

			<!-- Start - Product 1 -->
			<div class="col-lg-6 col-xl-6">
				<div class="card">
					<div class="card-body">
						<div class="row">
							<div class="col-md-5 col-lg-12 col-xl-5">
								<div class="new-arrival-product mb-4 mb-xl-0">
									<div class="overflow-hidden">
										<img class="img-fluid rounded" src="Controller/<?php echo $prop['prop_image']?>" alt="/">
									</div>
								</div>
							</div>
							<div class="col-md-7 col-lg-12 col-xl-7">
								<div class="position-relative">
									<h5><a href="ecom-product-detail.html"><?php echo $prop['prop_name'] ?></a></h5>
									<div class="d-table mb-3 w-100">
										<ul class="d-flex gap-1">
											<li><i class="fa fa-star text-warning"></i></li>
											<li><i class="fa fa-star text-warning"></i></li>
											<li><i class="fa fa-star text-warning"></i></li>
											<li><i class="fa fa-star"></i></li>
											<li><i class="fa fa-star"></i></li>
										</ul>
										<span class="fs-14">(34 reviews) / </span><a class="text-decoration-underline text-gray" href="#" data-bs-toggle="modal" data-bs-target="#reviewModal">Write a review?</a>
										<p class="fw-semibold fs-24 float-end mb-0 text-primary">₹<?php echo $prop['purchased_shares']*$prop['sharePrice'] ?></p>
									</div>
									<!-- <p>Availability: <span class="c"> In stock <i class="fa fa-check-circle text-success"></i></span></p> -->
									<p>Proeprty Id: <span class="fs-12"><?php  echo $prop['prop_id']?></span> </p>
									<p>Name: <span class="fs-12"><?php echo $prop['prop_name'] ?></span></p>
									<p><?php echo $prop['prop_details'] ?></p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- End - Product 1 -->
<?php } ?>

			<!-- Start - Modal Review -->
			<div class="modal fade" id="reviewModal">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title">Review</h5>
							<button type="button" class="btn-close" data-bs-dismiss="modal">
							</button>
						</div>
						<div class="modal-body">
							<form>
								<div class="text-center mb-4">
									<img class="img-fluid rounded" width="78" src="assets/images/avatar/1.webp" alt="DexignZone">
								</div>
								<div class="form-group">
									<div class="rating-widget mb-4 text-center">
										<!-- Rating Stars Box -->
										<div class="rating-stars">
											<ul id="stars">
												<li class="star" title="Poor" data-value="1">
													<i class="fa fa-star fa-fw"></i>
												</li>
												<li class="star" title="Fair" data-value="2">
													<i class="fa fa-star fa-fw"></i>
												</li>
												<li class="star" title="Good" data-value="3">
													<i class="fa fa-star fa-fw"></i>
												</li>
												<li class="star" title="Excellent" data-value="4">
													<i class="fa fa-star fa-fw"></i>
												</li>
												<li class="star" title="WOW!!!" data-value="5">
													<i class="fa fa-star fa-fw"></i>
												</li>
											</ul>
										</div>
									</div>
								</div>
								<div class="mb-3">
									<textarea class="form-control" placeholder="Comment" rows="5"></textarea>
								</div>
								<button class="btn btn-success btn-block w-100">RATE</button>
							</form>
						</div>
					</div>
				</div>
			</div>
			<!-- End - Modal Review -->

		</div>
	</div>
</main>
<!-- End - Content Body -->

<!-- Start - Footer -->
<div class="footer">
	<div class="copyright">
		<p>Copyright © Designed &amp; Developed by <a href="http://dexignzone.com/" target="_blank">DexignZone</a> <span class="current-year">2024</span></p>
	</div>
</div>
<!-- End - Footer -->

</div>
<!-- End - Main wrapper -->

<!-- Start - Script -->
<script src="assets/vendor/jquery/dist/jquery.min.js"></script>
<script src="assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
<script src="assets/vendor/%40yaireo/tagify/dist/tagify.js"></script>
<script src="assets/vendor/metismenu/dist/metisMenu.min.js"></script>

<!-- Script For Star Rating Js -->
<script src="assets/vendor/star-rating/jquery.star-rating-svg.js"></script>

<!-- Script For Multiple Languages -->
<script src="assets/vendor/i18n/i18n.js"></script>
<script src="assets/js/translator.js"></script>

<!-- Script For Custom JS -->
<script src="assets/js/deznav-init.js"></script>
<script src="assets/js/custom.js"></script>

<!-- Script For demo Styleswitcher -->
<script src="assets/js/styleSwitcher.js"></script>
<script src="assets/js/demo.js"></script>

</body>

<!-- Mirrored from https://Fracto-html.vercel.app/ecom-product-list.html by HTTrack Website Copier/3.x [XR&CO], Sat, 07 Nov 2026 06:07:59 GMT -->

</html>