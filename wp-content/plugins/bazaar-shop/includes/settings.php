<?php
/**
 * تنظیمات فروشگاه
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_init', function () {
	register_setting( 'bshop_settings_group', 'bshop_settings', array( 'sanitize_callback' => 'bshop_sanitize_settings' ) );
} );

function bshop_sanitize_settings( $input ) {
	$defaults = bshop_default_settings_array();
	$out      = array();
	foreach ( $defaults as $key => $default ) {
		$value = $input[ $key ] ?? '';
		if ( in_array( $key, array( 'shipping_cost', 'free_shipping_min', 'tax_rate', 'low_stock', 'tax_enabled', 'cod_enabled', 'bank_enabled', 'online_enabled' ), true ) ) {
			if ( in_array( $key, array( 'tax_enabled', 'cod_enabled', 'bank_enabled', 'online_enabled' ), true ) ) {
				$out[ $key ] = ! empty( $value ) ? 1 : 0;
			} else {
				$out[ $key ] = (float) $value;
			}
		} else {
			$out[ $key ] = sanitize_text_field( $value );
		}
	}
	return $out;
}

function bshop_settings_page() {
	$s = wp_parse_args( (array) get_option( 'bshop_settings', array() ), bshop_default_settings_array() );
	?>
	<div class="wrap bshop-admin">
		<h1>تنظیمات فروشگاه</h1>
		<?php settings_errors(); ?>
		<form method="post" action="options.php">
			<?php settings_fields( 'bshop_settings_group' ); ?>

			<div class="bshop-panel">
				<h2>عمومی</h2>
				<table class="form-table">
					<tr>
						<th><label for="currency">واحد پول</label></th>
						<td><input type="text" id="currency" name="bshop_settings[currency]" value="<?php echo esc_attr( $s['currency'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="store_phone">تلفن فروشگاه</label></th>
						<td><input type="text" id="store_phone" name="bshop_settings[store_phone]" value="<?php echo esc_attr( $s['store_phone'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="store_email">ایمیل</label></th>
						<td><input type="email" id="store_email" name="bshop_settings[store_email]" value="<?php echo esc_attr( $s['store_email'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="store_address">نشانی</label></th>
						<td><textarea id="store_address" name="bshop_settings[store_address]" rows="2" class="large-text"><?php echo esc_textarea( $s['store_address'] ); ?></textarea></td>
					</tr>
					<tr>
						<th><label for="store_hours">ساعات کاری</label></th>
						<td><input type="text" id="store_hours" name="bshop_settings[store_hours]" value="<?php echo esc_attr( $s['store_hours'] ); ?>" class="regular-text"></td>
					</tr>
				</table>
			</div>

			<div class="bshop-panel">
				<h2>ارسال و مالیات</h2>
				<table class="form-table">
					<tr>
						<th><label for="shipping_cost">هزینه ارسال</label></th>
						<td><input type="number" id="shipping_cost" name="bshop_settings[shipping_cost]" value="<?php echo esc_attr( $s['shipping_cost'] ); ?>" class="regular-text"> <span class="description"><?php echo esc_html( $s['currency'] ); ?></span></td>
					</tr>
					<tr>
						<th><label for="free_shipping_min">آستانه ارسال رایگان</label></th>
						<td><input type="number" id="free_shipping_min" name="bshop_settings[free_shipping_min]" value="<?php echo esc_attr( $s['free_shipping_min'] ); ?>" class="regular-text"> <span class="description">سفارش‌های بالاتر از این مبلغ ارسال رایگان دارند (۰ = غیرفعال)</span></td>
					</tr>
					<tr>
						<th><label for="tax_enabled">مالیات بر ارزش افزوده</label></th>
						<td><label><input type="checkbox" id="tax_enabled" name="bshop_settings[tax_enabled]" value="1" <?php checked( $s['tax_enabled'], 1 ); ?>> فعال</label></td>
					</tr>
					<tr>
						<th><label for="tax_rate">درصد مالیات</label></th>
						<td><input type="number" step="0.1" id="tax_rate" name="bshop_settings[tax_rate]" value="<?php echo esc_attr( $s['tax_rate'] ); ?>" class="small-text"> ٪</td>
					</tr>
					<tr>
						<th><label for="low_stock">آستانه هشدار موجودی</label></th>
						<td><input type="number" id="low_stock" name="bshop_settings[low_stock]" value="<?php echo esc_attr( $s['low_stock'] ); ?>" class="small-text"> عدد</td>
					</tr>
				</table>
			</div>

			<div class="bshop-panel">
				<h2>روش‌های پرداخت</h2>
				<table class="form-table">
					<tr>
						<th>پرداخت در محل</th>
						<td><label><input type="checkbox" name="bshop_settings[cod_enabled]" value="1" <?php checked( $s['cod_enabled'], 1 ); ?>> فعال</label></td>
					</tr>
					<tr>
						<th>کارت به کارت</th>
						<td><label><input type="checkbox" name="bshop_settings[bank_enabled]" value="1" <?php checked( $s['bank_enabled'], 1 ); ?>> فعال</label></td>
					</tr>
					<tr>
						<th><label for="bank_card">شماره کارت</label></th>
						<td><input type="text" id="bank_card" name="bshop_settings[bank_card]" value="<?php echo esc_attr( $s['bank_card'] ); ?>" class="regular-text" dir="ltr"></td>
					</tr>
					<tr>
						<th><label for="bank_owner">صاحب حساب</label></th>
						<td><input type="text" id="bank_owner" name="bshop_settings[bank_owner]" value="<?php echo esc_attr( $s['bank_owner'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th>پرداخت آنلاین</th>
						<td>
							<label><input type="checkbox" name="bshop_settings[online_enabled]" value="1" <?php checked( $s['online_enabled'], 1 ); ?>> فعال</label>
							<p class="description">در این نمونه، درگاه آنلاین به صورت شبیه‌سازی‌شده عمل می‌کند تا جریان کامل خرید قابل تست باشد.</p>
						</td>
					</tr>
				</table>
			</div>

			<div class="bshop-panel">
				<h2>شبکه‌های اجتماعی</h2>
				<table class="form-table">
					<tr><th>اینستاگرام</th><td><input type="url" name="bshop_settings[instagram]" value="<?php echo esc_attr( $s['instagram'] ); ?>" class="regular-text" dir="ltr"></td></tr>
					<tr><th>تلگرام</th><td><input type="url" name="bshop_settings[telegram]" value="<?php echo esc_attr( $s['telegram'] ); ?>" class="regular-text" dir="ltr"></td></tr>
					<tr><th>واتساپ</th><td><input type="url" name="bshop_settings[whatsapp]" value="<?php echo esc_attr( $s['whatsapp'] ); ?>" class="regular-text" dir="ltr"></td></tr>
				</table>
			</div>

			<?php submit_button( 'ذخیره تنظیمات' ); ?>
		</form>
	</div>
	<?php
}
