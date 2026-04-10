<?php
/**
 * Extensions REST API pour n8n.
 *
 * - Expose les meta Yoast SEO dans l'API REST (posts et pages)
 * - Permet l'edition des posts via l'API REST (role Editor)
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class N8N_Rest_Extensions {

    /**
     * Meta Yoast a exposer dans l'API REST.
     */
    const YOAST_META_FIELDS = [
        '_yoast_wpseo_focuskw',
        '_yoast_wpseo_focuskw_text',
        '_yoast_wpseo_metadesc',
        '_yoast_wpseo_title',
        '_yoast_wpseo_canonical',
        '_yoast_wpseo_meta-robots-noindex',
        '_yoast_wpseo_meta-robots-nofollow',
        '_yoast_wpseo_schema',
    ];

    public static function init() {
        add_action( 'init', [ __CLASS__, 'expose_yoast_meta' ] );
        add_action( 'init', [ __CLASS__, 'ensure_rest_edit_capability' ] );
    }

    /**
     * Exposer les meta Yoast dans l'API REST pour posts et pages.
     * Permet a n8n de lire/ecrire les champs SEO via GET/PUT /wp-json/wp/v2/posts/<id>
     */
    public static function expose_yoast_meta() {
        $post_types = [ 'post', 'page' ];

        foreach ( self::YOAST_META_FIELDS as $meta_key ) {
            foreach ( $post_types as $post_type ) {
                register_post_meta( $post_type, $meta_key, [
                    'type'          => 'string',
                    'single'        => true,
                    'show_in_rest'  => true,
                    'auth_callback' => function () {
                        return current_user_can( 'edit_posts' );
                    },
                ] );
            }
        }
    }

    /**
     * S'assurer que le user service (Editor) peut editer via REST.
     */
    public static function ensure_rest_edit_capability() {
        $role = get_role( 'editor' );
        if ( ! $role ) {
            return;
        }

        if ( ! $role->has_cap( 'edit_others_posts' ) ) {
            $role->add_cap( 'edit_others_posts' );
        }
        if ( ! $role->has_cap( 'edit_others_pages' ) ) {
            $role->add_cap( 'edit_others_pages' );
        }
    }
}
