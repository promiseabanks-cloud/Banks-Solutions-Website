<?php
/**
 * InvoiceNaija opening: a naira invoice on paper. The dot lands on it as the Paid stamp, and the
 * receipt slides out from behind. Visitors can change a quantity and the whole invoice follows.
 * Example data. product.js plays it; every state is in the HTML.
 *
 * @package Banks
 */

$b_lines = array(
	array( 'Upholstered lobby armchair', 8, 185000 ),
	array( 'Mahogany side table', 8, 62000 ),
	array( 'Delivery and installation', 1, 85000 ),
);
?>
<figure class="lv lv--in" aria-label="An example: a naira invoice with VAT and bank details, marked paid, and its receipt">
	<div class="lv-paper">
		<header class="lv-paper__top">
			<div><p class="lv-paper__biz">Adunni Interiors Ltd</p><p class="lv-paper__addr">Lekki Phase 1, Lagos, RC 1748293</p></div>
			<p class="lv-paper__no">Invoice<b>INV-2026-0009</b></p>
		</header>
		<table class="lv-lines">
			<thead><tr><th scope="col">Description</th><th scope="col">Qty</th><th scope="col">Amount</th></tr></thead>
			<tbody>
				<?php foreach ( $b_lines as $b_l ) : ?>
					<tr class="lv-line" data-q="<?php echo esc_attr( $b_l[1] ); ?>" data-p="<?php echo esc_attr( $b_l[2] ); ?>"><td><?php echo esc_html( $b_l[0] ); ?></td><td><?php echo esc_html( $b_l[1] ); ?></td><td><?php echo esc_html( '₦' . number_format( $b_l[1] * $b_l[2], 2 ) ); ?></td></tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<dl class="lv-totals">
			<div><dt>Subtotal</dt><dd>₦2,061,000.00</dd></div>
			<div><dt>Discount (5%)</dt><dd>−₦103,050.00</dd></div>
			<div><dt>VAT (7.5%)</dt><dd>₦146,846.25</dd></div>
			<div class="lv-totals__sum"><dt>Total</dt><dd>₦2,104,796.25</dd></div>
		</dl>
		<p class="lv-words">Two Million, One Hundred and Four Thousand, Seven Hundred and Ninety-Six Naira, Twenty-Five Kobo Only</p>
		<p class="lv-bank"><b>Pay by transfer</b>GTBank 0234567890, narration INV-2026-0009</p>
		<span class="lv-stamp" aria-hidden="true">Paid</span>
		<span class="lv-try" aria-hidden="true" hidden>Change a quantity</span>
	</div>
	<p class="lv-rcpt"><b class="lv-rcpt__no">Receipt RCP-2026-0003</b>Emailed to your customer, with a copy to you.</p>
	<span class="lv-ball" aria-hidden="true"></span>
</figure>
