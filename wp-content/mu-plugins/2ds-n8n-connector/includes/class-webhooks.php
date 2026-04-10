<?php
/**
 * Webhooks sortants : ecoute les evenements WordPress
 * et envoie des notifications JSON vers le webhook n8n.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class N8N_Webhooks {

    public static function init() {
        $events = get_option( '2ds_n8n_events', [] );
        if ( ! is_array( $events ) || empty( $events ) ) {
            return;
        }

        // Posts et pages : publish / update / delete
        if ( array_intersect( [ 'post_published', 'page_published', 'post_updated', 'page_updated' ], $events ) ) {
            add_action( 'transition_post_status', [ __CLASS__, 'on_post_status_change' ], 10, 3 );
        }

        if ( in_array( 'post_deleted', $events, true ) ) {
            add_action( 'before_delete_post', [ __CLASS__, 'on_post_delete' ], 10, 2 );
        }

        // Media
        if ( in_array( 'media_uploaded', $events, true ) ) {
            add_action( 'add_attachment', [ __CLASS__, 'on_media_upload' ] );
        }

        // Categories
        if ( in_array( 'category_created', $events, true ) ) {
            add_action( 'created_category', [ __CLASS__, 'on_category_created' ], 10, 2 );
        }

        if ( in_array( 'category_updated', $events, true ) ) {
            add_action( 'edited_category', [ __CLASS__, 'on_category_updated' ], 10, 2 );
        }
    }

    // ------------------------------------------------------------------
    // Handlers
    // ------------------------------------------------------------------

    /**
     * Post/page publie ou mis a jour.
     */
    public static function on_post_status_change( $new_status, $old_status, $post ) {
        // Ignorer les revisions et auto-drafts
        if ( wp_is_post_revision( $post ) || wp_is_post_autosave( $post ) ) {
            return;
        }

        $events   = get_option( '2ds_n8n_events', [] );
        $is_page  = ( $post->post_type === 'page' );
        $is_post  = in_array( $post->post_type, [ 'post' ], true );

        // Publication (draft/pending -> publish)
        if ( $new_status === 'publish' && $old_status !== 'publish' ) {
            if ( $is_post && in_array( 'post_published', $events, true ) ) {
                self::send( 'post_published', self::build_post_payload( $post ) );
            } elseif ( $is_page && in_array( 'page_published', $events, true ) ) {
                self::send( 'page_published', self::build_post_payload( $post ) );
            }
            return;
        }

        // Mise a jour (publish -> publish)
        if ( $new_status === 'publish' && $old_status === 'publish' ) {
            if ( $is_post && in_array( 'post_updated', $events, true ) ) {
                self::send( 'post_updated', self::build_post_payload( $post ) );
            } elseif ( $is_page && in_array( 'page_updated', $events, true ) ) {
                self::send( 'page_updated', self::build_post_payload( $post ) );
            }
        }
    }

    /**
     * Post supprime.
     */
    public static function on_post_delete( $post_id, $post ) {
        if ( ! in_array( $post->post_type, [ 'post', 'page' ], true ) ) {
            return;
        }

        self::send( 'post_deleted', [
            'post_id'   => $post_id,
            'post_type' => $post->post_type,
            'title'     => $post->post_title,
            'slug'      => $post->post_name,
        ] );
    }

    /**
     * Media uploade.
     */
    public static function on_media_upload( $attachment_id ) {
        $attachment = get_post( $attachment_id );
        if ( ! $attachment ) {
            return;
        }

        self::send( 'media_uploaded', [
            'attachment_id' => $attachment_id,
            'title'         => $attachment->post_title,
            'url'           => wp_get_attachment_url( $attachment_id ),
            'mime_type'     => $attachment->post_mime_type,
            'file_size'     => filesize( get_attached_file( $attachment_id ) ) ?: null,
        ] );
    }

    /**
     * Categorie creee.
     */
    public static function on_category_created( $term_id, $tt_id ) {
        $term = get_term( $term_id, 'category' );
        if ( ! $term || is_wp_error( $term ) ) {
            return;
        }

        self::send( 'category_created', [
            'term_id' => $term_id,
            'name'    => $term->name,
            'slug'    => $term->slug,
            'parent'  => $term->parent,
        ] );
    }

    /**
     * Categorie mise a jour.
     */
    public static function on_category_updated( $term_id, $tt_id ) {
        $term = get_term( $term_id, 'category' );
        if ( ! $term || is_wp_error( $term ) ) {
            return;
        }

        self::send( 'category_updated', [
            'term_id' => $term_id,
            'name'    => $term->name,
            'slug'    => $term->slug,
            'parent'  => $term->parent,
        ] );
    }

    // ------------------------------------------------------------------
    // Helpers
    // ------------------------------------------------------------------

    /**
     * Construire le payload standard pour un post/page.
     */
    private static function build_post_payload( $post ) {
        return [
            'post_id'    => $post->ID,
            'post_type'  => $post->post_type,
            'title'      => $post->post_title,
            'slug'       => $post->post_name,
            'status'     => $post->post_status,
            'author'     => get_the_author_meta( 'display_name', $post->post_author ),
            'permalink'  => get_permalink( $post->ID ),
            'excerpt'    => $post->post_excerpt,
            'categories' => wp_get_post_categories( $post->ID, [ 'fields' => 'names' ] ),
            'tags'       => wp_get_post_tags( $post->ID, [ 'fields' => 'names' ] ),
            'modified'   => $post->post_modified_gmt,
        ];
    }

    /**
     * Envoyer un evenement vers le webhook n8n.
     */
    private static function send( $event, $data ) {
        $url    = get_option( '2ds_n8n_webhook_url', '' );
        $secret = get_option( '2ds_n8n_webhook_secret', '' );

        if ( empty( $url ) ) {
            return;
        }

        $payload = [
            'site_url'   => get_site_url(),
            'site_name'  => get_bloginfo( 'name' ),
            'event'      => $event,
            'timestamp'  => current_time( 'c' ),
            'data'       => $data,
        ];

        $response = wp_remote_post( $url, [
            'body'     => wp_json_encode( $payload ),
            'headers'  => [
                'Content-Type'     => 'application/json',
                'X-Webhook-Secret' => $secret,
                'X-WP-Site'        => get_site_url(),
            ],
            'timeout'  => 15,
            'blocking' => false, // Non-bloquant pour ne pas ralentir WordPress
        ] );

        if ( is_wp_error( $response ) ) {
            error_log( '[2DS N8N Connector] Webhook erreur (' . $event . '): ' . $response->get_error_message() );
        }
    }
}
