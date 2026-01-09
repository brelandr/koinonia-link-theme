<?php
namespace HelloTheme\Modules\AdminHome\Components;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

use Elementor\WPNotificationsPackage\V120\Notifications as Notifications_SDK;

class Notificator {
	private ?Notifications_SDK $notificator = null;

	public function get_notifications_by_conditions( $force_request = false ) {
		if ( $this->notificator ) {
			return $this->notificator->get_notifications_by_conditions( $force_request );
		}
		return null;
	}

	public function __construct() {
		$vendor_autoload = HELLO_THEME_PATH . '/vendor/autoload.php';
		
		if ( ! class_exists( 'Elementor\WPNotificationsPackage\V120\Notifications' ) && file_exists( $vendor_autoload ) ) {
			require_once $vendor_autoload;
		}

		// Only initialize if the class exists after attempting to load
		if ( class_exists( 'Elementor\WPNotificationsPackage\V120\Notifications' ) ) {
			$this->notificator = new Notifications_SDK( [
				'app_name' => 'kingdom-connect-theme',
				'app_version' => HELLO_ELEMENTOR_VERSION,
				'short_app_name' => 'kingdom-connect-theme',
				'app_data' => [
					'theme_name' => 'kingdom-connect-theme',
				],
			] );
		}
	}
}
