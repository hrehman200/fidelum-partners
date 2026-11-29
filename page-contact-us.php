<?php
/**
 * Template Name: Contact Us (Calendly)
 * Description: Calendly booking for Partners contact-us with prior heading + address/map sidebar.
 *
 * Also auto-applies via slug `contact-us` / template_include.
 *
 * @package bb-theme-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$calendly_url = 'https://calendly.com/fidelum/30min?primary_color=0F8674&text_color=222628';
$map_src      = 'https://maps.google.com/maps?q=125+Strafford+Ave,+Ste+116+Wayne,+PA+19087&output=embed&z=13';
$press_kit    = 'https://fidelum.com/wp-content/uploads/2026/05/HUMAN%20Brand%20Speaking%20%26%20Training%20Press%20Kit%202026.pdf';

get_header();
?>

<div id="fl-main-content-inner" class="fp-contact-page">
	<div class="fp-contact-page__container">
		<h1 class="fp-contact-page__heading">Schedule Time With Us at Your Convenience</h1>

		<div class="fp-contact-page__columns">
			<div class="fp-contact-page__calendly">
				<!-- Calendly inline widget begin -->
				<div
					class="calendly-inline-widget"
					data-url="<?php echo esc_attr( $calendly_url ); ?>"
					style="min-width:320px;height:800px;"
				></div>
				<script type="text/javascript" src="https://assets.calendly.com/assets/external/widget.js" async></script>
				<!-- Calendly inline widget end -->
			</div>

			<aside class="fp-contact-page__sidebar" role="complementary">
				<div class="fp-contact-page__card">
					<h2 class="fp-contact-page__aside-title">Fidelum Partners Office Address</h2>
					<p class="fp-contact-page__aside-body">
						125 Strafford Ave, Ste 116<br>
						Wayne, PA 19087<br>
						<a href="tel:+16109944000">610-994-4000</a>
					</p>

					<div class="fp-contact-page__map">
						<iframe
							id="gmap_canvas"
							title="Fidelum Partners office map"
							src="<?php echo esc_attr( $map_src ); ?>"
							loading="lazy"
							referrerpolicy="no-referrer-when-downgrade"
						></iframe>
					</div>

					<h2 class="fp-contact-page__aside-title">Speaking Engagements</h2>
					<p class="fp-contact-page__aside-body">
						<a href="mailto:Speaking@Fidelum.com">Speaking@Fidelum.com</a><br>
						<a href="<?php echo esc_url( $press_kit ); ?>" target="_blank" rel="noopener noreferrer">Speaking Press Kit</a>
					</p>
				</div>
			</aside>
		</div>
	</div>
</div>

<style>
/* Isolate from theme sidebar floats / tpl-sidebar */
.fp-contact-page {
	background-color: #F6F3E2;
	padding: 30px 15px 3.5rem;
	width: 100%;
	box-sizing: border-box;
}
.fp-contact-page__container {
	max-width: 1170px;
	margin: 0 auto;
	width: 100%;
}
.fp-contact-page__heading {
	margin: 0 0 1.25rem;
	padding: 0;
	text-align: left;
	color: #085B4D;
	font-family: Helvetica, Arial, sans-serif;
	font-weight: 700;
	font-size: 36px;
	line-height: 1.2;
}
.fp-contact-page__columns {
	display: grid;
	grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); /* equal widths on large screens */
	gap: 28px;
	align-items: start; /* tops of Calendly + map card line up */
}
.fp-contact-page__calendly {
	min-width: 0;
	background: #fff;
	border: 1px solid #e5e1d6;
	overflow: hidden;
}
.fp-contact-page__calendly .calendly-inline-widget {
	width: 100% !important;
	max-width: 100%;
	height: 800px !important;
}
.fp-contact-page__sidebar {
	min-width: 0;
	float: none !important;
	width: auto !important;
	margin: 0 !important;
	padding: 0 !important;
	position: static !important;
}
.fp-contact-page__card {
	background: #fff;
	padding: 22px 20px 24px;
	border: 1px solid #e5e1d6;
}
.fp-contact-page__aside-title {
	margin: 0 0 0.55rem;
	color: #085B4D;
	font-family: Helvetica, Arial, sans-serif;
	font-weight: 700;
	font-size: 18px;
	line-height: 1.3;
}
.fp-contact-page__aside-title + .fp-contact-page__aside-body + .fp-contact-page__aside-title,
.fp-contact-page__map + .fp-contact-page__aside-title {
	margin-top: 1.25rem;
}
.fp-contact-page__aside-body {
	margin: 0 0 1rem;
	color: #222628;
	font-family: Helvetica, Arial, sans-serif;
	font-size: 15px;
	line-height: 1.55;
}
.fp-contact-page__aside-body a {
	color: #0f8674;
	text-decoration: none;
}
.fp-contact-page__aside-body a:hover {
	text-decoration: underline;
}
.fp-contact-page__map {
	margin: 0 0 0.5rem;
}
.fp-contact-page__map iframe {
	display: block;
	width: 100%;
	height: 200px;
	border: 0;
	background: #f3f3f3;
}

/* Kill theme sidebar/content float rules on this page only */
body.page-id-1051 .fl-page-content,
body.page-template-page-contact-us .fl-page-content,
body.page-template-tpl-sidebar .fl-page-content {
	background-color: #F6F3E2;
}
body.page-id-1051 #fl-main-content > .container,
body.page-id-1051 #fl-main-content > .row {
	max-width: none;
	width: 100%;
	margin: 0;
	padding: 0;
}

@media screen and (max-width: 991px) {
	.fp-contact-page__columns {
		grid-template-columns: 1fr;
		gap: 24px;
	}
	.fp-contact-page__heading {
		font-size: 28px;
	}
	.fp-contact-page__calendly .calendly-inline-widget {
		height: 780px !important;
	}
}
</style>

<?php
get_footer();
