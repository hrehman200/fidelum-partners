<?php
/**
 * Template Name: Fidelum Group Landing
 * Description: Parent-brand landing page for fidelum.com (local preview).
 *
 * @package bb-theme-child
 */

if (!defined('ABSPATH')) {
	exit;
}

$asset_uri = get_stylesheet_directory_uri() . '/group-landing';
$asset_dir = get_stylesheet_directory() . '/group-landing';
$ver       = (string) filemtime($asset_dir . '/group-landing.css');

$partners_home     = function_exists('fidelum_partners_home_url') ? fidelum_partners_home_url() : home_url('/');
$health_home       = 'https://fidelumhealth.com/';
$human_brand       = 'https://thehumanbrand.com/';
$human_remedy      = 'https://fidelumhealth.com/the-human-remedy/';
$partners_evidence = home_url('/evidence/');
$health_evidence   = 'https://fidelumhealth.com/fidelum-health-resources/';
$contact_partners  = home_url('/contact-us/');
$contact_health    = 'https://fidelumhealth.com/contact/';
$privacy           = home_url('/privacy-policy/');
$sitemap           = home_url('/sitemap/');
$assets            = $asset_uri . '/assets';
$icon_ver          = (string) max(
	(int) @filemtime($asset_dir . '/assets/tab-icon-white.png'),
	(int) @filemtime($asset_dir . '/assets/tab-icon-partners.png'),
	(int) @filemtime($asset_dir . '/assets/tab-icon-health.png')
);
$img_ver           = (string) max(
	(int) @filemtime($asset_dir . '/assets/img-human-brand.jpg'),
	(int) @filemtime($asset_dir . '/assets/img-human-remedy.jpg'),
	(int) @filemtime($asset_dir . '/assets/img-nejm.png')
);

?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo esc_html(wp_get_document_title()); ?></title>
	<script>document.documentElement.classList.remove('no-js');</script>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@500&family=Roboto:wght@400;500;600;700&display=swap" rel="stylesheet">
	<?php wp_head(); ?>
	<link rel="stylesheet" href="<?php echo esc_url($asset_uri . '/group-landing.css?v=' . rawurlencode($ver)); ?>">
</head>
<body <?php body_class('fg-landing'); ?>>
<?php wp_body_open(); ?>

<a class="screen-reader-text" href="#fg-main">Skip to content</a>

<?php
if (function_exists('fidelum_render_org_tabs')) {
	fidelum_render_org_tabs();
}
?>

<header class="fg-header">
	<div class="fg-header__inner">
		<a class="fg-logo" href="<?php echo esc_url(home_url('/')); ?>">
			<img src="<?php echo esc_url($assets . '/logo-group-header.png'); ?>" alt="Fidelum Group" width="274" height="116">
		</a>
		<div class="fg-header__actions">
			<a class="fg-contact-link" href="#fg-connect">Contact Us</a>
			<div class="fg-lang" id="fg-language">
				<?php echo do_shortcode('[google-translator]'); ?>
			</div>
		</div>
	</div>
</header>

<main id="fg-main">
	<section class="fg-hero" aria-label="Introduction">
		<div class="fg-hero__inner">
			<h1>Research-Driven Insights. Strategies That Deliver Results.</h1>
			<p>Fidelum Group governs two research-based consulting businesses—Fidelum Partners and Fidelum Health—that help organizations make better-informed decisions that generate stronger results.</p>
			<p>Our teams design and deliver customized research, analytics and strategy engagements to address clients’ most difficult challenges. We combine deep insights, rigorous analysis and practical experience to create actionable strategies and results.</p>
		</div>
	</section>

	<section class="fg-section" aria-labelledby="fg-biz-heading">
		<div class="fg-wrap">
			<h2 id="fg-biz-heading">Two Businesses. Customized Research and Consulting Solutions.</h2>
			<div class="fg-biz-grid">
				<article class="fg-biz-card">
					<h3>Fidelum Partners</h3>
					<p>Fidelum Partners helps businesses address critical marketing, customer and growth challenges through custom research, analytics and strategic consulting. Projects are tailored to each client’s objectives, from identifying opportunities to guiding decisions and investments.</p>
					<a class="fg-btn fg-btn--semibold" href="<?php echo esc_url($partners_home); ?>">Explore Fidelum Partners</a>
				</article>
				<article class="fg-biz-card">
					<h3>Fidelum Health</h3>
					<p>Fidelum Health helps healthcare organizations address patient, staff and care provider experience challenges through customized research, measurement, analytics and strategic consulting. Its work includes—but is not limited to—patient experience, engagement, relationships and outcomes improvement.</p>
					<a class="fg-btn fg-btn--semibold" href="<?php echo esc_url($health_home); ?>">Explore Fidelum Health</a>
				</article>
			</div>
		</div>
	</section>

	<section class="fg-section fg-section--cream" aria-labelledby="fg-insights-heading">
		<div class="fg-wrap fg-section--cream-top-rule fg-insights">
			<h2 id="fg-insights-heading">Actionable Insights Tailored to the Challenge</h2>
			<p>Every engagement begins with the client’s objectives and priorities. We use qualitative and quantitative research methods, analytics and strategic expertise to deliver evidence-based insights and actionable strategies. Our unique and proprietary HUMAN Brand™ and HUMAN Remedy™ research methods offer deeper human insights that yield stronger and more sustainable results.</p>
		</div>
	</section>

	<section class="fg-section" aria-labelledby="fg-books-heading">
		<div class="fg-wrap">
			<h2 id="fg-books-heading">Award-Winning Books &amp; Peer-Reviewed Research</h2>
			<p class="fg-section__lead">The ground-breaking work of Fidelum Partners and Fidelum Health has also been highlighted in award-winning books and peer-reviewed journal articles. These publications demonstrate our thought-leadership and help make a positive impact on the practices of organizations of all kinds.</p>
			<div class="fg-books-grid">
				<article class="fg-book-card">
					<div class="fg-book-card__media fg-book-card__media--brand">
						<img src="<?php echo esc_url($assets . '/img-human-brand.jpg?v=' . rawurlencode($img_ver)); ?>" alt="The HUMAN Brand">
					</div>
					<div class="fg-book-card__body">
						<h3>The Psychology of Customer Trust &amp; Loyalty</h3>
						<a class="fg-btn" href="<?php echo esc_url($human_brand); ?>">Learn more</a>
					</div>
				</article>
				<article class="fg-book-card">
					<div class="fg-book-card__media fg-book-card__media--remedy">
						<img src="<?php echo esc_url($assets . '/img-human-remedy.jpg?v=' . rawurlencode($img_ver)); ?>" alt="The HUMAN Remedy">
					</div>
					<div class="fg-book-card__body">
						<h3>The Profound Impact of Relationships on Health &amp; Well-Being</h3>
						<a class="fg-btn" href="<?php echo esc_url($human_remedy); ?>">Learn more</a>
					</div>
				</article>
				<article class="fg-book-card">
					<div class="fg-book-card__media fg-book-card__media--nejm">
						<img src="<?php echo esc_url($assets . '/img-nejm.png?v=' . rawurlencode($img_ver)); ?>" alt="NEJM Catalyst Innovations in Care Delivery">
					</div>
					<div class="fg-book-card__body">
						<h3>Published Evidence</h3>
						<div class="fg-btn-stack">
							<a class="fg-btn" href="<?php echo esc_url($partners_evidence); ?>">Fidelum Partners Evidence</a>
							<a class="fg-btn" href="<?php echo esc_url($health_evidence); ?>">Fidelum Health Evidence</a>
						</div>
					</div>
				</article>
			</div>
		</div>
	</section>

	<section class="fg-section fg-section--cream" id="fg-connect" aria-labelledby="fg-connect-heading">
		<div class="fg-wrap fg-connect">
			<div>
				<h2 id="fg-connect-heading">Let’s connect</h2>
				<p>Interested in learning more about our research or consulting services? Connect with one of our Fidelum businesses.</p>
			</div>
			<div class="fg-connect__actions">
				<a class="fg-btn fg-btn--semibold" href="<?php echo esc_url($contact_partners); ?>">Contact Fidelum Partners</a>
				<a class="fg-btn fg-btn--semibold" href="<?php echo esc_url($contact_health); ?>">Contact Fidelum Health</a>
			</div>
		</div>
	</section>
</main>

<footer class="fg-footer">
	<div class="fg-wrap">
		<p class="fg-footer__note">Fidelum Group is the parent organization of Fidelum Partners and Fidelum Health, two separate operating businesses.</p>
		<div class="fg-footer__row">
			<nav class="fg-footer__links" aria-label="Footer">
				<a href="<?php echo esc_url($partners_home); ?>">Fidelum Partners</a>
				<span class="fg-footer__sep" aria-hidden="true">|</span>
				<a href="<?php echo esc_url($health_home); ?>">Fidelum Health</a>
				<span class="fg-footer__sep" aria-hidden="true">|</span>
				<a href="<?php echo esc_url($contact_partners); ?>">Contact Us</a>
				<span class="fg-footer__sep" aria-hidden="true">|</span>
				<a href="<?php echo esc_url($privacy); ?>">Privacy Policy</a>
				<span class="fg-footer__sep" aria-hidden="true">|</span>
				<a href="<?php echo esc_url($sitemap); ?>">Site Map</a>
			</nav>
			<p class="fg-footer__copy">Copyright &copy; <?php echo esc_html(gmdate('Y')); ?> Fidelum</p>
		</div>
	</div>
</footer>

<script src="<?php echo esc_url($asset_uri . '/group-landing.js?v=' . rawurlencode($ver)); ?>" defer></script>
<?php wp_footer(); ?>
</body>
</html>
