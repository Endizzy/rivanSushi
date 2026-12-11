<?php
/**
 * Product quick-view modal markup.
 *
 * @package RivanSushi
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

use function Rivan\I18n\t;
?>

<div id="rivan-product-modal" class="rivan-modal" aria-hidden="true">
	<div class="rivan-modal__dialog" data-modal-dialog role="dialog" aria-modal="true" aria-labelledby="rivan-modal-title">
		<button type="button" class="rivan-modal__close" data-modal-close aria-label="<?php echo esc_attr(t('close')); ?>">
			<span aria-hidden="true">×</span>
		</button>

		<div class="rivan-modal__media-wrap">
			<span class="rivan-badge rivan-badge--sale rivan-badge--single" data-modal-badge hidden></span>
			<figure class="rivan-modal__media" data-modal-media></figure>
			<p class="rivan-modal__includes" data-modal-includes hidden></p>
			<p class="rivan-modal__note" data-modal-note></p>
		</div>

		<div class="rivan-modal__body">
			<h2 id="rivan-modal-title" class="rivan-modal__title" data-modal-title></h2>
			<p class="rivan-modal__short" data-modal-short hidden></p>

			<div class="rivan-modal__composition" data-modal-composition hidden>
				<p class="rivan-modal__label" data-modal-composition-label><?php echo esc_html(t('product_composition')); ?></p>
				<ul class="rivan-modal__chips" data-modal-composition-list></ul>
			</div>

			<div class="rivan-modal__portions" data-modal-portions hidden>
				<p class="rivan-modal__label" data-modal-portions-label><?php echo esc_html(t('product_choose_portion')); ?></p>
				<div class="rivan-modal__portion-list" data-modal-portions-list></div>
			</div>

			<div class="rivan-modal__buy">
				<div class="rivan-modal__price" data-modal-price></div>
				<div class="rivan-modal__actions">
					<div class="quantity rivan-qty rivan-modal__qty" data-modal-qty-wrap>
						<span class="screen-reader-text"><?php echo esc_html(t('quantity')); ?></span>
						<button type="button" class="rivan-qty__btn" data-rivan-qty-minus aria-label="−">−</button>
						<input type="number" class="qty" min="1" value="1" inputmode="numeric" data-modal-qty />
						<button type="button" class="rivan-qty__btn" data-rivan-qty-plus aria-label="+">+</button>
					</div>
					<button type="button" class="rivan-btn rivan-btn--primary rivan-modal__add" data-modal-add>
						<?php echo esc_html(t('add_to_cart')); ?>
					</button>
				</div>
			</div>

			<p class="rivan-modal__status" data-modal-status hidden></p>
		</div>
	</div>
</div>
