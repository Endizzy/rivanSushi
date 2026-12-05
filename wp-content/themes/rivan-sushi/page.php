<?php
/**
 * Page template.
 *
 * @package RivanSushi
 */

declare(strict_types=1);

get_header();

$is_account = function_exists('is_account_page') && is_account_page();
$is_cart = function_exists('is_cart') && is_cart();
$is_checkout = function_exists('is_checkout') && is_checkout() && !(function_exists('is_wc_endpoint_url') && is_wc_endpoint_url('order-received'));
$is_thankyou = function_exists('is_wc_endpoint_url') && is_wc_endpoint_url('order-received');
$hide_title = $is_account || $is_cart || $is_checkout || $is_thankyou;
$section_mod = $is_account
	? ' rivan-section--account'
	: ($is_cart
		? ' rivan-section--cart'
		: ($is_thankyou
			? ' rivan-section--thankyou'
			: ($is_checkout ? ' rivan-section--checkout' : '')));
?>

<section class="rivan-section<?php echo esc_attr($section_mod); ?>">
	<div class="rivan-container">
		<?php while (have_posts()) : the_post(); ?>
			<article <?php post_class($hide_title ? 'rivan-page rivan-page--commerce' : 'rivan-page'); ?>>
				<?php if (!$hide_title) : ?>
					<h1 class="rivan-page__title"><?php the_title(); ?></h1>
				<?php endif; ?>
				<div class="rivan-content"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	</div>
</section>

<?php
get_footer();
