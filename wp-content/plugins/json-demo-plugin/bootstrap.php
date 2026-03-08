<?php
// Main plugin file designated by plugin.json "mainFile".

add_action(
	'admin_notices',
	function () {
		$plugin_data = get_plugin_data( __FILE__, false, false );

		echo '<div class="notice notice-success"><p><strong>JSON Demo Plugin Metadata</strong></p>';
		echo '<pre>' . esc_html( wp_json_encode( $plugin_data, JSON_PRETTY_PRINT ) ) . '</pre>';
		echo '</div>';
	}
);
