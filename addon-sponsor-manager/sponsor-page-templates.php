<?php
// Restyle the sponsor pages and the directory in your theme: the eight templates

// {theme}/benecaster/benecaster-sponsor-manager/sponsor-tile.php: a tile with the company's initial when it has no logo.
defined( 'ABSPATH' ) || exit;
?>
<li class="benecaster-sponsor-tile my-sponsor-tile">
    <?php if ( '' !== $logo_html ) : ?>
        <span class="benecaster-sponsor-tile__logo-box"><?php echo $logo_html; ?></span>
    <?php else : ?>
        <span class="my-sponsor-tile__initial" aria-hidden="true"><?php echo esc_html( mb_substr( $sponsor['company'], 0, 1 ) ); ?></span>
    <?php endif; ?>
    <a class="benecaster-sponsor-tile__name" href="<?php echo esc_url( $sponsor['url'] ); ?>"><?php echo esc_html( $sponsor['company'] ); ?></a>
    <?php if ( $sponsor['offer_running'] ) : ?>
        <p class="benecaster-sponsor-tile__offer"><?php esc_html_e( 'Offer running', 'my-theme' ); ?></p>
    <?php endif; ?>
</li>
