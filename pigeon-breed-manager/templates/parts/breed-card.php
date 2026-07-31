<?php
/**
 * Part: breed-card.php
 * Displays a clean card for a single pigeon breed.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$p_id = isset( $post_id ) ? $post_id : get_the_ID();

$fa_name      = get_post_meta( $p_id, 'pbm_fa_name', true );
$en_name      = get_post_meta( $p_id, 'pbm_en_name', true );
$rarity       = get_post_meta( $p_id, 'pbm_rarity', true );
$main_use     = get_post_meta( $p_id, 'pbm_main_use', true );
$breed_color  = get_post_meta( $p_id, 'pbm_breed_color', true );
$score_beauty = get_post_meta( $p_id, 'pbm_score_beauty', true );

if ( ! $breed_color ) {
	$breed_color = '#0073aa';
}

$excerpt = get_the_excerpt( $p_id );
if ( ! $excerpt ) {
	$excerpt = wp_trim_words( get_post_field( 'post_content', $p_id ), 15 );
}

$types   = get_the_terms( $p_id, 'breed_type' );
$origins = get_the_terms( $p_id, 'breed_origin' );
?>

<div class="pbm-breed-card" style="border-top: 4px solid <?php echo esc_attr( $breed_color ); ?>;">
	<div class="pbm-card-image-wrapper">
		<?php if ( has_post_thumbnail( $p_id ) ) : ?>
			<a href="<?php echo esc_url( get_permalink( $p_id ) ); ?>">
				<?php echo get_the_post_thumbnail( $p_id, 'medium_large' ); ?>
			</a>
		<?php else : ?>
			<div class="pbm-card-no-image" style="background:#f1f1f1; height:180px; display:flex; align-items:center; justify-content:center; color:#999;">
				<i class="dashicons dashicons-format-image" style="font-size:40px; width:40px; height:40px;"></i>
			</div>
		<?php endif; ?>

		<?php if ( $rarity ) : ?>
			<span class="pbm-card-rarity-badge <?php echo esc_attr( $rarity ); ?>">
				<?php
				if ( $rarity === 'common' ) { _e( 'رایج', 'pigeon-breed-manager' ); }
				elseif ( $rarity === 'semi-rare' ) { _e( 'نیمه‌کمیاب', 'pigeon-breed-manager' ); }
				elseif ( $rarity === 'rare' ) { _e( 'کمیاب', 'pigeon-breed-manager' ); }
				elseif ( $rarity === 'very-rare' ) { _e( 'بسیار کمیاب', 'pigeon-breed-manager' ); }
				?>
			</span>
		<?php endif; ?>
	</div>

	<div class="pbm-card-content">
		<h3 class="pbm-card-title">
			<a href="<?php echo esc_url( get_permalink( $p_id ) ); ?>"><?php echo esc_html( get_the_title( $p_id ) ); ?></a>
		</h3>

		<?php if ( $fa_name || $en_name ) : ?>
			<div class="pbm-card-subtitles" style="font-size:12px; color:#777; margin-bottom:10px;">
				<?php echo esc_html( $fa_name ); ?> <?php echo $en_name ? '(' . esc_html( $en_name ) . ')' : ''; ?>
			</div>
		<?php endif; ?>

		<div class="pbm-card-taxonomies-badges" style="margin-bottom: 12px;">
			<?php if ( $types && ! is_wp_error( $types ) ) : ?>
				<span class="pbm-card-badge-type" style="background: <?php echo esc_attr( $breed_color ); ?>15; color: <?php echo esc_attr( $breed_color ); ?>;">
					<?php echo esc_html( $types[0]->name ); ?>
				</span>
			<?php endif; ?>

			<?php if ( $origins && ! is_wp_error( $origins ) ) : ?>
				<span class="pbm-card-badge-origin" style="background: #e8f8f5; color: #1abc9c;">
					<?php echo esc_html( $origins[0]->name ); ?>
				</span>
			<?php endif; ?>
		</div>

		<p class="pbm-card-excerpt" style="font-size:13px; line-height:1.6; color:#555;">
			<?php echo esc_html( $excerpt ); ?>
		</p>

		<?php if ( $score_beauty ) : ?>
			<div class="pbm-card-rating" style="display:flex; align-items:center; gap:5px; font-size:12px; margin-top:10px; color:#e67e22; font-weight:bold;">
				<span><?php _e( 'امتیاز زیبایی:', 'pigeon-breed-manager' ); ?></span>
				<div class="pbm-card-stars" style="background: #f1f1f1; height: 8px; width: 60px; border-radius: 4px; overflow:hidden; position:relative;">
					<div class="pbm-card-stars-filled" style="background:#e67e22; height:100%; width:<?php echo ( intval( $score_beauty ) * 10 ); ?>%;"></div>
				</div>
				<span><?php echo esc_html( $score_beauty ); ?>/۱۰</span>
			</div>
		<?php endif; ?>
	</div>

	<div class="pbm-card-footer" style="padding: 12px 15px; border-top: 1px solid #f0f0f0; background: #fafafa; display: flex; justify-content: space-between; align-items: center; font-size: 13px;">
		<span>
			<i class="dashicons dashicons-hammer" style="font-size: 16px; vertical-align: middle; color:#777;"></i>
			<?php
			$use_val = get_post_meta( $p_id, 'pbm_main_use', true );
			if ( $use_val === 'ornamental' ) { _e( 'زینتی', 'pigeon-breed-manager' ); }
			elseif ( $use_val === 'flying' ) { _e( 'پروازی', 'pigeon-breed-manager' ); }
			elseif ( $use_val === 'racing' ) { _e( 'مسابقه‌ای', 'pigeon-breed-manager' ); }
			elseif ( $use_val === 'meat' ) { _e( 'گوشتی', 'pigeon-breed-manager' ); }
			elseif ( $use_val === 'show' ) { _e( 'نمایشی', 'pigeon-breed-manager' ); }
			elseif ( $use_val === 'hybrid' ) { _e( 'ترکیبی', 'pigeon-breed-manager' ); }
			else { _e( 'نامشخص', 'pigeon-breed-manager' ); }
			?>
		</span>
		<a href="<?php echo esc_url( get_permalink( $p_id ) ); ?>" class="pbm-card-more-btn" style="color: <?php echo esc_attr( $breed_color ); ?>; font-weight: bold; text-decoration: none;"><?php _e( 'جزئیات بیشتر &larr;', 'pigeon-breed-manager' ); ?></a>
	</div>
</div>
