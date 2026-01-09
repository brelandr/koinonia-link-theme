<?php

namespace HelloTheme\Modules\AdminHome\Rest;

use HelloTheme\Includes\Utils;
use WP_REST_Server;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Promotions extends Rest_Base {

	public function get_promotions() {
		$action_links_data = [];

		if ( ! defined( 'ELEMENTOR_PRO_VERSION' ) && Utils::is_elementor_active() ) {
			$action_links_data[] = [
				'type' => 'go-pro',
				'image' => HELLO_THEME_IMAGES_URL . 'go-pro.svg',
				'url' => 'https://go.elementor.com/hello-upgrade-epro/',
				'alt' => __( 'Elementor Pro', 'kingdom-connect-theme' ),
				'title' => __( 'Bring your vision to life', 'kingdom-connect-theme' ),
				'messages' => [
					__( 'Get complete design flexibility for your website with Elementor Pro’s advanced tools and premium features.', 'kingdom-connect-theme' ),
				],
				'button' => __( 'Upgrade Now', 'kingdom-connect-theme' ),
				'upgrade' => true,
				'features' => [
					__( 'Popup Builder', 'kingdom-connect-theme' ),
					__( 'Custom Code & CSS', 'kingdom-connect-theme' ),
					__( 'E-commerce Features', 'kingdom-connect-theme' ),
					__( 'Collaborative Notes', 'kingdom-connect-theme' ),
					__( 'Form Submission', 'kingdom-connect-theme' ),
					__( 'Form Integrations', 'kingdom-connect-theme' ),
					__( 'Customs Attribute', 'kingdom-connect-theme' ),
					__( 'Role Manager', 'kingdom-connect-theme' ),
				],
			];
		}

		if (
			! defined( 'ELEMENTOR_IMAGE_OPTIMIZER_VERSION' ) &&
			! defined( 'IMAGE_OPTIMIZATION_VERSION' )
		) {
			$action_links_data[] = [
				'type' => 'go-image-optimizer',
				'image' => HELLO_THEME_IMAGES_URL . 'image-optimizer.svg',
				'url' => Utils::get_plugin_install_url( 'image-optimization' ),
				'alt' => __( 'Elementor Image Optimizer', 'kingdom-connect-theme' ),
				'title' => '',
				'messages' => [
					__( 'Optimize Images.', 'kingdom-connect-theme' ),
					__( 'Reduce Size.', 'kingdom-connect-theme' ),
					__( 'Improve Speed.', 'kingdom-connect-theme' ),
					__( 'Try Image Optimizer for free', 'kingdom-connect-theme' ),
				],
				'button' => __( 'Install', 'kingdom-connect-theme' ),
				'width' => 72,
				'height' => 'auto',
				'target' => '_self',
				'backgroundImage' => HELLO_THEME_IMAGES_URL . 'image-optimization-bg.svg',
			];
		}

		if ( ! defined( 'SEND_VERSION' ) ) {
			$action_links_data[] = [
				'type' => 'go-send',
				'image' => HELLO_THEME_IMAGES_URL . 'send-logo.gif',
				'backgroundColor' => '#EFEFFF',
				'url' => Utils::get_plugin_install_url( 'send-app' ),
				'alt' => __( 'Send', 'kingdom-connect-theme' ),
				'title' => '',
				'target' => '_self',
				'messages' => [
					__( 'Connect any website to automated Email & SMS workflows in a click with Send.', 'kingdom-connect-theme' ),
				],
				'button' => __( 'Install', 'kingdom-connect-theme' ),
				'buttonBgColor' => '#524CFF',
				'width' => 72,
				'height' => 'auto',
			];
		} elseif (
			! defined( 'ELEMENTOR_AI_VERSION' ) &&
			Utils::is_elementor_installed()
		) {
			$action_links_data[] = [
				'type' => 'go-ai',
				'image' => HELLO_THEME_IMAGES_URL . 'ai.png',
				'url' => 'https://go.elementor.com/hello-site-planner',
				'alt' => __( 'Elementor AI', 'kingdom-connect-theme' ),
				'title' => __( 'Elementor AI', 'kingdom-connect-theme' ),
				'messages' => [
					__( 'Boost creativity with Elementor AI. Craft & enhance copy, create custom CSS & Code, and generate images to elevate your website.', 'kingdom-connect-theme' ),
				],
				'button' => __( 'Let\'s Go', 'kingdom-connect-theme' ),
			];
		}

		return rest_ensure_response( [ 'links' => $action_links_data ] );
	}

	public function register_routes() {
		register_rest_route(
			self::ROUTE_NAMESPACE,
			'/promotions',
			[
				'methods' => WP_REST_Server::READABLE,
				'callback' => [ $this, 'get_promotions' ],
				'permission_callback' => [ $this, 'permission_callback' ],
			]
		);
	}
}
