<?php
/**
 * Theme footer: site footer, floating WhatsApp button and closing tags.
 *
 * @package pmp
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pmp_hotline    = get_theme_mod( 'pmp_hotline', '1300 88 8889' );
$pmp_tel        = preg_replace( '/[^0-9+]/', '', $pmp_hotline );
$pmp_whatsapp   = get_theme_mod( 'pmp_whatsapp', '60182868889' );
$pmp_wa_display = ( '60182868889' === $pmp_whatsapp ) ? '+60 18-286 8889' : '+' . $pmp_whatsapp;
$pmp_wa_url     = pmp_wa_link( 'Hello! I would like to learn more about Perpetual Memorial Park.' );
?>

</main>

<footer class="site-footer">
  <div class="container">
    <p class="footer-word"><?php esc_html_e( 'Every legacy, remembered.', 'pmp' ); ?><span class="zh">每一份传承，代代相传</span></p>
    <div class="footer-main">
      <div class="footer-brand">
        <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Perpetual Memorial Park home', 'pmp' ); ?>">
          <img class="brand__emblem" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/favicon.ico' ); ?>" alt="" width="40" height="40">
          <span class="brand__name"><b><?php esc_html_e( 'Perpetual', 'pmp' ); ?></b><small>万富山庄 · Memorial Park</small></span>
        </a>
        <div class="footer-logo"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/perpetual.svg' ); ?>" alt="<?php esc_attr_e( 'Perpetual Memorial Park 萬富 logo', 'pmp' ); ?>" loading="lazy"></div>
        <p style="margin-top:16px"><?php esc_html_e( 'Caring for families across generations since 1994 — three serene memorial parks in Kulai, Ulu Choh and Ipoh, tended with care in perpetuity.', 'pmp' ); ?></p>
        <div class="footer-social">
          <a href="<?php echo esc_url( 'https://www.facebook.com/PerpetualMemorialParkBerhad' ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Facebook', 'pmp' ); ?>"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 21v-7h2.4l.4-3h-2.8V9.1c0-.87.24-1.46 1.49-1.46h1.4V5.03c-.28-.04-1.23-.12-2.34-.12-2.31 0-3.9 1.41-3.9 4v2.09H7.7v3h2.45v7h3.35Z"/></svg></a>
          <a href="<?php echo esc_url( 'https://www.instagram.com/perpetual.memorial.park/' ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Instagram', 'pmp' ); ?>"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1" fill="currentColor" stroke="none"/></svg></a>
          <a href="<?php echo esc_url( 'https://www.youtube.com/@perpetualmemorialpark' ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'YouTube', 'pmp' ); ?>"><svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.6 7.2a2.5 2.5 0 0 0-1.76-1.77C18.25 5 12 5 12 5s-6.25 0-7.84.43A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.76 1.77C5.75 19 12 19 12 19s6.25 0 7.84-.43a2.5 2.5 0 0 0 1.76-1.77A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8ZM10 15.2V8.8l5.2 3.2-5.2 3.2Z"/></svg></a>
          <a href="<?php echo esc_url( 'https://www.tiktok.com/@perpetual_2023' ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'TikTok', 'pmp' ); ?>"><svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.6 5.82A4.28 4.28 0 0 1 15.54 3h-3.09v12.4a2.59 2.59 0 1 1-2.59-2.59c.27 0 .53.04.78.12v-3.16a5.76 5.76 0 0 0-.78-.05 5.74 5.74 0 1 0 5.74 5.74V9.01a7.35 7.35 0 0 0 4.3 1.38V7.3a4.3 4.3 0 0 1-3.3-1.48Z"/></svg></a>
          <a href="<?php echo esc_url( 'https://www.xiaohongshu.com/user/profile/62dd64f7000000001e01ec5f' ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Xiaohongshu', 'pmp' ); ?>"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M8 10v4M8 12h3M14 10l2 4M16 10l-2 4"/></svg></a>
        </div>
      </div>

      <div>
        <h3><?php esc_html_e( 'Plan Ahead', 'pmp' ); ?></h3>
        <ul class="footer-links">
          <li><a href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php esc_html_e( 'All Products & Pricing', 'pmp' ); ?></a></li>
          <li><a href="<?php echo esc_url( home_url( '/landed-plots/' ) ); ?>"><?php esc_html_e( 'Landed Burial Plots', 'pmp' ); ?></a></li>
          <li><a href="<?php echo esc_url( home_url( '/urn-compartments/' ) ); ?>"><?php esc_html_e( 'Urn Compartments', 'pmp' ); ?></a></li>
          <li><a href="<?php echo esc_url( home_url( '/heng-ding-lou/' ) ); ?>"><?php esc_html_e( 'HDL · Heng Ding Lou', 'pmp' ); ?></a></li>
          <li><a href="<?php echo esc_url( home_url( '/promotions/' ) ); ?>"><?php esc_html_e( 'Promotions', 'pmp' ); ?></a></li>
          <li><a href="<?php echo esc_url( home_url( '/perpetual-care/' ) ); ?>"><?php esc_html_e( 'Perpetual Care', 'pmp' ); ?></a></li>
        </ul>
      </div>

      <div>
        <h3><?php esc_html_e( 'Discover', 'pmp' ); ?></h3>
        <ul class="footer-links">
          <li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About Us', 'pmp' ); ?></a></li>
          <li><a href="<?php echo esc_url( home_url( '/locations/' ) ); ?>"><?php esc_html_e( 'Our Parks', 'pmp' ); ?></a></li>
          <li><a href="<?php echo esc_url( home_url( '/traditions/' ) ); ?>"><?php esc_html_e( 'Preserving Traditions', 'pmp' ); ?></a></li>
          <li><a href="<?php echo esc_url( home_url( '/news-events/' ) ); ?>"><?php esc_html_e( 'News & Events', 'pmp' ); ?></a></li>
          <li><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>"><?php esc_html_e( 'FAQ', 'pmp' ); ?></a></li>
          <li><a href="<?php echo esc_url( home_url( '/careers/' ) ); ?>"><?php esc_html_e( 'Careers', 'pmp' ); ?></a></li>
        </ul>
      </div>

      <div>
        <h3><?php esc_html_e( 'Speak with us', 'pmp' ); ?></h3>
        <ul class="footer-contact">
          <li>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92Z"/></svg>
            <span><?php esc_html_e( 'Hotline', 'pmp' ); ?> <a href="<?php echo esc_url( 'tel:' . $pmp_tel ); ?>"><?php echo esc_html( $pmp_hotline ); ?></a><br><?php esc_html_e( 'WhatsApp', 'pmp' ); ?> <a href="<?php echo esc_url( $pmp_wa_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $pmp_wa_display ); ?></a></span>
          </li>
          <li>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
            <span><?php esc_html_e( 'Parks: Kulai · Ulu Choh · Ipoh — open 9am–5pm, every day', 'pmp' ); ?><br><?php esc_html_e( 'Head office: Petaling Jaya', 'pmp' ); ?></span>
          </li>
        </ul>
        <a class="btn btn--primary btn--small" style="margin-top:20px" href="<?php echo esc_url( $pmp_wa_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Chat with a care consultant', 'pmp' ); ?></a>
      </div>
    </div>

    <div class="footer-base">
      <span>
        <?php
        /* translators: %s: current year. */
        printf( esc_html__( '© %s Perpetual Memorial Park (548627-P). All rights reserved.', 'pmp' ), esc_html( date_i18n( 'Y' ) ) );
        ?>
      </span>
      <span><a href="<?php echo esc_url( 'https://www.perpetual.com.my/en/privacy-policy/' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Privacy Policy', 'pmp' ); ?></a> &nbsp;·&nbsp; <a href="<?php echo esc_url( 'https://www.perpetual.com.my/en/terms-of-use/' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Terms of Use', 'pmp' ); ?></a></span>
    </div>
  </div>
</footer>

<a class="float-wa" href="<?php echo esc_url( $pmp_wa_url ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Chat with a care consultant on WhatsApp', 'pmp' ); ?>">
  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07a8.2 8.2 0 0 1-2.4-1.49 9 9 0 0 1-1.66-2.07c-.17-.3-.02-.46.13-.61.14-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.5 0 1.47 1.07 2.89 1.22 3.09.15.2 2.1 3.2 5.1 4.49.71.3 1.27.49 1.7.63.72.23 1.37.2 1.88.12.58-.09 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.13-.27-.2-.57-.35Z"/><path d="M12.04 2a9.9 9.9 0 0 0-8.55 14.9L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01A9.94 9.94 0 0 0 22 11.92 9.9 9.9 0 0 0 12.04 2Zm5.82 15.74a8.25 8.25 0 0 1-5.82 2.42 8.2 8.2 0 0 1-4.19-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.23 8.23 0 1 1 12.8 1.44Z"/></svg>
  <span><?php esc_html_e( 'Chat with a care consultant', 'pmp' ); ?></span>
</a>

<?php wp_footer(); ?>
</body>
</html>
