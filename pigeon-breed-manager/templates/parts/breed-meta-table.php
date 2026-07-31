<?php
/**
 * Part: breed-meta-table.php
 * Renders structured metadata lists / specs tables based on the group.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$p_id  = isset( $post_id ) ? $post_id : get_the_ID();
$group = isset( $group ) ? $group : 'physical';

$fields = array();

if ( $group === 'physical' ) {
	$fields = array(
		'pbm_body_size'       => __( 'اندازه بدن', 'pigeon-breed-manager' ),
		'pbm_body_weight'     => __( 'وزن تقریبی', 'pigeon-breed-manager' ),
		'pbm_head_shape'      => __( 'فرم سر', 'pigeon-breed-manager' ),
		'pbm_beak_shape'      => __( 'فرم منقار', 'pigeon-breed-manager' ),
		'pbm_eye_shape'       => __( 'فرم چشم', 'pigeon-breed-manager' ),
		'pbm_eye_color'       => __( 'رنگ چشم', 'pigeon-breed-manager' ),
		'pbm_leg_shape'       => __( 'فرم پا', 'pigeon-breed-manager' ),
		'pbm_leg_feathered'   => __( 'وجود پر در پا', 'pigeon-breed-manager' ),
		'pbm_common_colors'   => __( 'رنگ‌بندی رایج', 'pigeon-breed-manager' ),
		'pbm_feather_pattern' => __( 'الگوی پرها', 'pigeon-breed-manager' ),
		'pbm_key_physical'    => __( 'ویژگی‌های ظاهری شاخص', 'pigeon-breed-manager' ),
	);
} elseif ( $group === 'behavioral' ) {
	$fields = array(
		'pbm_calmness'           => __( 'میزان آرام بودن', 'pigeon-breed-manager' ),
		'pbm_intelligence'       => __( 'میزان هوش و ذکاوت', 'pigeon-breed-manager' ),
		'pbm_sociability'        => __( 'میزان اجتماعی بودن', 'pigeon-breed-manager' ),
		'pbm_env_dependency'     => __( 'میزان وابستگی به محیط', 'pigeon-breed-manager' ),
		'pbm_flight_ability'     => __( 'توانایی پرواز', 'pigeon-breed-manager' ),
		'pbm_flight_endurance'   => __( 'استقامت پرواز کبوتر', 'pigeon-breed-manager' ),
		'pbm_user_level'         => __( 'مناسب برای سطح پرورش دهنده', 'pigeon-breed-manager' ),
		'pbm_mating_behavior'    => __( 'رفتار جفت‌گیری', 'pigeon-breed-manager' ),
		'pbm_parenting_behavior' => __( 'رفتار والدینی', 'pigeon-breed-manager' ),
	);
} elseif ( $group === 'care' ) {
	$fields = array(
		'pbm_care_difficulty'  => __( 'سطح سختی نگهداری', 'pigeon-breed-manager' ),
		'pbm_suitable_climate' => __( 'شرایط آب‌وهوایی مناسب', 'pigeon-breed-manager' ),
		'pbm_nutrition_needs'  => __( 'نیازهای تغذیه‌ای', 'pigeon-breed-manager' ),
		'pbm_cage_conditions'  => __( 'شرایط مناسب قفس یا گنجه', 'pigeon-breed-manager' ),
		'pbm_sensitivities'    => __( 'حساسیت‌های رایج نژاد', 'pigeon-breed-manager' ),
		'pbm_common_diseases'  => __( 'بیماری‌های مستعد', 'pigeon-breed-manager' ),
		'pbm_hygiene_tips'     => __( 'نکات بهداشتی پرورش', 'pigeon-breed-manager' ),
	);
}
?>

<table class="pbm-meta-specs-table" style="width: 100%; border-collapse: collapse; font-size: 14px; margin: 15px 0;">
	<tbody>
		<?php foreach ( $fields as $key => $label ) :
			$val = get_post_meta( $p_id, $key, true );
			if ( $val ) :
				// Format specific fields for friendly presentation
				if ( $key === 'pbm_leg_feathered' ) {
					$val = ( $val === 'yes' ) ? __( 'بله (پردار)', 'pigeon-breed-manager' ) : __( 'خیر (بدون پر)', 'pigeon-breed-manager' );
				} elseif ( $key === 'pbm_user_level' ) {
					if ( $val === 'beginner' ) { $val = __( 'مبتدی و تازه‌کار', 'pigeon-breed-manager' ); }
					elseif ( $val === 'professional' ) { $val = __( 'فقط حرفه‌ای‌ها', 'pigeon-breed-manager' ); }
					else { $val = __( 'هم برای مبتدی‌ها و هم حرفه‌ای‌ها', 'pigeon-breed-manager' ); }
				} elseif ( $key === 'pbm_care_difficulty' ) {
					if ( $val === 'easy' ) { $val = __( 'آسان', 'pigeon-breed-manager' ); }
					elseif ( $val === 'medium' ) { $val = __( 'متوسط', 'pigeon-breed-manager' ); }
					else { $val = __( 'دشوار / نیاز به مراقبت مداوم', 'pigeon-breed-manager' ); }
				}
				?>
				<tr style="border-bottom: 1px solid #f0f0f0;">
					<td style="padding: 10px; font-weight: bold; width: 30%; background: #fafafa; color: #333; border-left: 1px solid #eee;"><?php echo esc_html( $label ); ?></td>
					<td style="padding: 10px; color: #555;"><?php echo nl2br( esc_html( $val ) ); ?></td>
				</tr>
			<?php endif; ?>
		<?php endforeach; ?>
	</tbody>
</table>
