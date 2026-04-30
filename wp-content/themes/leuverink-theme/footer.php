	</main>
	<footer>
		<div class="container">
			<?php
				$home_id = get_option('page_on_front');

				$footer_text = get_field('footer_tekst', $home_id);
				$footer_telefoon = get_field('topbar_telefoon', $home_id);
				$footer_email = get_field('topbar_email', $home_id);
			?>
			<div class="title-footer">
				<h2>Contact</h2>
			</div>
			<div class="top-footer" uk-grid>
				<div class="intro-footer  uk-width-1-3@m" > 
					<p><?php echo esc_html($footer_text ?: 'Neem gerust contact met mij op voor meer informatie over mijn diensten.'); ?></p>
                </div>
				<div class="footer-contact  uk-width-1-3@m">
					<?php if ($footer_telefoon) : ?>
						<div class="phone-footer">
							<a href="tel:<?php echo esc_attr(str_replace(' ', '', $footer_telefoon)); ?>" style="color: inherit; text-decoration: none; display: flex; align-items: center;">
								<svg class="footer-phone-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="22" viewBox="0 0 16 22" fill="none">
									<rect x="0.833252" y="0.833374" width="14" height="20" rx="1.66667" stroke="black" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
									<rect x="6.83325" y="15.8334" width="2" height="2" rx="1" fill="black"/>
								</svg>
								<?php echo esc_html($footer_telefoon); ?>
							</a>
						</div>
					<?php endif; ?>
					<?php if ($footer_email) : ?>
						<div class="email-footer">
							<a href="mailto:<?php echo antispambot($footer_email); ?>" style="color: inherit; text-decoration: none; display: flex; align-items: center;">
								<svg class="footer-email-icon" width="32" height="32" viewBox="0 0 20 20" aria-hidden="true"><polyline fill="none" stroke="#000" points="1.4,6.5 10,11 18.6,6.5"></polyline><path d="M 1,4 1,16 19,16 19,4 1,4 Z M 18,15 2,15 2,5 18,5 18,15 Z"></path></svg>
								<?php echo esc_html($footer_email); ?>
							</a>
						</div>
					<?php endif; ?>
				</div>
				<div class="kvk-footer uk-width-1-3@m">
					<p><strong>KVK:</strong> 77751353</p>
					<p><strong>Klachtenportaal ID:</strong> 12544</p>
					<p><strong>KIWA Registratienummer:</strong>  18699</p>
				</div>
				
			</div>

			<div class="footer-logos">
				<img class="kpz-logo" src="<?php echo get_template_directory_uri(); ?>/assets/img/logo-kpz.png" alt="KPZ Logo">
				<img class="keurmerk-logo" src="<?php echo get_template_directory_uri(); ?>/assets/img/keurmerk-niveau-4-34.png" alt="Keurmerk Logo">
			</div>

			<div class="bottom-footer">
				<div class="bottom-footer-left">
					<p class="privacy-policy">
						<a href="<?php echo esc_url(get_permalink(get_page_by_path('privacy-policy'))); ?>">Privacybeleid</a>
					</p>
					<p class="terms-of-service">
						<a href="http://roblocal.local/wp-content/uploads/2026/04/Leuverink-Ambulante-Hulpverlening-Algemene-Voorwaarden-.pdf" target="_blank">Algemene Voorwaarden</a>
					</p>
				</div>
				<div class="bottom-footer-right">
					<p class="copyright">&copy; <?php echo date('Y'); ?> Leuverink Ambulante Hulpverlening</p>
				</div>
			</div>
		</div>
	</footer>
	<?php wp_footer(); ?>
	<?php get_template_part('includes/sticky-whatsapp'); ?>
</body>
</html>
