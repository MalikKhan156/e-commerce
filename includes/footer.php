<div id="footer"> <!-- footer section start -->
	<div class="container">
		<div class="row">
			<div class="col-md-3 col-sm-6"><!--col-md-3 col-sm-6 Start-->
				<h4>Pages</h4>
				<ul>
					<li><a href="cart.php">Shopping Cart</a></li>
					<li><a href="contactus.php">Contact Us</a></li>
					<li><a href="shop.php">Shop</a></li>
					<li><a href="customer/my_account.php?my_order">My Account</a></li>
				</ul>
				<hr>
				<h4>User Section</h4>
				<ul>
					<li><a href="checkout.php">Login</a></li>
					<li><a href="customer_registration.php">Register</a></li>
					<li><a href="customer/my_account.php?my_order">Account</a></li>
					<li><a href="cart.php">Cart</a></li>
				</ul>
				<hr class="hidden-md hidden-lg hidden-sm">
			</div><!--col-md-3 col-sm-6 End-->
			<div class="col-md-3 col-sm-6"> <!--col-md-3 col-sm-6 Start-->
				<h4>Top Product Categories</h4>
				<ul>
					<?php 
					$get_p_cats="select * from product_categories";
					$run_p_cats=mysqli_query($con,$get_p_cats);
					while ($row_p_cat=mysqli_fetch_array($run_p_cats)) {
						$p_cat_id=$row_p_cat['p_cat_id'];
						$p_cat_title=$row_p_cat['p_cat_title'];
						echo "<li><a href='shop.php?p_cat=$p_cat_id'> $p_cat_title </a></li>";
					}
					?>
				</ul>
				<hr class="hidden-md hidden-lg">
			</div> <!--col-md-3 col-sm-6 End-->

			<div class="col-md-3 col-sm-6"> <!--col-md-3 col-sm-6 Start-->
				
				<a href="contactus.php">Go To Contact Us Page</a>
				<hr class="hidden-md hidden-lg">
			</div><!--col-md-3 col-sm-6 End-->
			
			<div class="col-md-3 col-sm-6"> <!--col-md-3 col-sm-6 Start-->
				<h4>Get the news</h4>
				<p class="text-muted">
					Subscribe Here For getting news of Digitronics
				</p>
				
				<br>
				<h4>Stay in Touch</h4>
				<p class="social">
					<a href="https://www.facebook.com/share/1BcXWE1eQH/"><i class="fa fa-facebook"></i></a>
					<a href="https://www.instagram.com/alqadishoppinghub?igsh=MWpyZ3AxeWhydTIzbg=="><i class="fa fa-instagram"></i></a>
					<a href="https://maps.app.goo.gl/GLVG8bS4rHin8gKb9"><i class="fa fa-google-plus"></i></a>
					
				</p>
			
			</div><!--col-md-3 col-sm-6 End-->

		</div>
	</div>
</div> <!-- footer section End -->

<div id="copyright"> <!-- copyright section start -->
	<div class="container">
		<div class="col-md-6">
			<p class="pull-left">	&copy; 2025 AL QADI
			</p>
		</div>
		<div class="container">
		<div class="col-md-6">
			<p class="pull-right">	Template By: <a href="#">alqadishoppinghub.com</a>
			</p>
		</div>
	</div>
</div> <!-- copyright section End -->