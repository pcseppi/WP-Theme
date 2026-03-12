<?php
/**
 * Title: Hero Section
 * Slug: prixweb/hero-section
 * Categories: prixweb
 * Keywords: hero, banner, header
 */
?>

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"primary","textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-white-color has-primary-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">

	<!-- wp:heading {"textAlign":"center","level":1,"textColor":"white"} -->
	<h1 class="wp-block-heading has-text-align-center has-white-color has-text-color"><?php echo esc_html__( 'Überschrift hier eingeben', 'prixweb' ); ?></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","fontSize":"medium","textColor":"light"} -->
	<p class="has-text-align-center has-light-color has-text-color has-medium-font-size"><?php echo esc_html__( 'Eine kurze Beschreibung oder ein Untertitel für den Hero-Bereich.', 'prixweb' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button {"backgroundColor":"highlight","textColor":"white"} -->
		<div class="wp-block-button"><a class="wp-block-button__link has-white-color has-highlight-background-color has-text-color has-background wp-element-button" href="#"><?php echo esc_html__( 'Mehr erfahren', 'prixweb' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->

</div>
<!-- /wp:group -->
