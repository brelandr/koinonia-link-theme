<?php
/**
 * Demo Data Setup
 *
 * Sets up demo content when theme is activated.
 *
 * @package Koinonia_Link
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Check if demo pages actually exist
 */
function koinonia_demo_pages_exist() {
	$demo_pages = get_posts( array(
		'post_type'      => 'page',
		'post_status'    => 'any',
		'posts_per_page' => -1,
		'meta_query'     => array(
			array(
				'key'   => '_koinonia_demo_page',
				'value' => '1',
			),
		),
		'fields'         => 'ids',
	) );
	return ! empty( $demo_pages );
}

/**
 * Setup Demo Data on Theme Activation
 */
function koinonia_setup_demo_data() {
	// Always log when this function is called.
	if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
		error_log( '[KOINONIA THEME] koinonia_setup_demo_data() called. Option exists: ' . ( get_option( 'koinonia_demo_data_installed' ) ? 'yes' : 'no' ) );
	}

	// Check if demo data is marked as installed AND pages actually exist.
	if ( get_option( 'koinonia_demo_data_installed' ) && koinonia_demo_pages_exist() ) {
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			error_log( '[KOINONIA THEME] Demo data already installed, skipping.' );
		}
		return;
	}

	// If option exists but pages don't, reset the option.
	if ( get_option( 'koinonia_demo_data_installed' ) && ! koinonia_demo_pages_exist() ) {
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			error_log( '[KOINONIA THEME] Demo data marked as installed but pages missing. Resetting...' );
		}
		delete_option( 'koinonia_demo_data_installed' );
	}

	if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
		error_log( '[KOINONIA THEME] Starting demo data installation...' );
	}

	// Create comprehensive Home page content with Gutenberg blocks.
	$home_content = '<!-- wp:group {"align":"full","backgroundColor":"primary","textColor":"background","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-background-color has-primary-background-color has-text-color has-background-color has-background-color">
	<!-- wp:cover {"url":"","dimRatio":50,"overlayColor":"secondary","minHeight":600,"align":"full"} -->
	<div class="wp-block-cover alignfull has-secondary-background-color has-background-dim" style="min-height:600px">
		<div class="wp-block-cover__inner-container">
			<!-- wp:heading {"textAlign":"center","level":1,"textColor":"background","fontSize":"x-large"} -->
			<h1 class="has-text-align-center has-background-color has-text-color has-x-large-font-size">Welcome to Our Church</h1>
			<!-- /wp:heading -->
			
			<!-- wp:paragraph {"align":"center","textColor":"background","fontSize":"large"} -->
			<p class="has-text-align-center has-background-color has-text-color has-large-font-size">We are a community of believers dedicated to serving God and our community.</p>
			<!-- /wp:paragraph -->
			
			<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
			<div class="wp-block-buttons">
				<!-- wp:button {"textColor":"background","backgroundColor":"accent"} -->
				<div class="wp-block-button"><a class="wp-block-button__link has-accent-background-color has-background-color has-text-color has-background wp-element-button">Plan Your Visit</a></div>
				<!-- /wp:button -->
				
				<!-- wp:button {"textColor":"accent","backgroundColor":"background","style":{"border":{"width":"2px"}},"borderColor":"accent"} -->
				<div class="wp-block-button"><a class="wp-block-button__link has-background-color has-text-color has-accent-border-color has-border-color wp-element-button" style="border-width:2px">Watch Online</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
	</div>
	<!-- /wp:cover -->
</div>
<!-- /wp:group -->

<!-- wp:spacer {"height":"60px"} -->
<div style="height:60px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:group {"align":"wide","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide">
	<!-- wp:heading {"textAlign":"center","level":2} -->
	<h2 class="wp-block-heading has-text-align-center">Join Us This Sunday</h2>
	<!-- /wp:heading -->
	
	<!-- wp:paragraph {"align":"center"} -->
	<p class="has-text-align-center">We gather together each week to worship, learn, and grow in our faith.</p>
	<!-- /wp:paragraph -->
	
	<!-- wp:columns {"align":"wide"} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading">Sunday Worship</h3>
			<!-- /wp:heading -->
			
			<!-- wp:paragraph -->
			<p><strong>9:00 AM &amp; 11:00 AM</strong></p>
			<p>Join us for inspiring worship, powerful messages, and meaningful fellowship.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading">Children\'s Ministry</h3>
			<!-- /wp:heading -->
			
			<!-- wp:paragraph -->
			<p><strong>During Both Services</strong></p>
			<p>Age-appropriate programs designed to help kids grow in their relationship with Jesus.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading">Youth Group</h3>
			<!-- /wp:heading -->
			
			<!-- wp:paragraph -->
			<p><strong>Wednesdays at 6:30 PM</strong></p>
			<p>Teens connect with God and each other through games, worship, and relevant teaching.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

<!-- wp:spacer {"height":"60px"} -->
<div style="height:60px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:group {"align":"full","backgroundColor":"tertiary","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-tertiary-background-color has-background">
	<!-- wp:spacer {"height":"40px"} -->
	<div style="height:40px" aria-hidden="true" class="wp-block-spacer"></div>
	<!-- /wp:spacer -->
	
	<!-- wp:heading {"textAlign":"center","level":2} -->
	<h2 class="wp-block-heading has-text-align-center">Get Connected</h2>
	<!-- /wp:heading -->
	
	<!-- wp:paragraph {"align":"center"} -->
	<p class="has-text-align-center">We believe that life is better together. Find your place in our church family.</p>
	<!-- /wp:paragraph -->
	
	<!-- wp:columns {"align":"wide"} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":3,"textAlign":"center"} -->
			<h3 class="wp-block-heading has-text-align-center">Small Groups</h3>
			<!-- /wp:heading -->
			
			<!-- wp:paragraph {"align":"center"} -->
			<p class="has-text-align-center">Join a small group to build deeper relationships and grow in your faith journey.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":3,"textAlign":"center"} -->
			<h3 class="wp-block-heading has-text-align-center">Serving Opportunities</h3>
			<!-- /wp:heading -->
			
			<!-- wp:paragraph {"align":"center"} -->
			<p class="has-text-align-center">Use your gifts and talents to serve others and make a difference in our community.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":3,"textAlign":"center"} -->
			<h3 class="wp-block-heading has-text-align-center">Special Events</h3>
			<!-- /wp:heading -->
			
			<!-- wp:paragraph {"align":"center"} -->
			<p class="has-text-align-center">Connect with others through concerts, conferences, and community outreach events.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
	
	<!-- wp:spacer {"height":"40px"} -->
	<div style="height:40px" aria-hidden="true" class="wp-block-spacer"></div>
	<!-- /wp:spacer -->
</div>
<!-- /wp:group -->

<!-- wp:spacer {"height":"60px"} -->
<div style="height:60px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:group {"align":"wide","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide">
	<!-- wp:heading {"textAlign":"center","level":2} -->
	<h2 class="wp-block-heading has-text-align-center">Latest Sermons</h2>
	<!-- /wp:heading -->
	
	<!-- wp:paragraph {"align":"center"} -->
	<p class="has-text-align-center">Watch and listen to our most recent messages.</p>
	<!-- /wp:paragraph -->
	
	<!-- wp:columns {"align":"wide"} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":4} -->
			<h4 class="wp-block-heading">Living with Purpose</h4>
			<!-- /wp:heading -->
			
			<!-- wp:paragraph -->
			<p><em>Pastor John Smith</em><br>January 7, 2025</p>
			<!-- /wp:paragraph -->
			
			<!-- wp:paragraph -->
			<p>Discover how to live a life of purpose and meaning as God intended.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":4} -->
			<h4 class="wp-block-heading">Faith in Action</h4>
			<!-- /wp:heading -->
			
			<!-- wp:paragraph -->
			<p><em>Pastor John Smith</em><br>December 31, 2024</p>
			<!-- /wp:paragraph -->
			
			<!-- wp:paragraph -->
			<p>Learn how to put your faith into action and make a real difference in your community.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":4} -->
			<h4 class="wp-block-heading">The Gift of Grace</h4>
			<!-- /wp:heading -->
			
			<!-- wp:paragraph -->
			<p><em>Pastor John Smith</em><br>December 24, 2024</p>
			<!-- /wp:paragraph -->
			
			<!-- wp:paragraph -->
			<p>Understanding God\'s amazing grace and how it transforms our lives.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
	
	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button">View All Sermons</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->

<!-- wp:spacer {"height":"60px"} -->
<div style="height:60px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:group {"align":"full","backgroundColor":"primary","textColor":"background","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-background-color has-primary-background-color has-text-color has-background-color has-background-color">
	<!-- wp:spacer {"height":"40px"} -->
	<div style="height:40px" aria-hidden="true" class="wp-block-spacer"></div>
	<!-- /wp:spacer -->
	
	<!-- wp:heading {"textAlign":"center","level":2,"textColor":"background"} -->
	<h2 class="wp-block-heading has-text-align-center has-background-color has-text-color">Visit Us This Week</h2>
	<!-- /wp:heading -->
	
	<!-- wp:paragraph {"align":"center","textColor":"background"} -->
	<p class="has-text-align-center has-background-color has-text-color">We\'d love to meet you and show you around our church family.</p>
	<!-- /wp:paragraph -->
	
	<!-- wp:columns {"align":"wide"} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:paragraph {"align":"center","textColor":"background"} -->
			<p class="has-text-align-center has-background-color has-text-color"><strong>Service Times</strong></p>
			<!-- /wp:paragraph -->
			
			<!-- wp:paragraph {"align":"center","textColor":"background"} -->
			<p class="has-text-align-center has-background-color has-text-color">Sunday: 9:00 AM &amp; 11:00 AM</p>
			<!-- /wp:paragraph -->
			
			<!-- wp:paragraph {"align":"center","textColor":"background"} -->
			<p class="has-text-align-center has-background-color has-text-color">Wednesday: 6:30 PM</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:paragraph {"align":"center","textColor":"background"} -->
			<p class="has-text-align-center has-background-color has-text-color"><strong>Location</strong></p>
			<!-- /wp:paragraph -->
			
			<!-- wp:paragraph {"align":"center","textColor":"background"} -->
			<p class="has-text-align-center has-background-color has-text-color">123 Church Street</p>
			<!-- /wp:paragraph -->
			
			<!-- wp:paragraph {"align":"center","textColor":"background"} -->
			<p class="has-text-align-center has-background-color has-text-color">Your City, ST 12345</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:paragraph {"align":"center","textColor":"background"} -->
			<p class="has-text-align-center has-background-color has-text-color"><strong>Contact</strong></p>
			<!-- /wp:paragraph -->
			
			<!-- wp:paragraph {"align":"center","textColor":"background"} -->
			<p class="has-text-align-center has-background-color has-text-color">Phone: (555) 123-4567</p>
			<!-- /wp:paragraph -->
			
			<!-- wp:paragraph {"align":"center","textColor":"background"} -->
			<p class="has-text-align-center has-background-color has-text-color">Email: info@church.com</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
	
	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button {"textColor":"background","backgroundColor":"accent"} -->
		<div class="wp-block-button"><a class="wp-block-button__link has-accent-background-color has-background-color has-text-color has-background wp-element-button">Get Directions</a></div>
		<!-- /wp:button -->
		
		<!-- wp:button {"textColor":"background","backgroundColor":"accent"} -->
		<div class="wp-block-button"><a class="wp-block-button__link has-accent-background-color has-background-color has-text-color has-background wp-element-button">Contact Us</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
	
	<!-- wp:spacer {"height":"40px"} -->
	<div style="height:40px" aria-hidden="true" class="wp-block-spacer"></div>
	<!-- /wp:spacer -->
</div>
<!-- /wp:group -->';

	// Create demo pages with content.
	$pages = array(
		'Home' => array(
			'content' => $home_content,
			'template' => '',
		),
		'About Us' => array(
			'content' => '<!-- wp:heading -->
<h2 class="wp-block-heading">Our Story</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Welcome to our church! We are a community of believers who have been serving our local area for over [X] years. Our mission is to love God, love others, and serve our community with excellence.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Our Mission</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>To lead people into a growing relationship with Jesus Christ by creating environments where people are encouraged and equipped to pursue intimacy with God, community with insiders, and influence with outsiders.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Our Values</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul><!-- wp:list-item -->
<li><strong>Biblical Truth:</strong> We are committed to teaching and living out God\'s Word.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Authentic Community:</strong> We believe life is better together and encourage genuine relationships.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Practical Service:</strong> We use our gifts and talents to serve God and others.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Generous Living:</strong> We give our time, talents, and resources to further God\'s kingdom.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Our Leadership</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Our church is led by a team of dedicated pastors and staff who are passionate about helping people grow in their relationship with Jesus Christ. We believe in servant leadership and strive to lead by example.</p>
<!-- /wp:paragraph -->',
			'template' => '',
		),
		'Sermons' => array(
			'content' => '<!-- wp:heading -->
<h2 class="wp-block-heading">Recent Sermons</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Watch and listen to our latest sermons and teachings. Each week, we explore God\'s Word and discover how it applies to our daily lives.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">This Week\'s Message</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><strong>Living with Purpose</strong><br><em>Pastor John Smith | January 7, 2025</em></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>In this message, we explore what it means to live a life of purpose and how God has uniquely designed each of us to make a difference in the world around us.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Sermon Series</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We often teach through sermon series that allow us to dive deep into specific topics or books of the Bible. Check back regularly for new series and individual messages.</p>
<!-- /wp:paragraph -->',
			'template' => '',
		),
		'Events' => array(
			'content' => '<!-- wp:heading -->
<h2 class="wp-block-heading">Upcoming Events</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Join us for upcoming events and activities. We have something for everyone - from family-friendly events to adult Bible studies and community service opportunities.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">This Month</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul><!-- wp:list-item -->
<li><strong>Family Game Night</strong> - Friday, January 15 at 6:00 PM<br>Bring the whole family for an evening of fun, food, and games.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Community Food Drive</strong> - Saturday, January 20 from 9:00 AM - 12:00 PM<br>Help us collect food for local families in need.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Women\'s Bible Study</strong> - Tuesdays at 10:00 AM<br>A weekly study for women of all ages.</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong>Men\'s Breakfast</strong> - First Saturday of each month at 8:00 AM<br>Join us for food, fellowship, and discussion.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Regular Weekly Activities</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul><!-- wp:list-item -->
<li>Sunday Worship Services - 9:00 AM &amp; 11:00 AM</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Wednesday Night Youth Group - 6:30 PM</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Small Groups - Various times throughout the week</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->',
			'template' => '',
		),
		'Contact' => array(
			'content' => '<!-- wp:heading -->
<h2 class="wp-block-heading">Get In Touch</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>We would love to hear from you! Whether you have questions, need prayer, or want to get involved, don\'t hesitate to reach out.</p>
<!-- /wp:paragraph -->

<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Visit Us</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>123 Church Street<br>Your City, ST 12345</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><strong>Service Times:</strong><br>Sunday: 9:00 AM &amp; 11:00 AM<br>Wednesday: 6:30 PM</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Contact Information</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><strong>Phone:</strong><br>(555) 123-4567</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><strong>Email:</strong><br>info@church.com</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><strong>Office Hours:</strong><br>Monday - Thursday: 9:00 AM - 5:00 PM<br>Friday: 9:00 AM - 12:00 PM</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Send Us a Message</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Have a question or prayer request? Use the form below to send us a message, and we\'ll get back to you as soon as possible.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><em>[Contact form will appear here if you have a contact form plugin installed]</em></p>
<!-- /wp:paragraph -->',
			'template' => '',
		),
	);

	$page_ids = array();
	foreach ( $pages as $title => $data ) {
		// Check if page with this title already exists.
		$existing_page = get_page_by_title( $title );
		
		$page = array(
			'post_title'   => $title,
			'post_content' => $data['content'],
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_author'  => 1,
		);

		// If page exists, update it instead of creating new.
		if ( $existing_page ) {
			$page['ID'] = $existing_page->ID;
			$action = 'updated';
			if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
				error_log( '[KOINONIA THEME] Updating existing page: ' . $title . ' (ID: ' . $existing_page->ID . ')' );
			}
		} else {
			$action = 'created';
			if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
				error_log( '[KOINONIA THEME] Creating new page: ' . $title );
			}
		}

		$page_id = wp_insert_post( $page, true );
		if ( $page_id && ! is_wp_error( $page_id ) ) {
			$page_ids[ $title ] = $page_id;

			// Mark as demo page for easy identification.
			update_post_meta( $page_id, '_koinonia_demo_page', '1' );

			if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
				error_log( '[KOINONIA THEME] ' . ucfirst( $action ) . ' page: ' . $title . ' (ID: ' . $page_id . ')' );
			}

			// Set page template if provided.
			if ( ! empty( $data['template'] ) ) {
				update_post_meta( $page_id, '_wp_page_template', $data['template'] );
			}
		} else {
			if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
				$error = is_wp_error( $page_id ) ? $page_id->get_error_message() : 'Unknown error';
				error_log( '[KOINONIA THEME] Failed to ' . $action . ' page: ' . $title . ' - Error: ' . $error );
			}
		}
	}

	// Set Home page as front page.
	if ( isset( $page_ids['Home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['Home'] );

		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			error_log( '[KOINONIA THEME] Set Home page (ID: ' . $page_ids['Home'] . ') as front page.' );
		}
	} else {
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			error_log( '[KOINONIA THEME] WARNING: Home page was not created, cannot set as front page.' );
		}
	}

	// Create navigation menu.
	$menu_name = 'Primary Menu';
	$menu_exists = wp_get_nav_menu_object( $menu_name );

	if ( ! $menu_exists ) {
		$menu_id = wp_create_nav_menu( $menu_name );

		if ( ! is_wp_error( $menu_id ) && $menu_id ) {
			// Add pages to menu.
			$menu_order = 1;
			foreach ( $page_ids as $title => $page_id ) {
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'     => $title,
						'menu-item-object'    => 'page',
						'menu-item-object-id' => $page_id,
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
						'menu-item-position'  => $menu_order,
					)
				);
				$menu_order++;
			}

			// Assign menu to primary location.
			$locations = get_theme_mod( 'nav_menu_locations', array() );
			$locations['primary'] = $menu_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
	}

	// Mark demo data as installed only if pages were created.
	if ( ! empty( $page_ids ) ) {
		update_option( 'koinonia_demo_data_installed', true );

		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			error_log( '[KOINONIA THEME] Demo data installation completed. Pages created: ' . count( $page_ids ) );
			foreach ( $page_ids as $title => $page_id ) {
				error_log( '[KOINONIA THEME] - Created: ' . $title . ' (ID: ' . $page_id . ')' );
			}
		}
	} else {
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			error_log( '[KOINONIA THEME] ERROR: Demo data installation failed - no pages were created!' );
		}
	}
}
add_action( 'after_switch_theme', 'koinonia_setup_demo_data' );

/**
 * Also try to install on init if not installed (for cases where theme was already active)
 */
function koinonia_maybe_install_demo_on_init() {
	// Only run on admin pages to avoid performance issues.
	if ( ! is_admin() ) {
		return;
	}

	// Don't run on AJAX requests.
	if ( wp_doing_ajax() ) {
		return;
	}

	// Check if we should install demo data.
	if ( ! get_option( 'koinonia_demo_data_installed' ) || ! koinonia_demo_pages_exist() ) {
		// Only run once per day to avoid performance issues.
		$last_check = get_transient( 'koinonia_demo_check_last_run' );
		if ( false === $last_check ) {
			set_transient( 'koinonia_demo_check_last_run', time(), DAY_IN_SECONDS );
			koinonia_setup_demo_data();
		}
	}
}
add_action( 'admin_init', 'koinonia_maybe_install_demo_on_init' );

/**
 * Force reinstall demo data (admin function)
 */
function koinonia_reinstall_demo_data() {
	// Check user capabilities.
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to perform this action.', 'koinonia-link' ) );
	}

	// Check nonce.
	if ( ! isset( $_POST['koinonia_reinstall_demo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['koinonia_reinstall_demo_nonce'] ) ), 'koinonia_reinstall_demo' ) ) {
		wp_die( esc_html__( 'Security check failed.', 'koinonia-link' ) );
	}

	if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
		error_log( '[KOINONIA THEME] Manual reinstall requested. Deleting existing demo data...' );
	}

	// Delete existing demo pages if they exist.
	$demo_pages = get_posts( array(
		'post_type'      => 'page',
		'post_status'    => 'any',
		'posts_per_page' => -1,
		'meta_query'     => array(
			array(
				'key'   => '_koinonia_demo_page',
				'value' => '1',
			),
		),
	) );

	foreach ( $demo_pages as $page ) {
		wp_delete_post( $page->ID, true );
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			error_log( '[KOINONIA THEME] Deleted demo page: ' . $page->post_title . ' (ID: ' . $page->ID . ')' );
		}
	}

	// Delete the flag to allow reinstall.
	delete_option( 'koinonia_demo_data_installed' );

	// Run the setup again.
	koinonia_setup_demo_data();

	// Redirect with success message.
	wp_safe_redirect( add_query_arg( array(
		'demo_reinstalled' => '1',
		'page' => 'koinonia-demo-setup',
		'message' => 'installed',
	), admin_url( 'themes.php' ) ) );
	exit;
}
add_action( 'admin_post_koinonia_reinstall_demo', 'koinonia_reinstall_demo_data' );

/**
 * Add Admin Menu for Demo Setup
 */
function koinonia_add_demo_setup_menu() {
	add_theme_page(
		esc_html__( 'Demo Content Setup', 'koinonia-link' ),
		esc_html__( 'Demo Content', 'koinonia-link' ),
		'manage_options',
		'koinonia-demo-setup',
		'koinonia_demo_setup_page'
	);
}
add_action( 'admin_menu', 'koinonia_add_demo_setup_menu' );

/**
 * Demo Setup Admin Page
 */
function koinonia_demo_setup_page() {
	// Check user capabilities.
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$is_installed = get_option( 'koinonia_demo_data_installed', false );
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		
		<?php if ( isset( $_GET['message'] ) && 'installed' === $_GET['message'] ) : ?>
			<div class="notice notice-success is-dismissible">
				<p><?php esc_html_e( 'Demo content has been installed successfully!', 'koinonia-link' ); ?></p>
			</div>
		<?php endif; ?>

		<div class="card" style="max-width: 800px;">
			<h2><?php esc_html_e( 'Install Demo Content', 'koinonia-link' ); ?></h2>
			<p><?php esc_html_e( 'This will create sample pages with content including a home page, about page, sermons page, events page, and contact page. It will also set up a navigation menu and configure your site settings.', 'koinonia-link' ); ?></p>
			
			<?php if ( $is_installed ) : ?>
				<p><strong><?php esc_html_e( 'Status:', 'koinonia-link' ); ?></strong> <?php esc_html_e( 'Demo content is already installed.', 'koinonia-link' ); ?></p>
			<?php else : ?>
				<p><strong><?php esc_html_e( 'Status:', 'koinonia-link' ); ?></strong> <?php esc_html_e( 'Demo content has not been installed yet.', 'koinonia-link' ); ?></p>
			<?php endif; ?>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'koinonia_reinstall_demo', 'koinonia_reinstall_demo_nonce' ); ?>
				<input type="hidden" name="action" value="koinonia_reinstall_demo">
				<p>
					<button type="submit" class="button button-primary">
						<?php echo $is_installed ? esc_html__( 'Reinstall Demo Content', 'koinonia-link' ) : esc_html__( 'Install Demo Content', 'koinonia-link' ); ?>
					</button>
				</p>
			</form>

			<hr>
			<h3><?php esc_html_e( 'Debug Information', 'koinonia-link' ); ?></h3>
			<p><strong><?php esc_html_e( 'Demo Data Installed Flag:', 'koinonia-link' ); ?></strong> <?php echo $is_installed ? 'Yes' : 'No'; ?></p>
			
			<?php
			$demo_pages = get_posts( array(
				'post_type'      => 'page',
				'post_status'    => 'any',
				'posts_per_page' => -1,
				'meta_query'     => array(
					array(
						'key'   => '_koinonia_demo_page',
						'value' => '1',
					),
				),
			) );
			?>
			<p><strong><?php esc_html_e( 'Demo Pages Found:', 'koinonia-link' ); ?></strong> <?php echo count( $demo_pages ); ?></p>
			<?php if ( ! empty( $demo_pages ) ) : ?>
				<ul>
					<?php foreach ( $demo_pages as $page ) : ?>
						<li>
							<a href="<?php echo esc_url( get_edit_post_link( $page->ID ) ); ?>" target="_blank">
								<?php echo esc_html( $page->post_title ); ?>
							</a> 
							(ID: <?php echo esc_html( $page->ID ); ?>, Status: <?php echo esc_html( $page->post_status ); ?>)
							- 
							<a href="<?php echo esc_url( get_permalink( $page->ID ) ); ?>" target="_blank"><?php esc_html_e( 'View', 'koinonia-link' ); ?></a>
							<?php
							$content_length = strlen( $page->post_content );
							echo ' - Content length: ' . esc_html( number_format( $content_length ) ) . ' chars';
							if ( $content_length < 500 && 'Home' === $page->post_title ) {
								echo ' <strong style="color: red;">⚠ Low content - may need reinstall</strong>';
							}
							?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php else : ?>
				<p style="color: red;"><strong><?php esc_html_e( 'No demo pages found. Please install demo content.', 'koinonia-link' ); ?></strong></p>
			<?php endif; ?>

			<p>
				<strong><?php esc_html_e( 'Front Page Settings:', 'koinonia-link' ); ?></strong><br>
				Show on front: <?php echo esc_html( get_option( 'show_on_front', 'posts' ) ); ?><br>
				<?php if ( 'page' === get_option( 'show_on_front' ) ) : ?>
					Page on front: <?php 
					$front_page_id = get_option( 'page_on_front', '0' );
					echo esc_html( $front_page_id );
					if ( '0' !== $front_page_id ) {
						$front_page = get_post( $front_page_id );
						if ( $front_page ) {
							echo ' (' . esc_html( $front_page->post_title ) . ')';
							?>
							- <a href="<?php echo esc_url( get_edit_post_link( $front_page_id ) ); ?>" target="_blank"><?php esc_html_e( 'Edit', 'koinonia-link' ); ?></a>
							- <a href="<?php echo esc_url( get_permalink( $front_page_id ) ); ?>" target="_blank"><?php esc_html_e( 'View', 'koinonia-link' ); ?></a>
							<?php
						}
					}
					?>
				<?php else : ?>
					<em><?php esc_html_e( 'Front page is set to show posts, not a static page.', 'koinonia-link' ); ?></em>
				<?php endif; ?>
			</p>

			<?php
			// Check if Home page exists and has content.
			$home_page = get_page_by_title( 'Home' );
			if ( $home_page ) {
				$home_content_length = strlen( $home_page->post_content );
				?>
				<p>
					<strong><?php esc_html_e( 'Home Page Content Check:', 'koinonia-link' ); ?></strong><br>
					Home page exists: Yes (ID: <?php echo esc_html( $home_page->ID ); ?>)<br>
					Content length: <?php echo esc_html( number_format( $home_content_length ) ); ?> characters<br>
					<?php if ( $home_content_length < 1000 ) : ?>
						<span style="color: red;"><strong>⚠ Home page has minimal content. Please reinstall demo content to get full home page layout.</strong></span>
					<?php else : ?>
						<span style="color: green;">✓ Home page appears to have full content.</span>
					<?php endif; ?>
				</p>
				<?php
			} else {
				?>
				<p style="color: red;">
					<strong><?php esc_html_e( 'Home Page Check:', 'koinonia-link' ); ?></strong><br>
					<?php esc_html_e( 'No "Home" page found. Please install demo content.', 'koinonia-link' ); ?>
				</p>
				<?php
			}
			?>
		</div>
	</div>
	<?php
}

/**
 * Add Admin Notice for Demo Setup
 */
function koinonia_demo_setup_notice() {
	$screen = get_current_screen();
	if ( 'themes' !== $screen->id && 'appearance_page_koinonia-demo-setup' !== $screen->id ) {
		return;
	}

	// Show success message after reinstall.
	if ( isset( $_GET['demo_reinstalled'] ) && '1' === $_GET['demo_reinstalled'] ) {
		?>
		<div class="notice notice-success is-dismissible">
			<p>
				<strong><?php esc_html_e( 'Koinonia Link Theme:', 'koinonia-link' ); ?></strong>
				<?php esc_html_e( 'Demo content has been reinstalled successfully!', 'koinonia-link' ); ?>
			</p>
		</div>
		<?php
	}

	// Show install notice on themes page.
	if ( 'themes' === $screen->id ) {
		$is_installed = get_option( 'koinonia_demo_data_installed', false );
		if ( ! $is_installed ) {
			?>
			<div class="notice notice-info">
				<p>
					<strong><?php esc_html_e( 'Koinonia Link Theme:', 'koinonia-link' ); ?></strong>
					<?php esc_html_e( 'Demo content is ready to install.', 'koinonia-link' ); ?>
					<a href="<?php echo esc_url( admin_url( 'themes.php?page=koinonia-demo-setup' ) ); ?>" class="button button-secondary" style="margin-left: 10px;">
						<?php esc_html_e( 'Install Demo Content', 'koinonia-link' ); ?>
					</a>
				</p>
			</div>
			<?php
		}
	}
}
add_action( 'admin_notices', 'koinonia_demo_setup_notice' );
