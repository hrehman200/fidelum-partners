<div class="amp-wp-title-bar">
	<div class="wrap">
		<a class="logo" href="<?php echo esc_url( $this->get( 'home_url' ) ); ?>">
			<?php echo esc_html( $this->get( 'blog_name' ) ); ?>
		</a>
		<?php
		if( has_nav_menu( 'header' ) ) {
			echo '<nav class="nav-header"><div class="mobile-open">&#9776;</div>';
			wp_nav_menu( array( 'theme_location' => 'amp-header', 'container' => 'false', 'depth' => 2 ) );
			echo '</nav>';
		}
		?>
	</div>
</div>
