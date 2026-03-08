<?php
/**
 * Demo admin notice showing JSON theme metadata resolved by WordPress.
 */
add_action(
	'admin_notices',
	function () {
		$theme = wp_get_theme();

		$header_keys = [
			'Name',
			'ThemeURI',
			'Description',
			'Author',
			'AuthorURI',
			'Version',
			'Template',
			'Status',
			'Tags',
			'TextDomain',
			'DomainPath',
			'RequiresWP',
			'RequiresPHP',
			'UpdateURI',
		];

		$theme_data = [];
		foreach ( $header_keys as $header_key ) {
			$theme_data[ $header_key ] = $theme->get( $header_key );
		}

		echo '<div class="notice notice-info"><p><strong>JSON Demo Theme Metadata</strong></p>';
		echo '<pre>' . esc_html( wp_json_encode( $theme_data, JSON_PRETTY_PRINT ) ) . '</pre>';
		echo '</div>';
	}
);
