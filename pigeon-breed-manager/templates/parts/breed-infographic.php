<?php
/**
 * Part: breed-infographic.php
 * Displays visual score progress bars / infographic scoring.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$p_id = isset( $post_id ) ? $post_id : get_the_ID();

$scores = array(
	array(
		'label' => __( 'زیبایی ظاهری و پرها', 'pigeon-breed-manager' ),
		'val'   => get_post_meta( $p_id, 'pbm_score_beauty', true ),
		'color' => '#e74c3c',
	),
	array(
		'label' => __( 'توانایی و ارتفاع پرواز', 'pigeon-breed-manager' ),
		'val'   => get_post_meta( $p_id, 'pbm_score_flight', true ),
		'color' => '#3498db',
	),
	array(
		'label' => __( 'مقاومت بدنی و سازگاری', 'pigeon-breed-manager' ),
		'val'   => get_post_meta( $p_id, 'pbm_score_strength', true ),
		'color' => '#2ecc71',
	),
	array(
		'label' => __( 'تکثیرپذیری و تخم‌گذاری', 'pigeon-breed-manager' ),
		'val'   => get_post_meta( $p_id, 'pbm_score_breeding', true ),
		'color' => '#9b59b6',
	),
	array(
		'label' => __( 'ارزش اقتصادی و بازاریابی', 'pigeon-breed-manager' ),
		'val'   => get_post_meta( $p_id, 'pbm_score_economic', true ),
		'color' => '#f1c40f',
	),
);

$info_img_id = get_post_meta( $p_id, 'pbm_infographic_image', true );
$info_img_url = $info_img_id ? wp_get_attachment_url( $info_img_id ) : '';
?>

<div class="pbm-infographic-container" style="display: grid; grid-template-columns: 1fr; gap: 20px;">

	<?php if ( $info_img_url ) : ?>
		<div class="pbm-infographic-image-wrap" style="text-align: center; margin-bottom: 15px;">
			<img src="<?php echo esc_url( $info_img_url ); ?>" alt="<?php _e( 'تصویر اینفوگرافی نژاد', 'pigeon-breed-manager' ); ?>" style="max-width: 100%; height: auto; border-radius: 6px; box-shadow: 0 4px 8px rgba(0,0,0,0.05);" />
		</div>
	<?php endif; ?>

	<div class="pbm-scores-bars">
		<?php foreach ( $scores as $score ) :
			$val = intval( $score['val'] );
			if ( ! $val ) {
				$val = 5; // Default fallback score
			}
			$pct = $val * 10;
			?>
			<div class="pbm-score-bar-item" style="margin-bottom: 15px;">
				<div class="pbm-score-bar-info" style="display: flex; justify-content: space-between; font-size: 13px; font-weight: bold; margin-bottom: 5px;">
					<span><?php echo esc_html( $score['label'] ); ?></span>
					<span><?php echo esc_html( $val ); ?> / ۱۰</span>
				</div>
				<div class="pbm-bar-track" style="background: #eceff1; height: 12px; border-radius: 6px; overflow: hidden; position: relative;">
					<div class="pbm-bar-fill" style="background: <?php echo esc_attr( $score['color'] ); ?>; width: <?php echo esc_attr( $pct ); ?>%; height: 100%; border-radius: 6px; transition: width 1s ease-in-out;"></div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

</div>
