<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Keeps restricted Royal content out of the plain text Elementor stores in post_content.
 *
 * Elementor builds that copy in the editor, where Visibility does not hide elements and
 * Password Protected Content may render its protected body for styling. WordPress then
 * uses post_content for excerpts, REST search, and the search SQL. This class replaces
 * that copy on save and rewrites copies already stored.
 */
class WPR_Restricted_Plain_Text {

	const STATE_OPTION  = 'wpr_restricted_plain_text_v1';
	const CURSOR_OPTION = 'wpr_restricted_plain_text_cursor';
	const LOCK_KEY      = 'wpr_restricted_plain_text_lock';
	const CRON_HOOK     = 'wpr_backfill_restricted_plain_text';

	/**
	 * Post whose public plain text is being built, so excerpt filters do not re-enter it.
	 *
	 * @var int
	 */
	private static $building_post_id = 0;

	/**
	 * Elementor save_plain_text calls currently on the stack.
	 *
	 * @var int
	 */
	private static $plain_text_save_depth = 0;

	/**
	 * @var bool
	 */
	private static $filtering_excerpt = false;

	public function __construct() {
		add_action( 'elementor/db/before_save', [ $this, 'begin_plain_text_save' ] );
		add_action( 'elementor/editor/after_save', [ $this, 'end_plain_text_save' ] );
		add_filter( 'wp_insert_post_data', [ $this, 'filter_plain_text_post_data' ], 99, 2 );

		// Visibility's own excerpt filter covers this while that extension is on.
		add_filter( 'get_the_excerpt', [ $this, 'filter_password_excerpt' ], 99, 2 );

		add_action( 'init', [ $this, 'maybe_backfill' ], 20 );
		add_action( self::CRON_HOOK, [ $this, 'backfill_restricted_plain_text' ] );
	}

	/**
	 * @param int $post_id Post ID.
	 * @return bool
	 */
	public static function is_building_post( $post_id ) {
		return self::$building_post_id > 0 && self::$building_post_id === (int) $post_id;
	}

	public function begin_plain_text_save() {
		self::$plain_text_save_depth++;
	}

	public function end_plain_text_save() {
		self::$plain_text_save_depth = max( 0, self::$plain_text_save_depth - 1 );
	}

	/**
	 * Replace Elementor's plain text before it is written.
	 *
	 * Runs inside save_plain_text()'s wp_update_post(), so the restricted copy
	 * never lands in post_content.
	 *
	 * @param array $data    Slashed post data about to be written.
	 * @param array $postarr Sanitized post data passed to wp_insert_post().
	 * @return array
	 */
	public function filter_plain_text_post_data( $data, $postarr ) {
		if ( self::$building_post_id > 0 || ! $this->is_elementor_plain_text_save() ) {
			return $data;
		}

		$post_id = isset( $postarr['ID'] ) ? (int) $postarr['ID'] : 0;
		if ( $post_id < 1 ) {
			return $data;
		}

		$elements = $this->elements_from_meta( $post_id );
		if ( ! is_array( $elements ) || ! $this->storage_needs_redaction( $elements ) ) {
			return $data;
		}

		try {
			$safe = $this->plain_text_for_storage( $post_id, $elements );
		} catch ( \Throwable $e ) {
			$safe = '';
		}

		$data['post_content'] = wp_slash( $this->encode_plain_text_for_db( $safe ) );

		return $data;
	}

	/**
	 * Password-only pages still need a safe excerpt when Visibility is switched off.
	 * While Visibility is on, its filter rebuilds the excerpt for the current visitor.
	 *
	 * @param string        $excerpt Excerpt text.
	 * @param \WP_Post|null $post    Post object.
	 * @return string
	 */
	public function filter_password_excerpt( $excerpt, $post ) {
		if ( ! $post instanceof \WP_Post ) {
			return $excerpt;
		}

		// Same post is already being flattened. Do not read its stored dump back in.
		if ( self::is_building_post( $post->ID ) ) {
			return '';
		}

		if ( self::$filtering_excerpt || $this->visibility_is_enforced() ) {
			return $excerpt;
		}

		if ( '' !== trim( (string) $post->post_excerpt ) ) {
			return $excerpt;
		}

		$elements = $this->elements_from_meta( $post->ID );
		if ( ! is_array( $elements ) || ! $this->elements_have_password_gate( $elements ) ) {
			return $excerpt;
		}

		$length = (int) apply_filters( 'excerpt_length', 55 );
		if ( $length < 1 ) {
			$length = 55;
		}
		$more = apply_filters( 'excerpt_more', ' ' . '[&hellip;]' );

		self::$filtering_excerpt = true;

		try {
			$plain = $this->plain_text_for_storage( $post->ID, $elements );
		} catch ( \Throwable $e ) {
			$plain = '';
		} finally {
			self::$filtering_excerpt = false;
		}

		if ( ! class_exists( '\WprAddons\Plugin' ) ) {
			return '';
		}

		return \WprAddons\Plugin::trim_excerpt_html( $plain, $length, $more, 'words' );
	}

	public function maybe_backfill() {
		if ( $this->backfill_signature() === get_option( self::STATE_OPTION ) ) {
			return;
		}

		$this->backfill_restricted_plain_text();

		if ( $this->backfill_signature() !== get_option( self::STATE_OPTION ) && ! wp_next_scheduled( self::CRON_HOOK ) ) {
			wp_schedule_single_event( time() + 30, self::CRON_HOOK );
		}
	}

	/**
	 * Rewrite post_content (and plain-text revision snapshots) that already contain restricted text.
	 */
	public function backfill_restricted_plain_text() {
		$signature = $this->backfill_signature();

		if ( $signature === get_option( self::STATE_OPTION ) ) {
			return;
		}

		if ( get_transient( self::LOCK_KEY ) ) {
			return;
		}

		set_transient( self::LOCK_KEY, 1, 2 * MINUTE_IN_SECONDS );

		$urgent = $this->requested_rest_post_id();
		if ( $urgent > 0 ) {
			$this->rewrite_stored_plain_text( $urgent );
		}

		$stored_signature = (string) get_option( self::CURSOR_OPTION . '_sig', '' );
		$cursor           = ( $stored_signature === $signature ) ? (int) get_option( self::CURSOR_OPTION, 0 ) : 0;
		$started          = microtime( true );
		$budget           = ( wp_doing_cron() || $this->is_rest_request() ) ? 20 : 2;

		do {
			$ids = $this->next_post_ids( $cursor, 20 );

			if ( ! $ids ) {
				update_option( self::STATE_OPTION, $signature, true );
				delete_option( self::CURSOR_OPTION );
				delete_option( self::CURSOR_OPTION . '_sig' );
				delete_transient( self::LOCK_KEY );
				return;
			}

			foreach ( $ids as $post_id ) {
				$cursor = (int) $post_id;
				$this->rewrite_stored_plain_text( $cursor );
			}

			update_option( self::CURSOR_OPTION, $cursor, false );
			update_option( self::CURSOR_OPTION . '_sig', $signature, false );
		} while ( ( microtime( true ) - $started ) < $budget );

		delete_transient( self::LOCK_KEY );
	}

	/**
	 * @param int $post_id Post ID.
	 */
	private function rewrite_stored_plain_text( $post_id ) {
		$elements = $this->elements_from_meta( $post_id );
		if ( ! is_array( $elements ) || ! $this->storage_needs_redaction( $elements ) ) {
			return;
		}

		try {
			$safe = $this->plain_text_for_storage( $post_id, $elements );
		} catch ( \Throwable $e ) {
			$safe = '';
		}

		$safe = $this->encode_plain_text_for_db( $safe );
		$this->write_post_content( $post_id, $safe );
		$this->rewrite_revision_plain_text( $post_id, $safe );
	}

	/**
	 * Old revisions keep the previous post_content, which is what leaked.
	 * Elementor restores design from revision meta, not from this column.
	 *
	 * @param int    $post_id Parent post ID.
	 * @param string $safe    Public plain text.
	 */
	private function rewrite_revision_plain_text( $post_id, $safe ) {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- one-time rewrite of leaked plain text.
		$revision_ids = $wpdb->get_col(
			$wpdb->prepare(
				"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'revision' AND post_parent = %d",
				$post_id
			)
		);

		foreach ( (array) $revision_ids as $revision_id ) {
			$revision_id = (int) $revision_id;
			$own         = get_post_meta( $revision_id, '_elementor_data', true );

			// Autosaves carry their own element tree and are rewritten when their ID is reached.
			if ( is_string( $own ) && '' !== $own ) {
				continue;
			}

			$this->write_post_content( $revision_id, $safe );
		}
	}

	/**
	 * @param int    $post_id Post ID.
	 * @param string $safe    Plain text to store.
	 */
	private function write_post_content( $post_id, $safe ) {
		$current_post = get_post( $post_id );
		$current      = ( $current_post instanceof \WP_Post ) ? $current_post->post_content : null;
		if ( is_string( $current ) && $current === $safe ) {
			return;
		}

		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- avoid wp_update_post(), which would snapshot the leaked content into a new revision.
		$wpdb->update(
			$wpdb->posts,
			[ 'post_content' => $safe ],
			[ 'ID' => $post_id ],
			[ '%s' ],
			[ '%d' ]
		);

		clean_post_cache( $post_id );
	}

	/**
	 * @param int   $post_id  Post ID.
	 * @param array $elements Element tree.
	 * @return string
	 */
	private function plain_text_for_storage( $post_id, $elements ) {
		$previous_building      = self::$building_post_id;
		self::$building_post_id = (int) $post_id;

		$previous_post = isset( $GLOBALS['post'] ) ? $GLOBALS['post'] : null;
		$document_post = get_post( $post_id );
		if ( $document_post instanceof \WP_Post ) {
			$GLOBALS['post'] = $document_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- plain text must follow this document, not the request's post.
			setup_postdata( $document_post );
		}

		try {
			return $this->render_plain_text( $this->elements_for_storage( $elements ) );
		} finally {
			self::$building_post_id = $previous_building;

			if ( $previous_post instanceof \WP_Post ) {
				$GLOBALS['post'] = $previous_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
				setup_postdata( $previous_post );
			} else {
				unset( $GLOBALS['post'] );
				wp_reset_postdata();
			}
		}
	}

	/**
	 * @param array $elements Element tree.
	 * @return string
	 */
	private function render_plain_text( $elements ) {
		if ( ! class_exists( '\Elementor\Plugin' ) || empty( \Elementor\Plugin::$instance->db ) ) {
			return '';
		}

		$dynamic_tags = \Elementor\Plugin::$instance->dynamic_tags;
		$parsing_mode = $dynamic_tags->get_parsing_mode();
		$dynamic_tags->set_parsing_mode( \Elementor\Core\DynamicTags\Manager::MODE_REMOVE );

		try {
			$plain = \Elementor\Plugin::$instance->db->get_plain_text_from_data( $elements );
		} finally {
			$dynamic_tags->set_parsing_mode( $parsing_mode );
		}

		return is_string( $plain ) ? $plain : '';
	}

	/**
	 * @param array $elements Element tree.
	 * @return array
	 */
	private function elements_for_storage( $elements ) {
		if ( ! $this->visibility_is_enforced() ) {
			return $elements;
		}

		return $this->strip_conditioned_elements( $elements );
	}

	/**
	 * Drop every element with Visibility turned on, including its children.
	 * One stored copy cannot vary by visitor, role, date, or URL.
	 *
	 * @param array $elements Element tree.
	 * @return array
	 */
	private function strip_conditioned_elements( $elements ) {
		$kept = [];

		foreach ( $elements as $element ) {
			if ( ! is_array( $element ) ) {
				continue;
			}

			$settings = ( isset( $element['settings'] ) && is_array( $element['settings'] ) ) ? $element['settings'] : [];

			if ( ! empty( $settings['wpr_dc_enabled'] ) && 'yes' === $settings['wpr_dc_enabled'] ) {
				continue;
			}

			if ( ! empty( $element['elements'] ) && is_array( $element['elements'] ) ) {
				$element['elements'] = $this->strip_conditioned_elements( $element['elements'] );
			}

			$kept[] = $element;
		}

		return $kept;
	}

	/**
	 * @param array $elements Element tree.
	 * @return bool
	 */
	private function storage_needs_redaction( $elements ) {
		if ( $this->elements_have_widget( $elements, 'wpr-password-protected-content' ) ) {
			return true;
		}

		if ( $this->elements_have_widget( $elements, 'wpr-post-comments' ) ) {
			return true;
		}

		return $this->visibility_is_enforced() && $this->elements_have_enabled_conditions( $elements );
	}

	/**
	 * @param array $elements Element tree.
	 * @return bool
	 */
	private function elements_have_password_gate( $elements ) {
		return $this->elements_have_widget( $elements, 'wpr-password-protected-content' );
	}

	/**
	 * @param array  $elements  Element tree.
	 * @param string $slug_part Widget type substring.
	 * @return bool
	 */
	private function elements_have_widget( $elements, $slug_part ) {
		foreach ( $elements as $element ) {
			if ( ! is_array( $element ) ) {
				continue;
			}

			$type = isset( $element['widgetType'] ) ? $element['widgetType'] : '';
			if ( is_string( $type ) && false !== strpos( $type, $slug_part ) ) {
				return true;
			}

			if ( ! empty( $element['elements'] ) && is_array( $element['elements'] ) && $this->elements_have_widget( $element['elements'], $slug_part ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * @param array $elements Element tree.
	 * @return bool
	 */
	private function elements_have_enabled_conditions( $elements ) {
		foreach ( $elements as $element ) {
			if ( ! is_array( $element ) ) {
				continue;
			}

			$settings = ( isset( $element['settings'] ) && is_array( $element['settings'] ) ) ? $element['settings'] : [];

			if ( ! empty( $settings['wpr_dc_enabled'] ) && 'yes' === $settings['wpr_dc_enabled'] ) {
				return true;
			}

			if ( ! empty( $element['elements'] ) && is_array( $element['elements'] ) && $this->elements_have_enabled_conditions( $element['elements'] ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * @param int $post_id Post ID.
	 * @return array|null
	 */
	private function elements_from_meta( $post_id ) {
		$raw = get_post_meta( $post_id, '_elementor_data', true );
		if ( ! is_string( $raw ) || '' === $raw ) {
			return null;
		}

		$data = json_decode( $raw, true );
		if ( ! is_array( $data ) ) {
			return null;
		}

		if ( isset( $data['elType'] ) ) {
			return [ $data ];
		}

		return $data;
	}

	/**
	 * @param int $cursor Last processed post ID.
	 * @param int $limit  Batch size.
	 * @return int[]
	 */
	private function next_post_ids( $cursor, $limit ) {
		global $wpdb;

		$like_dc       = '%' . $wpdb->esc_like( '"wpr_dc_enabled":"yes"' ) . '%';
		$like_dc_space = '%' . $wpdb->esc_like( '"wpr_dc_enabled": "yes"' ) . '%';
		$like_gate     = '%' . $wpdb->esc_like( 'wpr-password-protected-content' ) . '%';
		$like_comments = '%' . $wpdb->esc_like( 'wpr-post-comments' ) . '%';

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- batched one-time scan for leaked plain text.
		$ids = $wpdb->get_col(
			$wpdb->prepare(
				"SELECT DISTINCT pm.post_id
				FROM {$wpdb->postmeta} pm
				INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
				WHERE pm.meta_key = %s
				AND p.post_status NOT IN ( 'trash', 'auto-draft' )
				AND pm.post_id > %d
				AND ( pm.meta_value LIKE %s OR pm.meta_value LIKE %s OR pm.meta_value LIKE %s OR pm.meta_value LIKE %s )
				ORDER BY pm.post_id ASC
				LIMIT %d",
				'_elementor_data',
				$cursor,
				$like_dc,
				$like_dc_space,
				$like_gate,
				$like_comments,
				$limit
			)
		);

		return array_map( 'intval', (array) $ids );
	}

	/**
	 * Post ID in a REST read such as /wp-json/wp/v2/pages/258, so that copy is
	 * rewritten before this request builds its excerpt or search hit.
	 *
	 * @return int
	 */
	private function requested_rest_post_id() {
		$uri = $this->request_uri();
		if ( '' === $uri || ! preg_match( '#/wp-json/wp/v2/[a-z0-9-]+/(\d+)#', $uri, $matches ) ) {
			return 0;
		}

		return (int) $matches[1];
	}

	/**
	 * @return bool
	 */
	private function is_rest_request() {
		if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
			return true;
		}

		return false !== strpos( $this->request_uri(), '/wp-json/' );
	}

	/**
	 * @return string
	 */
	private function request_uri() {
		if ( empty( $_SERVER['REQUEST_URI'] ) || ! is_string( $_SERVER['REQUEST_URI'] ) ) {
			return '';
		}

		return sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) );
	}

	/**
	 * @return bool
	 */
	private function visibility_is_enforced() {
		return 'on' === get_option( 'wpr-display-conditions', 'on' );
	}

	/**
	 * @return string
	 */
	private function backfill_signature() {
		return $this->visibility_is_enforced() ? 'v1-dc-on' : 'v1-dc-off';
	}

	/**
	 * @return bool
	 */
	private function is_elementor_plain_text_save() {
		if ( self::$plain_text_save_depth > 0 ) {
			return true;
		}

		foreach ( debug_backtrace( DEBUG_BACKTRACE_IGNORE_ARGS, 15 ) as $frame ) {
			if ( isset( $frame['class'], $frame['function'] ) && 'save_plain_text' === $frame['function'] && is_string( $frame['class'] ) && false !== strpos( $frame['class'], 'Elementor' ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Match wp_insert_post() emoji handling for utf8mb3 columns.
	 *
	 * @param string $text Plain text.
	 * @return string
	 */
	private function encode_plain_text_for_db( $text ) {
		global $wpdb;

		$charset = $wpdb->get_col_charset( $wpdb->posts, 'post_content' );
		if ( 'utf8' === $charset || 'utf8mb3' === $charset ) {
			return wp_encode_emoji( $text );
		}

		return $text;
	}
}

new WPR_Restricted_Plain_Text();
