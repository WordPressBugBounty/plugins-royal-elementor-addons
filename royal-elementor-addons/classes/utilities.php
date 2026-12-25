<?php
namespace WprAddons\Classes;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class Utilities {

	/**
	** Get Plugin Name
	*/
	public static function get_plugin_name($full = false) {
		return class_exists('\WprAddonsPro\Admin\Wpr_White_Label') ? \WprAddonsPro\Admin\Wpr_White_Label::get_plugin_name($full) : 'Royal Addons';
	}

	/**
	** Get Available Modules
	*/
	public static function get_registered_modules() {
		return [
			'Post Grid/Slider/Carousel' => ['grid', 'https://royal-elementor-addons.com/elementor-grid-widget-examples/', '#filter:category-blog-grid', ''],
			'WooCommerce Grid/Slider/Carousel' => ['woo-grid', 'https://royal-elementor-addons.com/elementor-grid-widget-examples/', '#filter:category-woo-grid', ''],
			'Image Grid/Slider/Carousel' => ['media-grid', 'https://royal-elementor-addons.com/elementor-grid-widget-examples/', '#filter:category-gallery-grid', ''],
			'Magazine Grid/Slider' => ['magazine-grid', 'https://royal-elementor-addons.com/elementor-grid-widget-examples/', '#filter:category-magazine-grid', ''],
			'Posts/Story Timeline' => ['posts-timeline', 'https://royal-elementor-addons.com/elementor-timeline-widget/', '', ''],
			'Advanced Slider' => ['advanced-slider', 'https://royal-elementor-addons.com/elementor-advanced-slider-widget/', '', ''],
			'Off-Canvas Content' => ['offcanvas', 'https://royal-elementor-addons.com/elementor-offcanvas-menu-widget/', '', 'new'],
			'Testimonial' => ['testimonial', 'https://royal-elementor-addons.com/elementor-testimonials-slider-widget/', '', ''],
			'Nav Menu' => ['nav-menu', 'http://royal-elementor-addons.com/elementor-menu-widget/', '', ''],
			'Mega Menu' => ['mega-menu', 'https://royal-elementor-addons.com/elementor-mega-menu-widget/', '', 'new'],
			'Form Builder' => ['form-builder', 'https://royal-elementor-addons.com/elementor-form-builder-widget/', '', 'new'],
			'Onepage Navigation' => ['onepage-nav', 'https://royal-elementor-addons.com/elementor-one-page-navigation-widget/', '', ''],
			'Instagram Feed' => ['instagram-feed', 'https://royal-elementor-addons.com/elementor-instagram-feed-widget/', '', 'new'],
			'Data Table' => ['data-table', 'https://royal-elementor-addons.com/elementor-data-table-widget/', '', ''],
			'Pricing Table' => ['pricing-table', 'https://royal-elementor-addons.com/elementor-pricing-table-widget/', '', ''],
			'Content Toggle' => ['content-toggle', 'https://royal-elementor-addons.com/elementor-content-toggle-widget/', '', ''],
			'Charts' => ['charts', 'https://royal-elementor-addons.com/elementor-charts-widget/', '', ''],
			'Countdown' => ['countdown', 'https://royal-elementor-addons.com/elementor-countdown-widget/', '', ''],
			'Progress Bar' => ['progress-bar', 'https://royal-elementor-addons.com/elementor-progress-bar-widget/', '', ''],
			'Tabs' => ['tabs', 'https://royal-elementor-addons.com/elementor-tabs-widget/', '', ''],
			'Dual Color Heading' => ['dual-color-heading', 'https://royal-elementor-addons.com/elementor-dual-color-heading-widget/', '', ''],
			'Image Accordion' => ['image-accordion', 'https://royal-elementor-addons.com/elementor-image-accordion-widget/', '', ''],
			'Advanced Accordion' => ['advanced-accordion', 'https://royal-elementor-addons.com/elementor-advanced-accordion-widget/', '', ''],
			'Advanced Text' => ['advanced-text', 'https://royal-elementor-addons.com/elementor-advanced-text-widget/', '', ''],
			'Flip Carousel' => ['flip-carousel', 'https://royal-elementor-addons.com/elementor-flip-carousel-widget/', '', ''],
			'Flip Box' => ['flip-box', 'https://royal-elementor-addons.com/elementor-flip-box-widget/', '', ''],
			'Promo Box' => ['promo-box', 'https://royal-elementor-addons.com/elementor-promo-box-widget/', '', ''],
			'Feature List' => ['feature-list', 'https://royal-elementor-addons.com/elementor-feature-list-widget/', '', ''],
			'Before After' => ['before-after', 'https://royal-elementor-addons.com/elementor-before-after-widget/', '', ''],
			'Image Hotspots' => ['image-hotspots', 'https://royal-elementor-addons.com/elementor-image-hotspot-widget/', '', ''],
			'Form Styler' => ['forms', 'https://royal-elementor-addons.com/elementor-forms-widget/', '', ''],
			'MailChimp' => ['mailchimp', 'https://royal-elementor-addons.com/elementor-mailchimp-subscription-widget/', '', ''],
			'Content Ticker' => ['content-ticker', 'https://royal-elementor-addons.com/elementor-content-ticker-widget/', '', ''],
			'Button' => ['button', 'https://royal-elementor-addons.com/elementor-button-widget/', '', ''],
			'Dual Button' => ['dual-button', 'https://royal-elementor-addons.com/elementor-button-widget/', '#dualbuttonsection', ''],
			'Team Member' => ['team-member', 'https://royal-elementor-addons.com/elementor-team-member-widget/', '', ''],
			'Google Maps' => ['google-maps', 'http://royal-elementor-addons.com/elementor-google-maps-widget/', '', ''],
			'Price List' => ['price-list', 'https://royal-elementor-addons.com/elementor-price-list-widget/', '', ''],
			'Business Hours' => ['business-hours', 'https://royal-elementor-addons.com/elementor-business-hours-widget/', '', ''],
			'Sharing Buttons' => ['sharing-buttons', 'https://royal-elementor-addons.com/elementor-social-sharing-buttons-widget/', '', ''],
			'Search Form (Ajax)' => ['search', 'https://royal-elementor-addons.com/elementor-search-widget/', '', ''],
			'Back to Top' => ['back-to-top', 'https://royal-elementor-addons.com/elementor-back-to-top-widget/', '', ''],
			'Phone Call' => ['phone-call', 'https://royal-elementor-addons.com/elementor-phone-call-widget/', '', ''],
			'Lottie Animations' => ['lottie-animations', 'https://royal-elementor-addons.com/elementor-lottie-animation-widget/', '', ''],
			'Site Logo' => ['logo', '', '', ''],
			'Popup Trigger' => ['popup-trigger', '', '', ''],
			'Taxonomy List' => ['taxonomy-list', '', '', ''],
			'Page List' => ['page-list', '', '', ''],
			'Template' => ['elementor-template', '', '', ''],
			'Reading Progress Bar' => ['reading-progress-bar', 'https://royal-elementor-addons.com/elementor-reading-progress-bar-widget/', '', ''],
			'Twitter Feed' => ['twitter-feed', 'https://royal-elementor-addons.com/elementor-twitter-feed-widget/', '', ''],
			'Image Scroll' => ['image-scroll', 'https://royal-elementor-addons.com/image-scroll/', '', ''],
			'Date' => ['date', 'https://royal-elementor-addons.com/elementor-date-widget/', '', ''],
			'Video Playlist' => ['video-playlist', 'https://royal-elementor-addons.com/video-playlist/', '', 'new'],
			'Password Protected Content' => ['password-protected-content', 'https://royal-elementor-addons.com/password-protected-content/', '', 'new'],
			'Icon Box' => ['icon-box', '', '', 'new'],
			'Separator' => ['separator', '', '', 'new'],
			// 'Random Image' => ['random-image', '', '', 'new'],
			'Circle Menu' => ['circle-menu', 'https://royal-elementor-addons.com/circle-menu/', '', 'new'],
			'Unfold' => ['unfold', 'https://royal-elementor-addons.com/unfold-widget/', '', 'new'],
		];
	}

	/**
	** Get Enabled Modules
	*/
	public static function get_available_modules( $modules ) {
		foreach ( $modules as $title => $data ) {
			$slug = $data[0];
			if ( 'on' !== get_option('wpr-element-'. $slug, 'on') ) {
				unset($modules[$title]);
			}
		}

		return $modules;
	}

	/**
	** Get Theme Builder Modules
	*/
	public static function get_theme_builder_modules() {
		return [
			'Post Title' => ['post-title', '', '', ''],
			'Post Media' => ['post-media', '', '', ''],
			'Post Content' => ['post-content', '', '', ''],
			'Post Info' => ['post-info', '', '', ''],
			'Post Navigation' => ['post-navigation', '', '', ''],
			'Post Comments' => ['post-comments', '', '', ''],
			'Author Box' => ['author-box', '', '', ''],
			'Archive Title' => ['archive-title', '', '', ''],
		];
	}

	/**
	** Get WooCommerce Builder Modules
	*/
	public static function get_woocommerce_builder_modules() {
		return [
			'Product Title' => ['product-title', '', '', ''],
			'Product Media' => ['product-media', '', '', ''],
			'Product Price' => ['product-price', '', '', ''],
			'Product Add to Cart' => ['product-add-to-cart', '', '', ''],
			'Product Tabs' => ['product-tabs', '', '', ''],
			'Product Excerpt' => ['product-excerpt', '', '', ''],
			'Product Description' => ['product-description', '', '', ''],
			'Product Rating' => ['product-rating', '', '', ''],
			'Product Meta' => ['product-meta', '', '', ''],
			'Product Sales Badge' => ['product-sales-badge', '', '', ''],
			'Product Stock' => ['product-stock', '', '', ''],
			'Product Additional Info' => ['product-additional-information', '', '', ''],
			'Product Notice' => ['product-notice', '', '', ''],
			'Product Mini Cart' => ['product-mini-cart', '', '', ''],
			'Page: Cart' => ['page-cart', '', '', ''],
			'Page: Checkout ' => ['page-checkout', '', '', ''],
		];
	}

	/**
	** Get Shop Page URL
	*/
	public static function get_shop_url( $settings ) {
		global $wp;

        if ( '' == get_option('permalink_structure' ) ) {
            $url = remove_query_arg(array('page', 'paged'), add_query_arg($wp->query_string, '', home_url($wp->request)));
        } else {
            $url = preg_replace('%\/page/[0-9]+%', '', home_url(trailingslashit($wp->request)));
        }

		// WPR Filters
		$url = add_query_arg( 'wprfilters', '', $url );

		// Min/Max.
		if ( isset( $_GET['min_price'] ) ) {
			$url = add_query_arg( 'min_price', wc_clean( wp_unslash( $_GET['min_price'] ) ), $url );
		}

		if ( isset( $_GET['max_price'] ) ) {
			$url = add_query_arg( 'max_price', wc_clean( wp_unslash( $_GET['max_price'] ) ), $url );
		}

		// Search
		if ( isset( $_GET['psearch'] ) ) {
			$url = add_query_arg( 'psearch', wp_unslash( $_GET['psearch'] ), $url );
		}

		// Rating
		if ( isset( $_GET['filter_rating'] ) ) {
			$url = add_query_arg( 'filter_rating', wp_unslash( $_GET['filter_rating'] ), $url );
		}

		// Categories
		if ( isset( $_GET['filter_product_cat'] ) ) {
			$url = add_query_arg( 'filter_product_cat', wp_unslash( $_GET['filter_product_cat'] ), $url );
		}

		// Tags
		if ( isset( $_GET['filter_product_tag'] ) ) {
			$url = add_query_arg( 'filter_product_tag', wp_unslash( $_GET['filter_product_tag'] ), $url );
		}

		// All current filters.
		if ( $_chosen_attributes = WC()->query->get_layered_nav_chosen_attributes() ) { // phpcs:ignore Squiz.PHP.DisallowMultipleAssignments.FoundInControlStructure, WordPress.CodeAnalysis.AssignmentInCondition.Found
			foreach ( $_chosen_attributes as $name => $data ) {
				$filter_name = wc_attribute_taxonomy_slug( $name );
				if ( ! empty( $data['terms'] ) ) {
					$url = add_query_arg( 'filter_' . $filter_name, implode( ',', $data['terms'] ), $url );
				}

				if ( !empty($settings) ) {
					if ( 'or' === $settings['tax_query_type'] || isset($_GET['query_type_' . $filter_name]) ) {
						$url = add_query_arg( 'query_type_' . $filter_name, 'or', $url );
					}
				}
			}
		}

		// Sorting
		if ( isset( $_GET['orderby'] ) ) {
			$url = add_query_arg( 'orderby', wp_unslash( $_GET['orderby'] ), $url );
		}

		// Fix URL
		// $url = str_replace( '%2C', ',', $url );
		
		return $url;
	}


	/**
	** Get Available Custom Post Types or Taxonomies
	*/
	public static function get_custom_types_of( $query, $exclude_defaults = true ) {
		// Taxonomies
		if ( 'tax' === $query ) {
			$custom_types = get_taxonomies( [ 'show_in_nav_menus' => true ], 'objects' );
		
		// Post Types
		} else {
			$custom_types = get_post_types( [ 'show_in_nav_menus' => true ], 'objects' );
		}

		$custom_type_list = [];

		foreach ( $custom_types as $key => $value ) {
			if ( $exclude_defaults ) {
				if ( $key != 'post' && $key != 'page' && $key != 'category' && $key != 'post_tag' ) {
					$custom_type_list[ $key ] = $value->label;
				}
			} else {
				$custom_type_list[ $key ] = $value->label;
			}
		}

		return $custom_type_list;
	}

	
	/**
	** Get Available WooCommerce Taxonomies
	*/
	public static function get_woo_taxonomies() {
		$taxonomy_list = [];

		foreach ( get_object_taxonomies( 'product' ) as $taxonomy_data ) {
			$taxonomy = get_taxonomy( $taxonomy_data );
			if( $taxonomy->show_ui ) {
				$taxonomy_list[ $taxonomy_data ] = $taxonomy->label;
			}
		}

		return $taxonomy_list;
	}


	/**
	 * Whether a taxonomy is attached only to WooCommerce products.
	 * Shared taxonomies (e.g. post + product) return false.
	 */
	public static function is_product_related_taxonomy( $taxonomy_slug ) {
		if ( ! is_string( $taxonomy_slug ) || '' === $taxonomy_slug ) {
			return false;
		}

		$taxonomy = get_taxonomy( $taxonomy_slug );

		if ( ! $taxonomy || empty( $taxonomy->object_type ) ) {
			return false;
		}

		$product_object_types = [ 'product', 'product_variation' ];

		foreach ( (array) $taxonomy->object_type as $object_type ) {
			if ( ! in_array( $object_type, $product_object_types, true ) ) {
				return false;
			}
		}

		return true;
	}


	/**
	** Get All Users
	*/
	public static function get_users() {
		$users = [];
		
		if ( is_admin() ) {
			foreach ( get_users() as $key => $user ) {
				$users[$user->data->ID] = $user->data->user_nicename;
			}
			
			wp_reset_postdata();
		}

		return $users;
	}


	/**
	** Get User Roles
	*/
	public static function get_user_roles() {
		if ( ! function_exists( 'get_editable_roles' ) ) {
			require_once ABSPATH . 'wp-admin/includes/user.php';
		}

		$r = [];

		$editable_roles = array_reverse( get_editable_roles() );
		
		$r['guest'] = esc_html__( 'Guest', 'wpr-addons' );

		foreach ( $editable_roles as $role => $details ) {
			$r[ $role ] = translate_user_role( $details['name'] );
		}

		return $r;
	}


	/**
	** Get Terms of Taxonomy
	*/
	public static function get_terms_by_taxonomy( $slug ) {
		if ( ( 'product_cat' === $slug || 'product_tag' === $slug ) && ! class_exists( 'WooCommerce' ) ) {
			return;
		}

		$query = get_terms( $slug, [ 'hide_empty' => false, 'posts_per_page' => -1 ] );
		$taxonomies = [];

		foreach ( $query as $tax ) {
			$taxonomies[$tax->term_id] = $tax->name;
		}

		wp_reset_postdata();

		return $taxonomies;
	}


	/**
	** Get Posts of Post Type
	*/
	public static function get_posts_by_post_type( $slug ) {
		$posts = [];

		if ( is_admin() ) {
			$query = get_posts( [ 'post_type' => $slug, 'posts_per_page' => -1 ] );

			foreach ( $query as $post ) {
				$posts[$post->ID] = $post->post_title;
			}
			
			wp_reset_postdata();
		}

		return $posts;
	}


	/**
	** Get Library Template ID
	*/
	public static function get_template_id( $slug ) {
		
		$template = get_page_by_path( $slug, OBJECT, 'wpr_templates' );

        return isset( $template->ID ) ? $template->ID : false;
	}

    /**
    ** Check Single Conditions Array
    */
	public static function check_id_in_path($path, $id) {
		// Step 1: Remove any prefix up to and including the last slash if present
		$last_slash_position = strrpos($path, '/');
		$numeric_part = $last_slash_position !== false ? substr($path, $last_slash_position + 1) : $path;
	
		// Step 2: Extract numbers (assuming they are separated by commas or spaces)
		preg_match_all('/\d+/', $numeric_part, $matches);
		
		// The numbers are now in $matches[0] as an array
		$ids = $matches[0];
	
		// Step 3: Check if the specific $id is in the array of IDs
		return in_array($id, $ids);
	}

    /**
    ** Get Library Template Slug
    */
	public static function get_template_slug( $data, $page, $post_id = '' ) {
		if ( is_null($data) ) {
			return;
		}
		
		$template = NULL;

		// Find a Custom Condition
		foreach( $data as $id => $conditions ) {
			if ( in_array( $page .'/'. $post_id, $conditions) ) {
				$template = $id;
			} elseif ( in_array( $page .'/all', $conditions) && !in_array( $page .'/'. $post_id, $conditions) ) {
				$template = $id;
			} elseif ( in_array( $page, $conditions)  && !in_array( $page .'/'. $post_id, $conditions) ) {
				$template = $id;
			} elseif ( array_filter($conditions, function($condition) use ($page) { return strpos($condition, $page) !== false; }) ) {
				// Handles Taxonomy Conditions for Single Post/Product (check CPT)
				$has_additional_slash = array_filter($conditions, function($condition) use ($page) {
					$page_position = strpos($condition, $page . '/');
					return $page_position !== false && strpos($condition, '/', $page_position + strlen($page) + 1) !== false;
				});

				if ($has_additional_slash) {
					// Extract the taxonomy name and term ID from the condition
					foreach ($conditions as $condition) {
						$parts = explode('/', $condition);
						if (count($parts) >= 3) {
							$taxonomy_name = $parts[2];
							$term_id = $parts[3];

							// Check if the $post_id has the term of the specified taxonomy
							if (has_term($term_id, $taxonomy_name, $post_id)) {
								$template = $id;
								break;
							}
						}
					}
				}
			}

			if ( defined('WPR_ADDONS_PRO_VERSION') && wpr_fs()->can_use_premium_code() ) {
				foreach ( $conditions as $key => $value ) {
					if ( Utilities::check_id_in_path( $value, $post_id ) ) {
						$template = $id;
					}
				}
			}
		}
		
		// If a Custom NOT Found, use Global
		if ( is_null($template) ) {
			foreach( $data as $id => $conditions ) {
				if ( in_array( 'global', $conditions) ) {
					$template = $id;
				}
			}
		}

		if ( !empty($template) ) {
			// tmp remove after 2 months
			$templates_loop = new \WP_Query([
				'post_type' => 'wpr_templates',
				'name' => $template,
				'posts_per_page' => 1,
			]);
			
			if ( ! $templates_loop->have_posts() ) {
				if ( defined('ICL_LANGUAGE_CODE') ) {
					$original_post = get_page_by_path($template, OBJECT, 'wpr_templates');
					if ( $original_post ) {
						$original_post_id = $original_post->ID;
						$language_code = ICL_LANGUAGE_CODE;
					
						$translated_post_id = icl_object_id($original_post_id, 'wpr_templates', false, $language_code);
						
						if ( $translated_post_id ) {
							$translated_post = get_post($translated_post_id);
							$translated_slug = $translated_post->post_name;
						
							if ( $translated_slug ) {
								$template = $translated_slug;
							} else {
								$template = null;
							}
						}
					}
				} else {
					$template = null;
				}
			} else {
				$template = $template;
			}
		}

		return $template;
	}


	/**
	** Get Elementor Template Type
	*/
	public static function get_elementor_template_type( $id ) {
		$post_meta = get_post_meta($id);
		$template_type = isset($post_meta['_elementor_template_type'][0]) ? $post_meta['_elementor_template_type'][0] : false;

        return $template_type;
	}


	/**
	** Get Royal Template Type
	*/
	public static function get_wpr_template_type( $id ) {
		$post_meta = get_post_meta($id);
		$template_type = isset($post_meta['_wpr_template_type'][0]) ? $post_meta['_wpr_template_type'][0] : false;

        return $template_type;
	}


	/**
	** Theme Builder Show Widgets on Spacific Pages
	*/
	public static function show_theme_buider_widget_on( $type ) {
		global $post;
		$display = false;

		if ( Utilities::is_theme_builder_template() ) {
			$template_type = Utilities::get_wpr_template_type(get_the_ID());

			if ( $type === $template_type ) {
				$display = true;
			}

			$conditions = json_decode(get_option('wpr_single_conditions'));
			$front_page = Utilities::get_template_slug($conditions, 'single/front_page', get_the_ID());
			$page_404 = Utilities::get_template_slug($conditions, 'single/page_404', get_the_ID());

			if ( $post->post_name == $front_page || $post->post_name == $page_404 ) {
				$display = false;
			}
		}

		return $display;
	}


	/**
	** Whether the current user may render this post as nested Elementor content.
	** Published posts that are not password-protected are public. Draft, pending,
	** private, future, and trash posts render only when read_post is granted.
	** Password-protected posts stay hidden until unlocked, except for users who
	** can already edit that post. Revisions and other inherit-status rows are
	** never rendered through read_post.
	*/
	public static function can_render_elementor_template( $post_id ) {
		$post = get_post( absint( $post_id ) );

		if ( ! ( $post instanceof \WP_Post ) ) {
			return false;
		}

		// A revision has no password of its own, and read_post on it is granted to anyone
		// who can read the parent — including a Subscriber — without the parent's password.
		// Autosave content is also unpublished. Only an editor of the parent may render it.
		$revision_parent = wp_is_post_revision( $post );
		if ( 'revision' === $post->post_type || $revision_parent || wp_is_post_autosave( $post ) ) {
			$parent_id = $revision_parent ? (int) $revision_parent : (int) wp_get_post_parent_id( $post );

			return $parent_id > 0 && current_user_can( 'edit_post', $parent_id );
		}

		if ( 'inherit' === $post->post_status ) {
			return false;
		}

		if ( post_password_required( $post ) && ! current_user_can( 'edit_post', $post->ID ) ) {
			return false;
		}

		if ( 'publish' === $post->post_status ) {
			return true;
		}

		return current_user_can( 'read_post', $post->ID );
	}


	/**
	** Render Elementor Template
	*/
	public static function render_elementor_template( $slug, $template_id = null ) {
		if ( empty( $template_id ) ) {
			$template_id = Utilities::get_template_id( $slug );
		}

		if ( ! self::can_render_elementor_template( $template_id ) ) {
			return;
		}

		$type = get_post_meta(get_the_ID(), '_wpr_template_type', true) || get_post_meta($template_id, '_elementor_template_type', true);
		$has_css = 'internal' === get_option( 'elementor_css_print_method' ) || '' !== $type;
		$get_elementor_content = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $template_id, $has_css);

		if ( '' === $get_elementor_content ) {
			return;
		}

    	// Render Elementor Template Content
		echo ''. $get_elementor_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}


	/**
	** Enqueue a nested/inner Elementor template's widget assets and CSS.
	** Ensures icon fonts and widget-specific styles are loaded when a
	** template is rendered inside another widget (Offcanvas, Tabs, etc.).
	*/
	public static function enqueue_inner_template_assets( $template_id ) {
		if ( empty( $template_id ) || ! class_exists( '\Elementor\Plugin' ) ) {
			return;
		}

		$elementor = \Elementor\Plugin::instance();

		// Ensure Elementor frontend style handle exists for nested/AJAX renders.
		// if ( isset( $elementor->frontend ) && ! wp_style_is( 'elementor-frontend', 'registered' ) ) {
		// 	$elementor->frontend->register_styles();
		// }

		// if ( wp_style_is( 'elementor-frontend', 'registered' ) && ! wp_style_is( 'elementor-frontend', 'enqueued' ) ) {
		// 	wp_enqueue_style( 'elementor-frontend' );
		// }

		// Enable widget-level asset dependencies (icon fonts, widget CSS files)
		// stored in the template's post meta by Elementor's asset system.
		if ( class_exists( '\Elementor\Core\Base\Elements_Iteration_Actions\Assets' ) ) {
			$page_assets = get_post_meta( $template_id, \Elementor\Core\Base\Elements_Iteration_Actions\Assets::ASSETS_META_KEY, true );
			if ( ! empty( $page_assets ) && isset( $elementor->assets_loader ) ) {
				$elementor->assets_loader->enable_assets( $page_assets );
			}
		}

		// Enqueue the template's own Post CSS file.
		if ( class_exists( '\Elementor\Core\Files\CSS\Post' ) ) {
			$css_file = new \Elementor\Core\Files\CSS\Post( $template_id );
			$css_file->enqueue();
		}
	}


	/**
	** Theme Builder Template Check
	*/
	public static function is_theme_builder_template() {
		$current_page = get_post(get_the_ID());

		if ( $current_page ) {
			return strpos($current_page->post_name, 'user-archive') !== false || strpos($current_page->post_name, 'user-single') !== false || strpos($current_page->post_name, 'user-product') !== false;
		} else {
			return false;
		}
	}


	/**
	** Blog Archive Page Check
	*/
	public static function is_blog_archive() {
		$result = false;
		$front_page = get_option( 'page_on_front' );
		$posts_page = get_option( 'page_for_posts' );

		if ( is_home() && '0' === $front_page && '0' === $posts_page || (intval($posts_page) === get_queried_object_id() && !is_404()) ) {
			$result = true;
		}

		return $result;
	}

	/**
	** Disable Extra Image Sizes
	*/
	public static function disable_extra_image_sizes( $new_sizes, $image_meta, $attachment_id ) {
		$all_attachments = get_option( 'st_attachments', array() );

		// If the cron job is already scheduled, bail.
		if ( in_array( $attachment_id, $all_attachments, true ) ) {
			return $new_sizes;
		}

		$all_attachments[] = $attachment_id;

		update_option( 'st_attachments', $all_attachments, 'no' );

		// Return blank array of sizes to not generate any sizes in this request.
		return array();
	}

	/**
	** Regenerate Extra Image Sizes
	*/
	public static function regenerate_extra_image_sizes() {
		$all_attachments = get_option( 'st_attachments', array() );
	
		if ( empty( $all_attachments ) ) {
			return;
		}
	
		foreach ( $all_attachments as $attachment_id ) {
			$file = get_attached_file( $attachment_id );
			if ( false !== $file ) {
				wp_generate_attachment_metadata( $attachment_id, $file );
			}
		}
		update_option( 'st_attachments', array(), 'no' );
	}

	// Get Post Sharing Icon
	public static function get_post_sharing_icon( $args = [] ) {

		$args['url'] = esc_url($args['url']);
		
		if ( 'facebook-f' === $args['network'] ) {
			$sharing_url = 'https://www.facebook.com/sharer.php?u='. $args['url'];
			$network_title = esc_html__( 'Facebook', 'wpr-addons' );
		} elseif ( 'twitter' === $args['network'] ) {
			$sharing_url = 'https://twitter.com/intent/tweet?url='. $args['url'];
			$network_title = esc_html__( 'Twitter', 'wpr-addons' );
		} elseif ( 'linkedin-in' === $args['network'] ) {
			$sharing_url = 'https://www.linkedin.com/shareArticle?mini=true&url='. $args['url'] .'&title='. $args['title'] .'&summary='. $args['text'] .'&source='. $args['url'];
			$network_title = esc_html__( 'LinkedIn', 'wpr-addons' );
		} elseif ( 'pinterest-p' === $args['network'] ) {
			// $sharing_url = 'https://www.pinterest.com/pin/find/?url='. $args['url'];
			$sharing_url = 'https://www.pinterest.com/pin/create/button/?url='. $args['url'] .'&media='. $args['image'];
			$network_title = esc_html__( 'Pinterest', 'wpr-addons' );
		} elseif ( 'reddit' === $args['network'] ) {
			$sharing_url = 'https://reddit.com/submit?url='. $args['url'] .'&title='. $args['title'];
			$network_title = esc_html__( 'Reddit', 'wpr-addons' );
		} elseif ( 'tumblr' === $args['network'] ) {
			$sharing_url = 'https://tumblr.com/share/link?url='. $args['url'];
			$network_title = esc_html__( 'Tumblr', 'wpr-addons' );
		} elseif ( 'digg' === $args['network'] ) {
			$sharing_url = 'https://digg.com/submit?url='. $args['url'];
			$network_title = esc_html__( 'Digg', 'wpr-addons' );
		} elseif ( 'xing' === $args['network'] ) {
			$sharing_url = 'https://www.xing.com/app/user?op=share&url='. $args['url'];
			$network_title = esc_html__( 'Xing', 'wpr-addons' );
		} elseif ( 'stumbleupon' === $args['network'] ) {
			$sharing_url = 'https://www.stumbleupon.com/submit?url='. $args['url'];
			$network_title = esc_html__( 'StumpleUpon', 'wpr-addons' );
		} elseif ( 'vk' === $args['network'] ) {
			$sharing_url = 'https://vkontakte.ru/share.php?url='. $args['url'] .'&title='. $args['title'] .'&description='. wp_trim_words( $args['text'], 250 ) .'&image='. $args['image'] .'/';
			$network_title = esc_html__( 'vKontakte', 'wpr-addons' );
		} elseif ( 'odnoklassniki' === $args['network'] ) {
			$sharing_url = 'http://odnoklassniki.ru/dk?st.cmd=addShare&st.s=1&st._surl='. $args['url'];
			$network_title = esc_html__( 'OdnoKlassniki', 'wpr-addons' );
		} elseif ( 'get-pocket' === $args['network'] ) {
			$sharing_url = 'https://getpocket.com/edit?url='. $args['url'];
			$network_title = esc_html__( 'Pocket', 'wpr-addons' );
		} elseif ( 'skype' === $args['network'] ) {
			$sharing_url = 'https://web.skype.com/share?url='. $args['url'];
			$network_title = esc_html__( 'Skype', 'wpr-addons' );
		} elseif ( 'whatsapp' === $args['network'] ) {
			if ( 'yes' === $args['show_whatsapp_title'] && 'yes' == $args['show_whatsapp_excerpt'] ) {
				$sharing_url = 'https://api.whatsapp.com/send?text=*'. $args['title'] .'*%0a'. wp_strip_all_tags($args['text']) .'%0a'. $args['url'];
			} else if ( 'yes' === $args['show_whatsapp_title'] ) {
				$sharing_url = 'https://api.whatsapp.com/send?text=*'. $args['title'] .'*%0a'. $args['url'];
			} else if ( 'yes' === $args['show_whatsapp_excerpt'] ) {
				$sharing_url = 'https://api.whatsapp.com/send?text=*'. wp_strip_all_tags($args['text']) .'%0a'. $args['url'];
			} else {
				$sharing_url = 'https://api.whatsapp.com/send?text='. $args['url'];
			}
			$network_title = esc_html__( 'WhatsApp', 'wpr-addons' );
		} elseif ( 'telegram' === $args['network'] ) {
			$sharing_url = 'https://telegram.me/share/url?url='. $args['url'] .'&text='. $args['text'];
			$network_title = esc_html__( 'Telegram', 'wpr-addons' );
		} elseif ( 'delicious' === $args['network'] ) {
			$sharing_url = 'https://del.icio.us/save?url='. $args['url'] .'&title={title}';
			$network_title = esc_html__( 'Delicious', 'wpr-addons' );
		} elseif ( 'envelope' === $args['network'] ) {
			$sharing_url = 'mailto:?subject='. $args['title'] .'&body='. $args['url'];
			$network_title = esc_html__( 'Email', 'wpr-addons' );
		} elseif ( 'print' === $args['network'] ) {
			$sharing_url = 'javascript:window.print()';
			$network_title = esc_html__( 'Print', 'wpr-addons' );
		} else {
			$sharing_url = '';
			$network_title = '';
		}

		$sharing_url = 'print' === $args['network'] ? $sharing_url : $sharing_url;

		$output = '';

		if ( '' !== $network_title ) {
			$output .= '<a href="'. $sharing_url .'" class="wpr-sharing-icon wpr-sharing-'. esc_attr( $args['network'] ) .'" title="" target="_blank">';
				// Tooltip
				$output .= 'yes' === $args['tooltip'] ? '<span class="wpr-sharing-tooltip wpr-tooltip">'. esc_html( $network_title ) .'</span>' : '';
				
				// Category
				if ( 'envelope' === $args['network'] || 'print' === $args['network'] ) {
					$category = 'fas';
				} else {
					$category = 'fab';
				}

				// Icon
				if ( 'yes' === $args['icons'] ) {
					$output .= '<i class="'. esc_attr($category) .' fa-'. esc_attr( $args['network'] ) .'"></i>';
				}

				// Label
				if ( isset( $args['labels'] ) && 'yes' === $args['labels'] ) {
					$label = isset( $args['custom_label'] ) && '' !== $args['custom_label'] ? $args['custom_label'] :  $network_title;
					$output .= '<span class="wpr-sharing-label">'. esc_html( $label ) .'</span>';
				}
			$output .= '</a>';
		}

		return $output;
	}


	/**
	** Filter oEmbed Results
	*/
	public static function filter_oembed_results( $html ) {
		// Filter
		preg_match( '/<iframe.*src=\"(.*)\".*><\/iframe>/isU', $html, $matches );

		// Return URL
		return  $matches[1] .'&auto_play=true';
	}


	/**
	** Get Post Custom Meta Keys
	*/
	public static function get_custom_meta_keys() { // needs ajaxifying
		$data = [];
		$options = [];
		$merged_meta_keys = [];
		$post_types = Utilities::get_custom_types_of( 'post', false );

		foreach ( $post_types as $post_type_slug => $post_type_name ) {
			$data[ $post_type_slug ] = [];
			$posts = get_posts( [ 'post_type' => $post_type_slug, 'posts_per_page' => -1 ] );

			foreach (  $posts as $key => $post ) {
				$meta_keys = get_post_custom_keys( $post->ID );

				if ( ! empty($meta_keys) ) {
					for ( $i = 0; $i < count( $meta_keys ); $i++ ) {
						if ( '_' !== substr( $meta_keys[$i], 0, 1 ) ) {
							array_push( $data[$post_type_slug], $meta_keys[$i] );
						}
					}
				}
			}

			$data[ $post_type_slug ] = array_unique( $data[ $post_type_slug ] );
		}

		foreach ( $data as $array ) {
			$merged_meta_keys = array_unique( array_merge( $merged_meta_keys, $array ) );
		}
		
		// Rekey
		$merged_meta_keys = array_values($merged_meta_keys);

		for ( $i = 0; $i < count( $merged_meta_keys ); $i++ ) {
			$options[ $merged_meta_keys[$i] ] = $merged_meta_keys[$i];
		}

		return [ $data, $options ];
	}


	/**
	** Get Taxonomy Custom Meta Keys
	*/
	public static function get_custom_meta_keys_tax() { // needs ajaxifying
		$data = [];
		$options = [];
		$merged_meta_keys = [];
		$tax_types = Utilities::get_custom_types_of( 'tax', false );

		foreach ( $tax_types as $taxonomy_slug => $post_type_name ) {
			$data[ $taxonomy_slug ] = [];
			$taxonomies = get_terms( $taxonomy_slug );

			foreach (  $taxonomies as $key => $tax ) {
				$meta_keys = get_term_meta( $tax->term_id );
				$meta_keys = array_keys($meta_keys);

				if ( ! empty($meta_keys) ) {
					for ( $i = 0; $i < count( $meta_keys ); $i++ ) {
						if ( '_' !== substr( $meta_keys[$i], 0, 1 ) ) {
							array_push( $data[$taxonomy_slug], $meta_keys[$i] );
						}
					}
				}
			}

			$data[ $taxonomy_slug ] = array_unique( $data[ $taxonomy_slug ] );
		}

		foreach ( $data as $array ) {
			$merged_meta_keys = array_unique( array_merge( $merged_meta_keys, $array ) );
		}
		
		// Rekey
		$merged_meta_keys = array_values($merged_meta_keys);

		for ( $i = 0; $i < count( $merged_meta_keys ); $i++ ) {
			$options[ $merged_meta_keys[$i] ] = $merged_meta_keys[$i];
		}

		return [ $data, $options ];
	}


	/**
	** Get SVG Icons Array
	*/
	public static function get_svg_icons_array( $stack, $fa_icons ) {
		$svg_icons = [];

		if ( 'arrows' === $stack ) {
			$svg_icons['svg-angle-1-left'] = esc_html__( 'Angle', 'wpr-addons' );
			$svg_icons['svg-angle-2-left'] = esc_html__( 'Angle Bold', 'wpr-addons' );
			$svg_icons['svg-angle-3-left'] = esc_html__( 'Angle Bold Round', 'wpr-addons' );
			$svg_icons['svg-angle-4-left'] = esc_html__( 'Angle Plane', 'wpr-addons' );
			$svg_icons['svg-arrow-1-left'] = esc_html__( 'Arrow', 'wpr-addons' );
			$svg_icons['svg-arrow-2-left'] = esc_html__( 'Arrow Bold', 'wpr-addons' );
			$svg_icons['svg-arrow-3-left'] = esc_html__( 'Arrow Bold Round', 'wpr-addons' );
			$svg_icons['svg-arrow-4-left'] = esc_html__( 'Arrow Caret', 'wpr-addons' );

		} elseif ( 'blockquote' === $stack ) {
			$svg_icons['svg-blockquote-1'] = esc_html__( 'Blockquote Round', 'wpr-addons' );
			$svg_icons['svg-blockquote-2'] = esc_html__( 'Blockquote ST', 'wpr-addons' );
			$svg_icons['svg-blockquote-3'] = esc_html__( 'Blockquote BS', 'wpr-addons' );
			$svg_icons['svg-blockquote-4'] = esc_html__( 'Blockquote Edges', 'wpr-addons' );
			$svg_icons['svg-blockquote-5'] = esc_html__( 'Blockquote Quad', 'wpr-addons' );

		} elseif ( 'sharing' === $stack ) {
			// $svg_icons['svg-sharing-1'] = esc_html__( 'sharing 1', 'wpr-addons' );
			// $svg_icons['svg-sharing-2'] = esc_html__( 'sharing 2', 'wpr-addons' );
		}

		// Merge FontAwesome and SVG icons
		return array_merge( $fa_icons, $svg_icons );
	}


	/**
	** Get SVG Icon
	*/
	public static function get_svg_icon( $icon, $dir ) {
		$style_attr = '';

		// Rotate Right
		if ( 'right' === $dir ) {
			$style_attr = 'style="transform: rotate(180deg); -webkit-transform: rotate(180deg);" ';
		}

		$icons = [
			// Arrows
			'svg-angle-1-left' => '<svg '. $style_attr .'version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 283.4 512" style="enable-background:new 0 0 283.4 512;" xml:space="preserve"><g><polygon class="st0" points="54.5,256.3 283.4,485.1 256.1,512.5 0,256.3 0,256.3 27.2,229 256.1,0 283.4,27.4 "/></g></svg>', // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			'svg-angle-2-left' => '<svg '. $style_attr .'version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 303.3 512" style="enable-background:new 0 0 303.3 512;" xml:space="preserve"><g><polygon class="st0" points="94.7,256 303.3,464.6 256,512 47.3,303.4 0,256 47.3,208.6 256,0 303.3,47.4 "/></g></svg>', // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			'svg-angle-3-left' => '<svg '. $style_attr .'version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 291.4 512" style="enable-background:new 0 0 291.4 512;" xml:space="preserve"><g><path class="st0" d="M281.1,451.5c13.8,13.8,13.8,36.3,0,50.1c-13.8,13.8-36.3,13.8-50.1,0L10.4,281C3.5,274.1,0,265.1,0,256c0-9.1,3.5-18.1,10.4-25L231,10.4c13.8-13.8,36.3-13.8,50.1,0c6.9,6.9,10.4,16,10.4,25s-3.5,18.1-10.4,25L85.5,256L281.1,451.5z"/></g></svg>', // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			'svg-angle-4-left' => '<svg '. $style_attr .'version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 259.6 512" style="enable-background:new 0 0 259.6 512;" xml:space="preserve"><g><path class="st0" d="M256.6,18.1L126.2,256.1l130.6,237.6c3.6,5.6,3.9,10.8,0.2,14.9c-0.2,0.2-0.2,0.3-0.3,0.3s-0.3,0.3-0.3,0.3c-3.9,3.9-10.3,3.6-14.2-0.3L2.9,263.6c-2-2.1-3.1-4.7-2.9-7.5c0-2.8,1-5.6,3.1-7.7L242,3.1c4.1-4.1,10.6-4.1,14.6,0l0,0C260.7,7.3,260.5,10.9,256.6,18.1z"/></g></svg>', // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			'svg-arrow-1-left' => '<svg '. $style_attr .'version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 512 338.4" style="enable-background:new 0 0 512 338.4;" xml:space="preserve"><g><polygon class="st0" points="511.4,183.1 53.4,183.1 188.9,318.7 169.2,338.4 0,169.2 169.2,0 188.9,19.7 53.4,155.3 511.4,155.3 "/></g></svg>', // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			'svg-arrow-2-left' => '<svg '. $style_attr .'version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 512 320.6" style="enable-background:new 0 0 512 320.6;" xml:space="preserve"><g><polygon class="st0" points="512,184.4 92.7,184.4 194.7,286.4 160.5,320.6 34.3,194.4 34.3,194.4 0,160.2 160.4,0 194.5,34.2 92.7,136 512,136 "/></g></svg>', // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			'svg-arrow-3-left' => '<svg '. $style_attr .'version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 499.6 320.6" style="enable-background:new 0 0 499.6 320.6;" xml:space="preserve"><g><path class="st0" d="M499.6,159.3c0.3,7-2.4,13.2-7,17.9c-4.3,4.3-10.4,7-16.9,7H81.6l95.6,95.6c9.3,9.3,9.3,24.4,0,33.8c-4.6,4.6-10.8,7-16.9,7c-6.1,0-12.3-2.4-16.9-7L6.9,177.2c-9.3-9.3-9.3-24.4,0-33.8l16.9-16.9l0,0L143.3,6.9c9.3-9.3,24.4-9.3,33.8,0c4.6,4.6,7,10.8,7,16.9s-2.4,12.3-7,16.9l-95.6,95.6h393.7C488.3,136.3,499.1,146.4,499.6,159.3z"/></g></svg>', // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			'svg-arrow-4-left' => '<svg '. $style_attr .'version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 499.6 201.3" style="enable-background:new 0 0 499.6 201.3;" xml:space="preserve"><g><polygon class="st0" points="0,101.1 126,0 126,81.6 499.6,81.6 499.6,120.8 126,120.8 126,201.3 "/></g></svg>', // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		
			// Blockquote
			'svg-blockquote-1' => '<svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 512 406.1" style="enable-background:new 0 0 512 406.1;" xml:space="preserve"><g><g id="Layer_2_1_" class="st0"><path class="st1" d="M510.6,301.8c0,57.6-46.7,104.3-104.3,104.3c-12.6,0-24.7-2.3-36-6.4c-28.3-9.1-64.7-29.1-82.8-76.3C218.9,145.3,477.7,0.1,477.7,0.1l6.4,12.3c0,0-152.4,85.7-132.8,200.8C421.8,170.3,510.1,220.2,510.6,301.8z"/><path class="st1" d="M234.6,301.8c0,57.6-46.7,104.3-104.3,104.3c-12.6,0-24.7-2.3-36-6.4c-28.3-9.1-64.7-29.1-82.8-76.3C-57.1,145.3,201.8,0.1,201.8,0.1l6.4,12.3c0,0-152.4,85.7-132.8,200.8C145.9,170.3,234.1,220.2,234.6,301.8z"/></g></g></svg>',
			'svg-blockquote-2' => '<svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 512 415.9" style="enable-background:new 0 0 512 415.9;" xml:space="preserve"><g><g class="st0"><polygon class="st1" points="512,0 303.1,208 303.1,415.9 512,415.9 "/><polygon class="st1" points="208.9,0 0,208 0,415.9 208.9,415.9 "/></g></g></svg>',
			'svg-blockquote-3' => '<svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 512 369.3" style="enable-background:new 0 0 512 369.3;" xml:space="preserve"><g><g class="st0"><polygon class="st1" points="240.7,0 240.7,240.5 88.1,369.3 88.1,328.3 131.4,240.5 0.3,240.5 0.3,0 "/><polygon class="st1" points="512,43.3 512,238.6 388.1,343.2 388.1,310 423.2,238.6 316.7,238.6 316.7,43.3 "/></g></g></svg>',
			'svg-blockquote-4' => '<svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 512 369.3" style="enable-background:new 0 0 512 369.3;" xml:space="preserve"><g><g class="st0"><g><path class="st1" d="M469.1,299.1c-62,79.7-148.7,69.8-148.7,69.8v-86.5c0,0,42.6-0.6,77.5-35.4c20.3-20.3,22.7-65.6,22.8-81.4h-101V-10.9H512v176.6C512.2,184.7,509.4,247.2,469.1,299.1z"/></g><g><path class="st1" d="M149.3,299.1c-62,79.7-148.7,69.8-148.7,69.8v-86.5c0,0,42.6-0.6,77.5-35.4c20.3-20.3,22.7-65.6,22.8-81.4H0V-10.9h192.2v176.6C192.4,184.7,189.7,247.2,149.3,299.1z"/></g></g></g></svg>',
			'svg-blockquote-5' => '<svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 512 422.1" style="enable-background:new 0 0 512 422.1;" xml:space="preserve"><g><g class="st0"><polygon class="st1" points="237,0 237,223.7 169.3,422.1 25.7,422.1 53.4,223.7 0,223.7 0,0 "/><polygon class="st1" points="512,0 512,223.7 444.3,422.1 300.7,422.1 328.4,223.7 275,223.7 275,0 "/></g></g></svg>',
			
			// Sharing
			'svg-sharing-1' => '<?xml version="1.0" ?><svg style="enable-background:new 0 0 48 48;" version="1.1" viewBox="0 0 48 48" xml:space="preserve" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g id="Icons"><g id="Icons_15_"><g><path d="M25.03766,20.73608v-3.7207c0-0.3799,0.4135-0.6034,0.7263-0.4023l9.3855,5.9218     c0.3017,0.19,0.3017,0.6146,0,0.8045l-5.1844,3.2738l-1.8659,1.1843l-2.3352,1.4749c-0.3129,0.2011-0.7263-0.0335-0.7263-0.4022     v-3.2403v-0.4916" style="fill:#5F83CF;"/><path d="M29.96506,26.61318l-1.8659,1.1843l-2.3352,1.4749c-0.3128,0.2011-0.7263-0.0335-0.7263-0.4022     v-3.2403v-0.4916c-2.5759,0.1057-5.718-0.3578-7.8439,0.6112c-1.9663,0.8963-3.5457,2.5639-4.2666,4.6015     c-0.1282,0.3623-0.2296,0.7341-0.3029,1.1114v-2.9721c0-1.128,0.2449-2.2513,0.7168-3.2759     c0.4588-0.9961,1.1271-1.8927,1.948-2.6196c0.8249-0.7306,1.8013-1.2869,2.8523-1.6189     c1.5111-0.4774,3.1532-0.4118,4.7155-0.3096c0.7252,0.0475,1.4538,0.0698,2.1808,0.0698" style="fill:#5F83CF;"/></g></g></g></svg>',
			'svg-sharing-2' => '<?xml version="1.0" ?><svg style="enable-background:new 0 0 48 48;" version="1.1" viewBox="0 0 48 48" xml:space="preserve" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g id="Icons"><g id="Icons_16_"><g><path d="M27.775,21.64385L27.775,21.64385l1-0.01h1v1.65l2.17-1.38l0.1-0.06l2.95-1.87l-5.22-3.29v0.87     v0.77h-1l-1-0.02l0,0" style="fill:#5F83CF;"/><path d="M28.775,18.32385c-0.33,0-0.67-0.01-1-0.02c-0.22-0.01-0.43-0.02-0.65-0.04     c-1.3358-0.0496-2.5105-0.0408-3.55,0.24c-0.5,0.16-0.97,0.38-1.41,0.67c-0.26,0.16-0.51,0.34-0.74,0.55     c-0.62,0.54-1.12,1.22-1.47,1.97c-0.35,0.77-0.54,1.62-0.54,2.47v2.24c0.06-0.29,0.13-0.57,0.23-0.84     c0.54-1.53,1.73-2.79,3.22-3.47c1.34-0.61,3.21-0.47,4.91-0.45c0.35,0,0.68,0,1-0.01" style="fill:#5F83CF;"/><path d="M31.945,23.63175l-1.8884,1.1873v3.8702c0,0.5422-0.5142,0.991-1.1499,0.991H16.0432     c-0.6357,0-1.1498-0.4488-1.1498-0.991v-8.7689c0-0.5515,0.5142-1.0002,1.1498-1.0002h3.5525h0.0037     c0.0561-0.0748,0.1739-0.2057,0.2393-0.2618c0.6731-0.5983,1.4864-1.0657,2.3465-1.3368     c0.0467-0.0187,0.0935-0.0281,0.1402-0.0374h-6.2821c-1.6734,0-3.0383,1.1872-3.0383,2.6362v8.7689     c0,1.449,1.3649,2.6269,3.0383,2.6269h12.8634c1.6734,0,3.0383-1.1779,3.0383-2.6269V23.63175z" style="fill:#F2F2F2;"/></g></g></g></svg>',
			
		];
		
		return $icons[$icon];
	}


	/**
	** Get WPR Icon
	*/
	public static function get_wpr_icon( $icon, $dir ) {
		if ( !empty($icon) ) {
			if ( false !== strpos( $icon, 'svg-' ) ) {
				return Utilities::get_svg_icon( $icon, $dir );
	
			} elseif ( false !== strpos( $icon, 'fa-' ) ) {
				$dir = '' !== $dir ? '-'. $dir : '';
				return wp_kses('<i class="'. esc_attr($icon . $dir) .'"></i>', [
					'i' => [
						'class' => []
					]
				]);
			} else {
				return '';
			}
		}
	}

	
	/**
	** Mailchimp AJAX Subscribe
	*/
	public static function ajax_mailchimp_subscribe() {
		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';

		if ( ! wp_verify_nonce( $nonce, 'wpr-addons-js' ) ) {
			wp_send_json( [ 'status' => 'error' ] );
		}

		$document_id = isset( $_POST['document_id'] ) ? absint( wp_unslash( $_POST['document_id'] ) ) : 0;
		$widget_id   = isset( $_POST['widget_id'] ) ? sanitize_text_field( wp_unslash( $_POST['widget_id'] ) ) : '';
		$list_id     = isset( $_POST['listId'] ) ? sanitize_text_field( wp_unslash( $_POST['listId'] ) ) : '';

		if ( ! self::wpr_verify_mailchimp_audience( $document_id, $widget_id, 'wpr-mailchimp', $list_id ) ) {
			wp_send_json( [ 'status' => 'error' ] );
		}

		$api = self::wpr_mailchimp_api_parts();
		if ( ! $api ) {
			wp_send_json( [ 'status' => 'error' ] );
		}

		$api_key       = $api['key'];
		$api_key_sufix = $api['dc'];

        // Get Available Fileds (PHPCS - fields are sanitized later on input)
		$available_fields = isset($_POST['fields']) ? $_POST['fields'] : []; // phpcs:ignore
        wp_parse_str( $available_fields, $fields );

        // Merge Additional Fields
        $merge_fields = array(
            'FNAME' => !empty( $fields['wpr_mailchimp_firstname'] ) ? sanitize_text_field($fields['wpr_mailchimp_firstname']) : '',
            'LNAME' => !empty( $fields['wpr_mailchimp_lastname'] ) ? sanitize_text_field($fields['wpr_mailchimp_lastname']) : '',
			'PHONE' => !empty ( $fields['wpr_mailchimp_phone_number'] ) ? sanitize_text_field($fields['wpr_mailchimp_phone_number']) : '',
        );

        $email = isset( $fields['wpr_mailchimp_email'] ) ? sanitize_email( $fields['wpr_mailchimp_email'] ) : '';
        if ( ! is_email( $email ) ) {
			wp_send_json( [ 'status' => 'error' ] );
        }

        // API URL
        $api_url = 'https://'. $api_key_sufix .'.api.mailchimp.com/3.0/lists/'. $list_id .'/members/'. md5( strtolower( $email ) );

        // API Args
        $api_args = [
			'method' => 'PUT',
			'headers' => [
				'Content-Type' => 'application/json',
				'Authorization' => 'apikey '. $api_key,
			],
			'body' => json_encode([
				'email_address' => $email,
				'status' => 'subscribed',
				'merge_fields' => $merge_fields,
			]),
        ];

        // Send Request
        $request = wp_remote_post( $api_url, $api_args );

		if ( ! is_wp_error($request) ) {
			$request = json_decode( wp_remote_retrieve_body($request) );

			// Set Status
			if ( ! empty( $request ) && isset( $request->status ) && 'subscribed' === $request->status ) {
				wp_send_json( [ 'status' => 'subscribed' ] );
			}

			wp_send_json( [ 'status' => 'error' ] );
		}

		wp_send_json( [ 'status' => 'error' ] );
	}

	/**
	** Password Protected Content - Verify Password
	*/
	public static function ajax_ppc_verify_password() {
		check_ajax_referer( 'wpr_ppc_verify', 'nonce' );

		$widget_id = isset( $_POST['widget_id'] ) ? sanitize_text_field( wp_unslash( $_POST['widget_id'] ) ) : '';
		$password = isset( $_POST['password'] ) ? sanitize_text_field( wp_unslash( $_POST['password'] ) ) : '';
		$post_id = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;

		if ( empty( $widget_id ) || empty( $password ) || empty( $post_id ) ) {
			wp_send_json_error( [ 'message' => esc_html__( 'Invalid request.', 'wpr-addons' ) ] );
		}

		// Get Elementor data for the post
		$elementor_data = get_post_meta( $post_id, '_elementor_data', true );
		if ( empty( $elementor_data ) ) {
			wp_send_json_error( [ 'message' => esc_html__( 'Invalid request.', 'wpr-addons' ) ] );
		}

		$elements = json_decode( $elementor_data, true );
		if ( ! is_array( $elements ) ) {
			wp_send_json_error( [ 'message' => esc_html__( 'Invalid request.', 'wpr-addons' ) ] );
		}

		// Find widget in Elementor elements tree
		$widget_data = self::find_widget_in_elements( $elements, $widget_id );
		if ( ! $widget_data || empty( $widget_data['settings']['set_password'] ) ) {
			wp_send_json_error( [ 'message' => esc_html__( 'Invalid request.', 'wpr-addons' ) ] );
		}

		$stored_password = $widget_data['settings']['set_password'];

		if ( $password !== $stored_password ) {
			wp_send_json_error( [ 'message' => esc_html__( 'Incorrect password. Please try again.', 'wpr-addons' ) ] );
		}

		// Set cookie
		$cookie_name = 'wpr_ppc_' . md5( $stored_password . $widget_id );
		$secure = is_ssl();
		setcookie( $cookie_name, md5( $stored_password ), time() + DAY_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN, $secure, true );

		// Render protected content
		$settings = $widget_data['settings'];
		$content_html = '';

		if ( isset( $settings['content_type'] ) && 'template' === $settings['content_type'] && ! empty( $settings['protected_template'] ) ) {
			$template_id = $settings['protected_template'];

			if ( defined( 'ICL_LANGUAGE_CODE' ) ) {
				$default_language_code = apply_filters( 'wpml_default_language', null );
				if ( ICL_LANGUAGE_CODE !== $default_language_code ) {
					$template_id = icl_object_id( $template_id, 'elementor_library', false, ICL_LANGUAGE_CODE );
				}
			}

			if ( ! self::can_render_elementor_template( $template_id ) ) {
				wp_send_json_error( [ 'message' => esc_html__( 'Invalid request.', 'wpr-addons' ) ] );
			}

			$type = get_post_meta( $post_id, '_wpr_template_type', true ) || get_post_meta( $template_id, '_elementor_template_type', true );
			$has_css = 'internal' === get_option( 'elementor_css_print_method' ) || '' !== $type;
			$content_html = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $template_id, $has_css );
		} else {
			$content_html = isset( $settings['protected_content'] ) ? $settings['protected_content'] : '';
		}

		wp_send_json_success( [
			'message' => esc_html__( 'Password verified.', 'wpr-addons' ),
			'content' => $content_html,
		] );
	}

	/**
	** Password Protected Content - Find Widget in Elements Tree
	*/
	public static function find_widget_in_elements( $elements, $widget_id ) {
		foreach ( $elements as $element ) {
			if ( isset( $element['id'] ) && $element['id'] === $widget_id ) {
				return $element;
			}

			if ( ! empty( $element['elements'] ) ) {
				$found = self::find_widget_in_elements( $element['elements'], $widget_id );
				if ( $found ) {
					return $found;
				}
			}
		}

		return false;
	}

	/**
	** Mailchimp - Get Lists
	*/
	public static function get_mailchimp_lists() {
		$api_key = get_option('wpr_mailchimp_api_key', '');

		$mailchimp_list = [
			'def' => esc_html__( 'Select List', 'wpr-addons' )
		];

		if ( '' === $api_key ) {
			return $mailchimp_list;
		} else {
			$cache_key = 'wpr_mailchimp_lists_' . md5( $api_key );
			$cached    = get_transient( $cache_key );
			if ( is_array( $cached ) ) {
				return $cached;
			}

	    	$url = 'https://'. substr( $api_key, strpos( $api_key, '-' ) + 1 ) .'.api.mailchimp.com/3.0/lists/';
		    $args = [ 'headers' => [ 'Authorization' => 'Basic ' . base64_encode( 'user:'. $api_key ) ] ];

		    $response = wp_remote_get( $url, $args );

			if ( !is_wp_error($response) ) {
				$body = json_decode($response['body']);
				
				if ( ! empty( $body->lists ) ) {
					foreach ( $body->lists as $list ) {
						$mailchimp_list[$list->id] = $list->name .' ('. $list->stats->member_count .')';
					}
				}

				set_transient( $cache_key, $mailchimp_list, 10 * MINUTE_IN_SECONDS );
			}

			return $mailchimp_list;
		}
	}

	// Needs further logic
	public static function get_mailchimp_groups() {
		$groups_array = ['def' => 'Select Group'];
		foreach (self::get_mailchimp_lists() as $key => $value ) {
			if ( 'def' === $key ) {
				continue;
			}
			$audience = $key; // How to get settin
			$api_key = get_option('wpr_mailchimp_api_key');
			$url = 'https://'. substr( $api_key, strpos( $api_key, '-' ) + 1 ) .'.api.mailchimp.com/3.0/lists/'.$audience.'/interest-categories';
			$args = [ 'headers' => [ 'Authorization' => 'Basic ' . base64_encode( 'user:'. $api_key ) ] ];
			
			$response = wp_remote_get( $url, $args );
	
			foreach ( json_decode($response['body'])->categories as $key => $value ) {
				$group_name = $value->title;
				$group_id = $value->id;
				$url = 'https://'. substr( $api_key, strpos( $api_key, '-' ) + 1 ) .'.api.mailchimp.com/3.0/lists/'.$audience.'/interest-categories/'. $value->id .'/interests';
				$args = [ 'headers' => [ 'Authorization' => 'Basic ' . base64_encode( 'user:'. $api_key ) ] ];
				
				$response = wp_remote_get( $url, $args );
				
				foreach (json_decode($response['body'])->interests as $key => $value ) {
					// var_dump($group_name, $group_id);
					// var_dump($group_name, $group_id, $value->id, $value->name);
					$groups_array[$value->id] = $value->name;
				}
			}
		}

		return $groups_array;
	}

	/**
	** WPR Animation Timings
	*/
	public static function wpr_animation_timings() {
		$timing_functions = [
			'ease-default' => 'Default',
			'linear' => 'Linear',
			'ease-in' => 'Ease In',
			'ease-out' => 'Ease Out',
			'pro-eio' => 'EI Out (Pro)',
			'pro-eiqd' => 'EI Quad (Pro)',
			'pro-eicb' => 'EI Cubic (Pro)',
			'pro-eiqrt' => 'EI Quart (Pro)',
			'pro-eiqnt' => 'EI Quint (Pro)',
			'pro-eisn' => 'EI Sine (Pro)',
			'pro-eiex' => 'EI Expo (Pro)',
			'pro-eicr' => 'EI Circ (Pro)',
			'pro-eibk' => 'EI Back (Pro)',
			'pro-eoqd' => 'EO Quad (Pro)',
			'pro-eocb' => 'EO Cubic (Pro)',
			'pro-eoqrt' => 'EO Quart (Pro)',
			'pro-eoqnt' => 'EO Quint (Pro)',
			'pro-eosn' => 'EO Sine (Pro)',
			'pro-eoex' => 'EO Expo (Pro)',
			'pro-eocr' => 'EO Circ (Pro)',
			'pro-eobk' => 'EO Back (Pro)',
			'pro-eioqd' => 'EIO Quad (Pro)',
			'pro-eiocb' => 'EIO Cubic (Pro)',
			'pro-eioqrt' => 'EIO Quart (Pro)',
			'pro-eioqnt' => 'EIO Quint (Pro)',
			'pro-eiosn' => 'EIO Sine (Pro)',
			'pro-eioex' => 'EIO Expo (Pro)',
			'pro-eiocr' => 'EIO Circ (Pro)',
			'pro-eiobk' => 'EIO Back (Pro)',
		];

		if ( defined('WPR_ADDONS_PRO_VERSION') && wpr_fs()->can_use_premium_code() ) {
			$timing_functions = \WprAddonsPro\Includes\Controls\WPR_Control_Animations_Pro::wpr_animation_timings();
		}

		return $timing_functions;
	}
	
	public static function wpr_animation_timing_pro_conditions() {
		return ['pro-eio','pro-eiqd','pro-eicb','pro-eiqrt','pro-eiqnt','pro-eisn','pro-eiex','pro-eicr','pro-eibk','pro-eoqd','pro-eocb','pro-eoqrt','pro-eoqnt','pro-eosn','pro-eoex','pro-eocr','pro-eobk','pro-eioqd','pro-eiocb','pro-eioqrt','pro-eioqnt','pro-eiosn','pro-eioex','pro-eiocr','pro-eiobk'];
	}

	/**
	** WPR Library Button
	*/
	public static function wpr_library_buttons( $module, $controls_manager, $tutorial_url = '' ) {
		if ( empty(get_option('wpr_wl_plugin_links')) ) {
			if ( '' !== $tutorial_url ) {
				$tutorial_link = '<a href="'. esc_url($tutorial_url) .'" target="_blank">'. esc_html__( 'Watch Video Tutorial ', 'wpr-addons' ) .'<span class="dashicons dashicons-video-alt3"></span></a>';
			} else {
				$tutorial_link = '';
			}

			$module->add_control(
	            'wpr_library_buttons',
	            [
					'raw' => '<div class='. $module->get_name() .'><a href="#" target="_blank" data-theme="'. esc_attr(get_template()) .'">'. esc_html__( 'Widget Preview', 'wpr-addons' ) .'</a> <a href="#">'. esc_html__( 'Predefined Styles', 'wpr-addons' ) .'</a></div>'. $tutorial_link,
					'type' => $controls_manager,
				]
	        );
        }
	}

	/**
	** Upgrade to Pro Notice
	*/
	public static function upgrade_pro_notice( $module, $controls_manager, $widget, $option, $condition = [] ) {
		if ( defined('WPR_ADDONS_PRO_VERSION') && wpr_fs()->can_use_premium_code() ) {
			return;
		}

		$url = 'https://royal-elementor-addons.com/?ref=rea-plugin-panel-'. $widget .'-upgrade-pro#purchasepro';

		$module->add_control(
            $option .'_pro_notice',
            [
				'raw' => 'This option is available<br> in the <strong><a href="'. $url .'" target="_blank">Pro version</a></strong> and above.',
				// 'raw' => 'This option is available<br> in the <strong><a href="'. admin_url('admin.php?page=wpr-addons-pricing') .'" target="_blank">Pro version</a></strong>',
				'type' => $controls_manager,
				'content_classes' => 'wpr-pro-notice',
				'condition' => [
					$option => $condition,
				]
			]
        );
	}

	public static function upgrade_expert_notice( $module, $controls_manager, $widget, $option, $condition = [] ) {
		if ( defined('WPR_ADDONS_PRO_VERSION') && wpr_fs()->is_plan( 'expert' ) ) {
			return;
		}

		$url = 'https://royal-elementor-addons.com/?ref=rea-plugin-panel-'. $widget .'-upgrade-expert#purchasepro';

		$module->add_control(
            $option .'_expert_notice',
            [
				'raw' => 'This option is available<br> in the <strong><a href="'. $url .'" target="_blank">Expert version</a></strong>',
				// 'raw' => 'This option is available<br> in the <strong><a href="'. admin_url('admin.php?page=wpr-addons-pricing') .'" target="_blank">Pro version</a></strong>',
				'type' => $controls_manager,
				'content_classes' => 'wpr-pro-notice',
				'condition' => [
					$option => $condition,
				]
			]
        );
	}

	/**
	** Request Feature Section
	*/
	public static function wpr_add_section_request_feature( $module, $raw_html, $tab ) {
		$module->start_controls_section(
			'section_request_new_feature',
			[
				'label' => __( 'Request Feature', 'wpr-addons' ),
				'tab' => $tab,
			]
		);

		$module->add_control(
			'request_new_feature',
			[
				'type' => $raw_html,
				'raw' => __( 'Missing an Option, have a New Widget or any kind of Feature Idea? Please share it with us and lets discuss. <a href="https://royaladdons.frill.co/b/6m4d5qm4/feature-ideas" target="_blank">Request New Feature <span class="dashicons dashicons-star-empty"></span></a>', 'wpr-addons' ),
			]
		);

		$module->end_controls_section(); // End Controls Section
	}

	/**
	** Pro Features List Section
	*/
	public static function pro_features_list_section( $module, $section, $type, $widget, $features ) {
		if ( defined('WPR_ADDONS_PRO_VERSION') && wpr_fs()->can_use_premium_code() ) {
			return;
		}

		if ( '' === $section ) {
			$module->start_controls_section(
				'pro_features_section',
				[
					'label' => 'Pro Features <span class="dashicons dashicons-star-filled"></span>',
				]
			);			
		} else {
			$module->start_controls_section(
				'pro_features_section',
				[
					'label' => 'Pro Features <span class="dashicons dashicons-star-filled"></span>',
					'tab' => $section,
				]
			);
		}


		$list_html = '';

		for ($i=0; $i < count($features); $i++) { 
			$list_html .= '<li>'. $features[$i] .'</li>';
		}

		$module->add_control(
			'pro_features_list',
			[
				'type' => $type,
				'raw' => '<ul>'. $list_html .'</ul>
						  <a href="https://royal-elementor-addons.com/?ref=rea-plugin-panel-pro-sec-'. $widget .'-upgrade-pro#purchasepro" target="_blank">Get Pro version</a>',
				'content_classes' => 'wpr-pro-features-list',
			]
		);

		$module->end_controls_section();
	}
	
	// Add two new functions for handling cookies
    public function get_wishlist_from_cookie() {
        if (isset($_COOKIE['wpr_wishlist'])) {
            return json_decode(stripslashes($_COOKIE['wpr_wishlist']), true);
        } else if ( isset($_COOKIE['wpr_wishlist_'. get_current_blog_id() .'']) ) {
            return json_decode(stripslashes($_COOKIE['wpr_wishlist_'. get_current_blog_id() .'']), true);
        }
        return array();
    }

	// Client IP for form submission
	public static function get_client_ip() {
		$server_ip_keys = [
			'HTTP_CLIENT_IP',
			'HTTP_X_FORWARDED_FOR',
			'HTTP_X_FORWARDED',
			'HTTP_X_CLUSTER_CLIENT_IP',
			'HTTP_FORWARDED_FOR',
			'HTTP_FORWARDED',
			'REMOTE_ADDR',
		];

		foreach ( $server_ip_keys as $key ) {
			$value = self::_unstable_get_super_global_value( $_SERVER, $key );
			if ( $value && filter_var( $value, FILTER_VALIDATE_IP ) ) {
				return $value;
			}
		}

		// Fallback local ip.
		return '127.0.0.1';
	}

	// For get_client_ip
	public static function _unstable_get_super_global_value( $super_global, $key ) {
		if ( ! isset( $super_global[ $key ] ) ) {
			return null;
		}

		if ( $_FILES === $super_global ) {
			$super_global[ $key ]['name'] = sanitize_file_name( $super_global[ $key ]['name'] );
			return $super_global[ $key ];
		}

		return wp_kses_post_deep( wp_unslash( $super_global[ $key ] ) );
	}

	/**
	** Check for New Free Users
	*/
	public static function is_new_free_user() {
		return (!defined('WPR_ADDONS_PRO_VERSION') || !wpr_fs()->can_use_premium_code()) && (intval(get_option('royal_elementor_addons_activation_time')) > 1649247746);
	}
	
	// public static function is_new_free_user2() {
	// 	return (!defined('WPR_ADDONS_PRO_VERSION') || !wpr_fs()->can_use_premium_code()) && (intval(get_option('royal_elementor_addons_activation_time')) > 1670317149);
	// }

	// public static function is_old_pro_user_or_expert() {
	// 	return wpr_fs()->is_plan( 'expert' ) || (wpr_fs()->is_plan( 'pro' ) && (intval(get_option('royal_elementor_addons_pro_activation_time')) < 1680264265));
	// }

	// public static function is_new_pro_user() {
	// 	return wpr_fs()->is_plan( 'pro' ) && (intval(get_option('royal_elementor_addons_pro_activation_time')) > 1680264265);
	// }

	/**
	** HTML Tags Whitelist
	*/
	public static function validate_html_tags_wl( $setting, $default, $tags_whitelist ) {
		$value = $setting;

		if ( ! in_array(strtolower($value), $tags_whitelist) ) {
			$value = $default;
		}

		return $value;
	}

	/**
	 * Validate a submitted control value against an allowlist.
	 *
	 * Elementor SELECT/CHOOSE controls are not server-validated on save, so
	 * dropdown values used in HTML attributes must be checked before output.
	 *
	 * @param mixed  $value   Submitted setting value.
	 * @param array  $allowed Allowed option keys.
	 * @param mixed  $default Fallback when the value is not allowed.
	 * @return mixed
	 */
	public static function validate_option( $value, $allowed, $default = '' ) {
		if ( ! is_scalar( $value ) ) {
			return $default;
		}

		$value = (string) $value;

		if ( ! in_array( $value, $allowed, true ) ) {
			return $default;
		}

		return $value;
	}

	/**
	 * Allowed keys for wpr-animations / wpr-animations-alt controls.
	 *
	 * Includes the free list, or the Pro list when Pro is active, plus "none".
	 *
	 * @return string[]
	 */
	public static function get_allowed_animation_keys() {
		$keys = [ 'none' ];

		if ( ! class_exists( '\WprAddons\Includes\Controls\WPR_Control_Animations' ) ) {
			return $keys;
		}

		foreach ( \WprAddons\Includes\Controls\WPR_Control_Animations::get_animations() as $group ) {
			if ( is_array( $group ) ) {
				$keys = array_merge( $keys, array_map( 'strval', array_keys( $group ) ) );
			}
		}

		return array_values( array_unique( $keys ) );
	}

	/**
	 * Build a hover-animation class from widget settings.
	 *
	 * Animation, size, and timing are checked against their control allowlists
	 * before they are concatenated. Unknown values fall back to safe defaults.
	 *
	 * @param array  $data   Widget or repeater settings.
	 * @param string $object Setting prefix, e.g. "watermark" or "overlay".
	 * @return string Class string. Leading space when an animation is active.
	 */
	public static function build_animation_class( $data, $object ) {
		$class = '';

		if ( ! is_array( $data ) || ! is_string( $object ) || '' === $object ) {
			return $class;
		}

		$object = sanitize_html_class( $object );

		if ( '' === $object ) {
			return $class;
		}

		$animation = self::validate_option(
			$data[ $object . '_animation' ] ?? '',
			self::get_allowed_animation_keys(),
			'none'
		);
		$size = self::validate_option(
			$data[ $object . '_animation_size' ] ?? '',
			[ 'small', 'medium', 'large' ],
			'large'
		);
		$timing = self::validate_option(
			$data[ $object . '_animation_timing' ] ?? '',
			array_keys( self::wpr_animation_timings() ),
			'ease-default'
		);

		if ( 'none' !== $animation ) {
			$class .= ' wpr-' . $object . '-' . $animation;
			$class .= ' wpr-anim-size-' . $size;
			$class .= ' wpr-anim-timing-' . $timing;

			if ( 'yes' === ( $data[ $object . '_animation_tr' ] ?? '' ) ) {
				$class .= ' wpr-anim-transparency';
			}
		}

		return $class;
	}

	/**
	 * Encode square brackets after the text has already been escaped.
	 *
	 * Elementor prints builder HTML through the_content, and do_shortcode()
	 * runs on that HTML, including quoted attribute values. esc_attr() and
	 * esc_html() leave [ and ] intact. The entities have to be applied after
	 * escaping: a later esc_attr() turns them into &amp;#091;.
	 *
	 * Use &#091; / &#093;, not &#91; / &#93;. Elementor element cache renders the
	 * widget from inside do_shortcode(), and unescape_invalid_shortcodes()
	 * turns &#91; back into a raw bracket after the widget callback returns.
	 * do_shortcodes_in_html_tags() itself rewrites &#91; to &#091; so it is not
	 * parsed as a shortcode. The browser still shows [ ] and the input value
	 * still submits the original query.
	 *
	 * @param string $escaped_text Result of esc_attr() or esc_html().
	 * @return string
	 */
	public static function encode_shortcode_brackets( $escaped_text ) {
		return str_replace( [ '[', ']' ], [ '&#091;', '&#093;' ], (string) $escaped_text );
	}

	/**
	 * Strip PHP open/close tags iteratively.
	 *
	 * A single-pass str_replace() can leave overlapping doubled tokens that
	 * recombine into executable tags (e.g. <<??php ... ??>>).
	 *
	 * @param mixed $value Raw user-supplied string.
	 * @return string
	 */
	public static function strip_php_tags( $value ) {
		$value = (string) $value;
		$previous = null;

		while ( $previous !== $value ) {
			$previous = $value;
			$value    = preg_replace( '/<\?(?:php|=)?|\?>/i', '', $value );
		}

		return $value;
	}

	public static function get_all_breakpoints( $type = 'assoc' ) {
		$devices = array(
			'desktop' => __( 'Desktop', 'elementor' ),
		);
	
		if (
			class_exists( '\Elementor\Plugin' ) &&
			isset( \Elementor\Plugin::$instance->breakpoints ) &&
			method_exists( \Elementor\Plugin::$instance->breakpoints, 'get_active_breakpoints' )
		) {
			$active_breakpoints = \Elementor\Plugin::$instance->breakpoints->get_active_breakpoints();
	
			if ( is_array( $active_breakpoints ) ) {
				foreach ( $active_breakpoints as $key => $breakpoint ) {
					if ( 'desktop' === $key ) {
						continue;
					}
	
					$label = '';
	
					if ( is_object( $breakpoint ) && method_exists( $breakpoint, 'get_label' ) ) {
						$label = $breakpoint->get_label();
					}
	
					if ( '' === $label ) {
						$label = ucwords( str_replace( '_', ' ', $key ) );
					}
	
					$devices[ $key ] = $label;
				}
			}
		}
	
		if ( ! isset( $devices['tablet'] ) ) {
			$devices['tablet'] = __( 'Tablet', 'elementor' );
		}
	
		if ( ! isset( $devices['mobile'] ) ) {
			$devices['mobile'] = __( 'Mobile', 'elementor' );
		}
	
		$order = array(
			'widescreen',
			'desktop',
			'laptop',
			'tablet_extra',
			'tablet',
			'mobile_extra',
			'mobile',
		);
	
		$ordered_devices = array();
	
		foreach ( $order as $breakpoint_key ) {
			if ( isset( $devices[ $breakpoint_key ] ) ) {
				$ordered_devices[ $breakpoint_key ] = $devices[ $breakpoint_key ];
			}
		}
	
		foreach ( $devices as $breakpoint_key => $label ) {
			if ( ! isset( $ordered_devices[ $breakpoint_key ] ) ) {
				$ordered_devices[ $breakpoint_key ] = $label;
			}
		}
	
		return ( 'keys' === $type ) ? array_keys( $ordered_devices ) : $ordered_devices;
	}

	/**
	 * Validate a Form Builder webhook URL against SSRF-prone targets.
	 *
	 * @param string $url Raw webhook URL.
	 * @return string|\WP_Error Sanitized URL on success, WP_Error on failure.
	 */
	public static function wpr_validate_webhook_url( $url ) {
		if ( ! is_string( $url ) || '' === trim( $url ) ) {
			return '';
		}

		$url = esc_url_raw( trim( $url ) );
		if ( '' === $url ) {
			return new \WP_Error( 'wpr_webhook_invalid_url', esc_html__( 'Please provide a valid webhook URL.', 'wpr-addons' ) );
		}

		$parsed_url = wp_parse_url( $url );
		if ( ! is_array( $parsed_url ) || empty( $parsed_url['host'] ) ) {
			return new \WP_Error( 'wpr_webhook_invalid_url', esc_html__( 'Please provide a valid webhook URL.', 'wpr-addons' ) );
		}

		$scheme = isset( $parsed_url['scheme'] ) ? strtolower( $parsed_url['scheme'] ) : '';
		if ( ! in_array( $scheme, [ 'http', 'https' ], true ) ) {
			return new \WP_Error( 'wpr_webhook_invalid_scheme', esc_html__( 'Only HTTP(S) webhook URLs are allowed.', 'wpr-addons' ) );
		}

		// Align with wp_safe_remote_* / wp_http_validate_url checks.
		if ( function_exists( 'wp_http_validate_url' ) && false === wp_http_validate_url( $url ) ) {
			return new \WP_Error( 'wpr_webhook_unsafe_url', esc_html__( 'This webhook URL is not allowed.', 'wpr-addons' ) );
		}

		$host = strtolower( $parsed_url['host'] );
		$allowed_hosts = apply_filters( 'wpr_form_builder_allowed_webhook_hosts', [] );
		$allowed_hosts = array_filter( array_map( 'strtolower', (array) $allowed_hosts ) );

		if ( ! empty( $allowed_hosts ) ) {
			$is_allowed_host = false;
			foreach ( $allowed_hosts as $allowed_host ) {
				if ( $host === $allowed_host || ( function_exists( 'str_ends_with' ) && str_ends_with( $host, '.' . $allowed_host ) ) ) {
					$is_allowed_host = true;
					break;
				}
			}

			if ( ! $is_allowed_host ) {
				return new \WP_Error( 'wpr_webhook_host_not_allowed', esc_html__( 'This webhook host is not allowed.', 'wpr-addons' ) );
			}
		}

		if ( self::wpr_is_blocked_remote_host( $host ) ) {
			return new \WP_Error( 'wpr_webhook_blocked_host', esc_html__( 'This webhook URL points to a blocked network address.', 'wpr-addons' ) );
		}

		return $url;
	}

	/**
	 * Whether a remote host resolves to a private/local address.
	 *
	 * @param string $host Hostname or IP.
	 * @return bool
	 */
	public static function wpr_is_blocked_remote_host( $host ) {
		$host = trim( strtolower( (string) $host ) );

		if ( '' === $host ) {
			return true;
		}

		if ( in_array( $host, [ 'localhost', 'localhost.localdomain' ], true ) ) {
			return true;
		}

		$ips = [];

		if ( filter_var( $host, FILTER_VALIDATE_IP ) ) {
			$ips[] = $host;
		} else {
			$ipv4 = @gethostbynamel( $host );
			if ( is_array( $ipv4 ) ) {
				$ips = array_merge( $ips, $ipv4 );
			}

			if ( function_exists( 'dns_get_record' ) ) {
				$ipv6_records = @dns_get_record( $host, DNS_AAAA );
				if ( is_array( $ipv6_records ) ) {
					foreach ( $ipv6_records as $record ) {
						if ( ! empty( $record['ipv6'] ) ) {
							$ips[] = $record['ipv6'];
						}
					}
				}
			}
		}

		$ips = array_unique( array_filter( $ips ) );
		// DNS resolution can be unreliable; don't block solely on empty results.
		if ( empty( $ips ) ) {
			return false;
		}

		foreach ( $ips as $ip ) {
			if ( self::wpr_is_private_or_local_ip( $ip ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Whether an IP is private, reserved, or link-local.
	 *
	 * @param string $ip IP address.
	 * @return bool
	 */
	public static function wpr_is_private_or_local_ip( $ip ) {
		if ( ! filter_var( $ip, FILTER_VALIDATE_IP ) ) {
			return true;
		}

		if ( false === filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE ) ) {
			return true;
		}

		if ( filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6 ) ) {
			$packed = @inet_pton( $ip );
			if ( false === $packed || strlen( $packed ) !== 16 ) {
				return true;
			}

			$first  = ord( $packed[0] );
			$second = ord( $packed[1] );

			// fc00::/7 unique local, fe80::/10 link-local.
			if ( 0xfc === ( $first & 0xfe ) ) {
				return true;
			}

			if ( 0xfe === $first && 0x80 === ( $second & 0xc0 ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Elementor document that is currently rendering.
	 *
	 * @return int
	 */
	public static function wpr_get_current_document_id() {
		$document_id = 0;

		if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->documents ) ) {
			$document = \Elementor\Plugin::$instance->documents->get_current();
			if ( $document && method_exists( $document, 'get_main_id' ) ) {
				$document_id = (int) $document->get_main_id();
			}
		}

		if ( $document_id < 1 ) {
			$document_id = (int) get_the_ID();
		}

		return $document_id;
	}

	/**
	 * Whether this request may write form settings for a document.
	 *
	 * Preview and draft renders must not persist. A published document may
	 * refresh its own post meta. Editor saves require edit access to that post.
	 *
	 * @param int $document_id Elementor document ID.
	 * @return bool
	 */
	public static function wpr_should_persist_form_settings( $document_id ) {
		$document_id = absint( $document_id );
		if ( $document_id < 1 ) {
			return false;
		}

		if ( class_exists( '\Elementor\Plugin' ) ) {
			$plugin = \Elementor\Plugin::$instance;

			if ( isset( $plugin->preview ) && $plugin->preview->is_preview_mode() ) {
				return false;
			}

			if ( isset( $plugin->editor ) && $plugin->editor->is_edit_mode() ) {
				return current_user_can( 'edit_post', $document_id );
			}
		}

		if ( is_preview() ) {
			return false;
		}

		return 'publish' === get_post_status( $document_id );
	}

	/**
	 * Store Form Builder mail settings on the owning document.
	 *
	 * Keys are post meta, not site-global options keyed only by element id.
	 *
	 * @param int   $document_id      Elementor document ID.
	 * @param string $form_id         Elementor element ID.
	 * @param array $instance         Widget settings.
	 * @param bool  $include_referrer Whether to refresh the page URL/title.
	 */
	public static function wpr_save_form_settings( $document_id, $form_id, array $instance, $include_referrer = false ) {
		$document_id = absint( $document_id );
		$form_id     = preg_replace( '/[^A-Za-z0-9]/', '', (string) $form_id );

		if ( $document_id < 1 || '' === $form_id ) {
			return;
		}

		$meta_key = '_wpr_form_settings_' . $form_id;
		$existing = get_post_meta( $document_id, $meta_key, true );
		if ( ! is_array( $existing ) ) {
			$existing = [];
		}

		$webhook           = isset( $instance['webhook_url'] ) ? $instance['webhook_url'] : '';
		$validated_webhook = self::wpr_validate_webhook_url( $webhook );
		if ( is_wp_error( $validated_webhook ) ) {
			$validated_webhook = '';
		}

		$stored = [
			'email_content_type' => ( isset( $instance['email_content_type'] ) && 'plain' === $instance['email_content_type'] ) ? 'plain' : 'html',
			'email_to'           => isset( $instance['email_to'] ) ? sanitize_text_field( $instance['email_to'] ) : '',
			'email_subject'      => isset( $instance['email_subject'] ) ? sanitize_text_field( $instance['email_subject'] ) : '',
			'email_content'      => isset( $instance['email_content'] ) ? wp_kses_post( $instance['email_content'] ) : '',
			'email_to_cc'        => isset( $instance['email_to_cc'] ) ? sanitize_text_field( $instance['email_to_cc'] ) : '',
			'email_to_bcc'       => isset( $instance['email_to_bcc'] ) ? sanitize_text_field( $instance['email_to_bcc'] ) : '',
			'email_from'         => isset( $instance['email_from'] ) ? sanitize_text_field( $instance['email_from'] ) : '',
			'email_from_name'    => isset( $instance['email_from_name'] ) ? sanitize_text_field( $instance['email_from_name'] ) : '',
			'email_reply_to'     => isset( $instance['email_reply_to'] ) ? sanitize_text_field( $instance['email_reply_to'] ) : '',
			'webhook_url'        => $validated_webhook,
			'referrer'           => isset( $existing['referrer'] ) ? esc_url_raw( $existing['referrer'] ) : '',
			'referrer_title'     => isset( $existing['referrer_title'] ) ? sanitize_text_field( $existing['referrer_title'] ) : '',
		];

		// Only persist metadata when the widget actually has the control value.
		// Elementor omits untouched defaults, and storing [] would drop Date/Time/Credit.
		if ( isset( $instance['form_metadata'] ) && is_array( $instance['form_metadata'] ) ) {
			$stored['form_metadata'] = array_map( 'sanitize_key', $instance['form_metadata'] );
		} elseif ( isset( $existing['form_metadata'] ) && is_array( $existing['form_metadata'] ) ) {
			$stored['form_metadata'] = $existing['form_metadata'];
		}

		if ( $include_referrer ) {
			$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/'; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			$stored['referrer'] = esc_url_raw( home_url( $request_uri ) );
			$title_id           = get_the_ID();
			if ( $title_id ) {
				$stored['referrer_title'] = sanitize_text_field( get_the_title( $title_id ) );
			}
		}

		$stored['legacy_cleaned'] = true;

		update_post_meta( $document_id, $meta_key, $stored );

		if ( empty( $existing['legacy_cleaned'] ) ) {
			self::wpr_delete_legacy_form_options( $form_id );
		}
	}

	/**
	 * Remove site-global form options keyed only by element id.
	 *
	 * @param string $form_id Elementor element ID.
	 */
	public static function wpr_delete_legacy_form_options( $form_id ) {
		$form_id = preg_replace( '/[^A-Za-z0-9]/', '', (string) $form_id );
		if ( '' === $form_id ) {
			return;
		}

		$prefixes = [
			'wpr_email_content_type_',
			'wpr_email_to_',
			'wpr_email_subject_',
			'wpr_email_fields_',
			'wpr_cc_header_',
			'wpr_bcc_header_',
			'wpr_email_from_',
			'wpr_email_from_name_',
			'wpr_reply_to_',
			'wpr_meta_keys_',
			'wpr_referrer_',
			'wpr_referrer_title_',
			'wpr_webhook_url_',
		];

		foreach ( $prefixes as $prefix ) {
			delete_option( $prefix . $form_id );
		}
	}

	/**
	 * Load Elementor elements for a document.
	 *
	 * @param int $document_id Post ID.
	 * @return array
	 */
	public static function wpr_get_elementor_elements( $document_id ) {
		$document_id = absint( $document_id );
		$elements    = [];

		if ( $document_id < 1 ) {
			return $elements;
		}

		if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->documents ) ) {
			$document = \Elementor\Plugin::$instance->documents->get( $document_id );
			if ( $document ) {
				$elements = $document->get_elements_data();
			}
		}

		if ( empty( $elements ) || ! is_array( $elements ) ) {
			$raw = get_post_meta( $document_id, '_elementor_data', true );

			if ( is_string( $raw ) && '' !== $raw ) {
				$decoded  = json_decode( $raw, true );
				$elements = is_array( $decoded ) ? $decoded : [];
			} elseif ( is_array( $raw ) ) {
				$elements = $raw;
			}
		}

		return is_array( $elements ) ? $elements : [];
	}

	/**
	 * Find a published document containing a widget, for pages served from cache
	 * before the document id was added to the markup.
	 *
	 * The duplicate count always runs against published posts. A cached id is
	 * not trusted: it can be primed while the real page is still unpublished,
	 * then kept after that page is published.
	 *
	 * @param string $widget_id   Elementor element ID.
	 * @param string $widget_type Expected widget type.
	 * @return int Document ID, or 0.
	 */
	public static function wpr_find_widget_document( $widget_id, $widget_type ) {
		global $wpdb;

		$widget_id = preg_replace( '/[^A-Za-z0-9]/', '', (string) $widget_id );
		if ( '' === $widget_id ) {
			return 0;
		}

		$cache_key = 'wpr_widget_doc_' . md5( $widget_type . '|' . $widget_id );
		delete_transient( $cache_key );

		$like = '%' . $wpdb->esc_like( '"id":"' . $widget_id . '"' ) . '%';

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- a cached document id skips the duplicate check and can point at the wrong form.
		$post_ids = $wpdb->get_col( $wpdb->prepare(
			"SELECT pm.post_id FROM {$wpdb->postmeta} pm
			INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
			WHERE pm.meta_key = '_elementor_data' AND p.post_status = 'publish' AND pm.meta_value LIKE %s
			LIMIT 5",
			$like
		) );

		$document_id = 0;
		$matches     = 0;

		foreach ( (array) $post_ids as $post_id ) {
			if ( self::wpr_get_authorized_widget( $post_id, $widget_id, $widget_type ) ) {
				$document_id = absint( $post_id );
				$matches++;
			}
		}

		// A duplicated element id is ambiguous; the owner check cannot pick safely.
		if ( 1 !== $matches ) {
			return 0;
		}

		return $document_id;
	}

	/**
	 * Find a widget on a document the current visitor is allowed to use.
	 *
	 * Published documents are public. Unpublished documents require read access.
	 *
	 * @param int    $document_id Document post ID.
	 * @param string $widget_id   Elementor element ID.
	 * @param string $widget_type Expected widget type.
	 * @return array|false
	 */
	public static function wpr_get_authorized_widget( $document_id, $widget_id, $widget_type ) {
		$document_id = absint( $document_id );
		$widget_id   = sanitize_text_field( (string) $widget_id );
		$widget_type = sanitize_key( $widget_type );

		if ( $document_id < 1 || '' === $widget_id || ! preg_match( '/^[A-Za-z0-9]+$/', $widget_id ) ) {
			return false;
		}

		$post = get_post( $document_id );
		if ( ! $post ) {
			return false;
		}

		$status = get_post_status( $post );
		if ( 'publish' !== $status ) {
			// Drafts may send mail/webhooks only for users who could publish them anyway.
			if ( ! current_user_can( 'edit_post', $document_id ) || ! current_user_can( 'publish_posts' ) ) {
				return false;
			}
		}

		$elements = self::wpr_get_elementor_elements( $document_id );
		if ( empty( $elements ) ) {
			return false;
		}

		$widget = self::find_widget_in_elements( $elements, $widget_id );
		if ( ! is_array( $widget ) ) {
			return false;
		}

		$found_type = isset( $widget['widgetType'] ) ? $widget['widgetType'] : '';

		// Elementor Pro global widget: the page stores a reference, the settings live in the template.
		if ( 'global' === $found_type && ! empty( $widget['templateID'] ) ) {
			$template_id = absint( $widget['templateID'] );
			if ( 'publish' !== get_post_status( $template_id ) ) {
				return false;
			}

			$template_elements = self::wpr_get_elementor_elements( $template_id );
			$global_widget     = isset( $template_elements[0] ) && is_array( $template_elements[0] ) ? $template_elements[0] : [];
			$global_type       = isset( $global_widget['widgetType'] ) ? $global_widget['widgetType'] : '';

			if ( $widget_type !== $global_type ) {
				return false;
			}

			$global_widget['id'] = $widget_id;

			return $global_widget;
		}

		if ( $widget_type !== $found_type ) {
			return false;
		}

		return $widget;
	}

	/**
	 * Widget settings with Elementor defaults and dynamic tags applied.
	 *
	 * Falls back to the raw saved settings if the widget cannot be instantiated.
	 *
	 * @param int   $document_id Document post ID.
	 * @param array $widget      Elementor element data.
	 * @return array
	 */
	public static function wpr_resolve_widget_display_settings( $document_id, array $widget ) {
		$settings = ( isset( $widget['settings'] ) && is_array( $widget['settings'] ) ) ? $widget['settings'] : [];

		if ( ! class_exists( '\Elementor\Plugin' ) || empty( \Elementor\Plugin::$instance->elements_manager ) ) {
			return $settings;
		}

		if ( empty( $widget['elType'] ) ) {
			$widget['elType'] = 'widget';
		}

		$documents = \Elementor\Plugin::$instance->documents;
		$switched  = false;

		if ( $documents && method_exists( $documents, 'switch_to_document' ) ) {
			$document = $documents->get( absint( $document_id ) );
			if ( $document ) {
				$documents->switch_to_document( $document );
				$switched = true;
			}
		}

		$instance = \Elementor\Plugin::$instance->elements_manager->create_element_instance( $widget );
		if ( $instance && method_exists( $instance, 'get_settings_for_display' ) ) {
			$display = $instance->get_settings_for_display();
			if ( is_array( $display ) && ! empty( $display ) ) {
				$settings = $display;
			}
		}

		if ( $switched && method_exists( $documents, 'restore_document' ) ) {
			$documents->restore_document();
		}

		return $settings;
	}

	/**
	 * Scalar meta key from widget settings.
	 *
	 * @param mixed $key Raw key.
	 * @return string
	 */
	public static function wpr_sanitize_meta_key_setting( $key ) {
		if ( ! is_scalar( $key ) ) {
			return '';
		}

		return sanitize_text_field( trim( (string) $key ) );
	}

	/**
	 * Grid filter AJAX is available to logged-out visitors and only checks the public
	 * front-end nonce, so meta keys in the request cannot be trusted.
	 *
	 * Copy link and custom-field keys from the saved Elementor widget. When the
	 * widget cannot be loaded, those keys are cleared and the request value is not used.
	 *
	 * @param array    $request_settings Settings posted to the filter handler.
	 * @param string[] $widget_types     Widget slugs that may own this request.
	 * @return array
	 */
	public static function wpr_bind_grid_meta_from_widget( $request_settings, array $widget_types ) {
		if ( ! is_array( $request_settings ) ) {
			$request_settings = [];
		}

		$widget_id   = isset( $_POST['wpr_widget_id'] ) ? sanitize_text_field( wp_unslash( $_POST['wpr_widget_id'] ) ) : '';
		$document_id = isset( $_POST['wpr_document_id'] ) ? absint( wp_unslash( $_POST['wpr_document_id'] ) ) : 0;

		if ( '' === $widget_id || ! preg_match( '/^[A-Za-z0-9]+$/', $widget_id ) ) {
			return self::wpr_overlay_saved_grid_meta( $request_settings, null );
		}

		$saved = null;

		foreach ( $widget_types as $widget_type ) {
			$widget_type     = sanitize_key( $widget_type );
			$lookup_document = $document_id;

			if ( $lookup_document < 1 ) {
				$lookup_document = self::wpr_find_widget_document( $widget_id, $widget_type );
			}

			if ( $lookup_document < 1 ) {
				continue;
			}

			$widget = self::wpr_get_authorized_widget( $lookup_document, $widget_id, $widget_type );

			// Drafts and private documents: the shared helper only allows users who can
			// publish. Anyone who can read the document can already see its grid output.
			if ( ! $widget && 'publish' !== get_post_status( $lookup_document ) && current_user_can( 'read_post', $lookup_document ) ) {
				$candidate = self::find_widget_in_elements( self::wpr_get_elementor_elements( $lookup_document ), $widget_id );
				if ( is_array( $candidate ) && $widget_type === ( $candidate['widgetType'] ?? '' ) ) {
					$widget = $candidate;
				}
			}

			if ( ! $widget ) {
				continue;
			}

			$saved = self::wpr_resolve_widget_display_settings( $lookup_document, $widget );
			break;
		}

		return self::wpr_overlay_saved_grid_meta( $request_settings, $saved );
	}

	/**
	 * Overlay saved meta keys onto request grid settings.
	 *
	 * @param array      $request_settings Request settings.
	 * @param array|null $saved_settings   Saved widget settings, or null when unknown.
	 * @return array
	 */
	public static function wpr_overlay_saved_grid_meta( $request_settings, $saved_settings ) {
		$has_saved = is_array( $saved_settings );

		$request_settings['post_link_source'] = ( $has_saved && isset( $saved_settings['post_link_source'] ) && is_scalar( $saved_settings['post_link_source'] ) )
			? sanitize_key( (string) $saved_settings['post_link_source'] )
			: 'post';

		$request_settings['post_link_custom_field_key'] = ( $has_saved && isset( $saved_settings['post_link_custom_field_key'] ) )
			? self::wpr_sanitize_meta_key_setting( $saved_settings['post_link_custom_field_key'] )
			: '';

		$request_settings['order_posts_by_acf'] = ( $has_saved && isset( $saved_settings['order_posts_by_acf'] ) )
			? self::wpr_sanitize_meta_key_setting( $saved_settings['order_posts_by_acf'] )
			: '';

		$saved_by_id = [];

		if ( $has_saved && isset( $saved_settings['grid_elements'] ) && is_array( $saved_settings['grid_elements'] ) ) {
			foreach ( $saved_settings['grid_elements'] as $element ) {
				if ( ! is_array( $element ) ) {
					continue;
				}

				$id = isset( $element['_id'] ) ? sanitize_text_field( (string) $element['_id'] ) : '';
				if ( '' !== $id ) {
					$saved_by_id[ $id ] = $element;
				}
			}
		}

		if ( isset( $request_settings['grid_elements'] ) && is_array( $request_settings['grid_elements'] ) ) {
			foreach ( $request_settings['grid_elements'] as $index => $element ) {
				if ( ! is_array( $element ) ) {
					continue;
				}

				$select = isset( $element['element_select'] ) ? sanitize_key( (string) $element['element_select'] ) : '';
				if ( 'custom-field' !== $select ) {
					$request_settings['grid_elements'][ $index ]['element_custom_field'] = '';
					continue;
				}

				$id            = isset( $element['_id'] ) ? sanitize_text_field( (string) $element['_id'] ) : '';
				$saved_element = ( '' !== $id && isset( $saved_by_id[ $id ] ) ) ? $saved_by_id[ $id ] : null;
				$saved_select  = ( is_array( $saved_element ) && isset( $saved_element['element_select'] ) )
					? sanitize_key( (string) $saved_element['element_select'] )
					: '';

				$request_settings['grid_elements'][ $index ]['element_custom_field'] = ( 'custom-field' === $saved_select )
					? self::wpr_sanitize_meta_key_setting( $saved_element['element_custom_field'] ?? '' )
					: '';
			}
		}

		return $request_settings;
	}

	/**
	 * Form mail settings for a widget that belongs to the given document.
	 *
	 * Prefers post meta written for that document. Falls back to the widget's
	 * saved Elementor settings. Never reads site-global widget-id options.
	 *
	 * @param int    $document_id Document post ID.
	 * @param string $form_id     Elementor element ID.
	 * @return array|false
	 */
	public static function wpr_get_form_mail_settings( $document_id, $form_id ) {
		if ( absint( $document_id ) < 1 ) {
			$document_id = self::wpr_find_widget_document( $form_id, 'wpr-form-builder' );
		}

		$widget = self::wpr_get_authorized_widget( $document_id, $form_id, 'wpr-form-builder' );
		if ( ! $widget ) {
			return false;
		}

		$form_id  = preg_replace( '/[^A-Za-z0-9]/', '', (string) $form_id );
		$stored   = get_post_meta( absint( $document_id ), '_wpr_form_settings_' . $form_id, true );
		$settings = self::wpr_resolve_widget_display_settings( $document_id, $widget );

		$webhook           = isset( $settings['webhook_url'] ) ? $settings['webhook_url'] : '';
		$validated_webhook = self::wpr_validate_webhook_url( $webhook );
		$baseline          = [
			'email_content_type' => ( isset( $settings['email_content_type'] ) && 'plain' === $settings['email_content_type'] ) ? 'plain' : 'html',
			'email_to'           => isset( $settings['email_to'] ) && '' !== $settings['email_to'] ? $settings['email_to'] : get_option( 'admin_email' ),
			'email_subject'      => isset( $settings['email_subject'] ) ? $settings['email_subject'] : '',
			'email_content'      => isset( $settings['email_content'] ) && '' !== $settings['email_content'] ? $settings['email_content'] : '[all-fields]',
			'email_to_cc'        => isset( $settings['email_to_cc'] ) ? $settings['email_to_cc'] : '',
			'email_to_bcc'       => isset( $settings['email_to_bcc'] ) ? $settings['email_to_bcc'] : '',
			'email_from'         => isset( $settings['email_from'] ) ? $settings['email_from'] : '',
			'email_from_name'    => isset( $settings['email_from_name'] ) ? $settings['email_from_name'] : '',
			'email_reply_to'     => isset( $settings['email_reply_to'] ) ? $settings['email_reply_to'] : '',
			'form_metadata'      => ( isset( $settings['form_metadata'] ) && is_array( $settings['form_metadata'] ) ) ? $settings['form_metadata'] : [ 'date', 'time', 'credit' ],
			'referrer'           => '',
			'referrer_title'     => '',
			'webhook_url'        => is_wp_error( $validated_webhook ) ? '' : $validated_webhook,
		];

		if ( is_array( $stored ) ) {
			$string_keys = [
				'email_to',
				'email_subject',
				'email_content',
				'email_to_cc',
				'email_to_bcc',
				'email_from',
				'email_from_name',
				'email_reply_to',
				'referrer',
				'referrer_title',
				'webhook_url',
			];

			foreach ( $string_keys as $key ) {
				if ( empty( $stored[ $key ] ) || ! is_string( $stored[ $key ] ) ) {
					continue;
				}

				// Frontend render stores resolved values. Skip unresolved Elementor tags from an editor save.
				if ( false !== strpos( $stored[ $key ], 'elementor-tag' ) ) {
					continue;
				}

				$baseline[ $key ] = $stored[ $key ];
			}

			if ( isset( $stored['email_content_type'] ) && in_array( $stored['email_content_type'], [ 'html', 'plain' ], true ) ) {
				$baseline['email_content_type'] = $stored['email_content_type'];
			}

			if ( isset( $stored['form_metadata'] ) && is_array( $stored['form_metadata'] ) && ! empty( $stored['form_metadata'] ) ) {
				$baseline['form_metadata'] = $stored['form_metadata'];
			}
		}

		if ( ! is_array( $baseline['form_metadata'] ) ) {
			$baseline['form_metadata'] = [];
		}

		$baseline['email_content_type'] = ( 'plain' === $baseline['email_content_type'] ) ? 'plain' : 'html';

		return $baseline;
	}

	/**
	 * Advanced-filter keys taken from the request.
	 *
	 * Rejects private (underscore-prefixed) meta keys. `_price` is allowed
	 * only when the caller passes $allow_price, and only product queries may
	 * do that. On any other post type the same key is private meta.
	 *
	 * @param string $key         Filter key with the wpr_af_ prefix already removed.
	 * @param bool   $allow_price Whether this query may filter the public product price.
	 * @return bool
	 */
	public static function wpr_is_allowed_filter_key( $key, $allow_price = false ) {
		$key = sanitize_text_field( (string) $key );

		if ( '' === $key ) {
			return false;
		}

		if ( '_price' === $key ) {
			return (bool) $allow_price;
		}

		if ( '_' === $key[0] ) {
			return false;
		}

		return (bool) preg_match( '/^[A-Za-z0-9_\-]+$/', $key );
	}

	/**
	 * Confirm a Mailchimp list id belongs to a published widget before the API key is used.
	 *
	 * @param int    $document_id Document post ID.
	 * @param string $widget_id   Elementor element ID.
	 * @param string $widget_type Expected widget type.
	 * @param string $list_id     Caller-supplied audience id.
	 * @return bool
	 */
	public static function wpr_verify_mailchimp_audience( $document_id, $widget_id, $widget_type, $list_id ) {
		$list_id = sanitize_text_field( (string) $list_id );

		if ( '' === $list_id || 'def' === $list_id || ! preg_match( '/^[A-Za-z0-9]+$/', $list_id ) ) {
			return false;
		}

		if ( absint( $document_id ) < 1 ) {
			$document_id = self::wpr_find_widget_document( $widget_id, $widget_type );
		}

		$widget = self::wpr_get_authorized_widget( $document_id, $widget_id, $widget_type );
		if ( ! $widget ) {
			return false;
		}

		$settings   = ( isset( $widget['settings'] ) && is_array( $widget['settings'] ) ) ? $widget['settings'] : [];
		$configured = isset( $settings['maichimp_audience'] ) ? sanitize_text_field( (string) $settings['maichimp_audience'] ) : '';

		if ( '' === $configured || 'def' === $configured || strlen( $configured ) !== strlen( $list_id ) ) {
			return false;
		}

		return hash_equals( $configured, $list_id );
	}

	/**
	 * Parsed Mailchimp API key, or false when the stored key is missing or malformed.
	 *
	 * @return array{key: string, dc: string}|false
	 */
	public static function wpr_mailchimp_api_parts() {
		$api_key = get_option( 'wpr_mailchimp_api_key', '' );
		$api_key = is_string( $api_key ) ? trim( $api_key ) : '';

		if ( ! preg_match( '/^[0-9a-f]{32}-[a-z]{2}[0-9]{1,2}$/i', $api_key ) ) {
			return false;
		}

		$parts = explode( '-', $api_key, 2 );

		return [
			'key' => $api_key,
			'dc'  => $parts[1],
		];
	}
}