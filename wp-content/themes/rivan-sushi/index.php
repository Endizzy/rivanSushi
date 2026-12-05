<?php
/**
 * Fallback index.
 *
 * @package RivanSushi
 */

declare(strict_types=1);

get_header();
?>

<section class="rivan-section">
	<div class="rivan-container">
		<?php if (have_posts()) : ?>
			<?php while (have_posts()) : the_post(); ?>
				<article <?php post_class('rivan-page'); ?>>
					<h1><?php the_title(); ?></h1>
					<div class="rivan-content"><?php the_content(); ?></div>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<p><?php echo esc_html(\Rivan\I18n\t('empty_cart')); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
