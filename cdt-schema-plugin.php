<?php
/**
 * Plugin Name: CDT Schema Markup
 * Description: Adds structured data schema for Cairns Discovery Tours
 * Version: 2.3
 * Author: Muhammad Abdullah
 * Author URI: https://wa.me/923374840228
 */

// Default values
function cdt_get_option($key, $default = '') {
    $options = get_option('cdt_schema_settings', []);
    return isset($options[$key]) ? $options[$key] : $default;
}

// Admin Menu
add_action('admin_menu', 'cdt_add_admin_menu');
function cdt_add_admin_menu() {
    add_menu_page(
        'CDT Schema Settings',
        'CDT Schema',
        'manage_options',
        'cdt-schema',
        'cdt_settings_page',
        'dashicons-star-filled',
        30
    );
}

// Settings Page
function cdt_settings_page() {
    if (isset($_POST['cdt_save_settings']) && check_admin_referer('cdt_settings_save')) {
        $settings = [
            'phone' => sanitize_text_field($_POST['cdt_phone']),
            'street' => sanitize_text_field($_POST['cdt_street']),
            'locality' => sanitize_text_field($_POST['cdt_locality']),
            'postcode' => sanitize_text_field($_POST['cdt_postcode']),
            'lat' => sanitize_text_field($_POST['cdt_lat']),
            'lng' => sanitize_text_field($_POST['cdt_lng']),
            'default_rating' => sanitize_text_field($_POST['cdt_default_rating']),
            'default_reviews' => sanitize_text_field($_POST['cdt_default_reviews']),
            'opening_hours' => sanitize_text_field($_POST['cdt_opening_hours']),
            'closing_hours' => sanitize_text_field($_POST['cdt_closing_hours']),
            'enable_homepage' => isset($_POST['cdt_enable_homepage']),
            'enable_tours' => isset($_POST['cdt_enable_tours']),
            'enable_categories' => isset($_POST['cdt_enable_categories']),
            'enable_breadcrumbs' => isset($_POST['cdt_enable_breadcrumbs']),
        ];
        update_option('cdt_schema_settings', $settings);
        echo '<div class="notice notice-success"><p>✅ Settings saved! Schema is now active on selected pages.</p></div>';
    }
    
    $phone = cdt_get_option('phone', '+61740283567');
    $street = cdt_get_option('street', '33 Hillview Cres');
    $locality = cdt_get_option('locality', 'Whitfield');
    $postcode = cdt_get_option('postcode', '4870');
    $lat = cdt_get_option('lat', '-16.9056739');
    $lng = cdt_get_option('lng', '145.7251436');
    $rating = cdt_get_option('default_rating', '4.9');
    $reviews = cdt_get_option('default_reviews', '355');
    $open = cdt_get_option('opening_hours', '09:00');
    $close = cdt_get_option('closing_hours', '17:00');
    $enable_homepage = cdt_get_option('enable_homepage', true);
    $enable_tours = cdt_get_option('enable_tours', true);
    $enable_categories = cdt_get_option('enable_categories', false);
    $enable_breadcrumbs = cdt_get_option('enable_breadcrumbs', false);
    ?>
    <div class="wrap">
        <h1>⭐ CDT Schema Settings</h1>
        <form method="post">
            <?php wp_nonce_field('cdt_settings_save'); ?>
            
            <h2>Enable Schema On:</h2>
            <table class="form-table">
                <tr>
                    <th>Homepage & About Page</th>
                    <td>
                        <label>
                            <input type="checkbox" name="cdt_enable_homepage" value="1" <?php checked($enable_homepage); ?>>
                            Add LocalBusiness + TravelAgency schema
                        </label>
                    </td>
                </tr>
                <tr>
                    <th>Tour/Product Pages</th>
                    <td>
                        <label>
                            <input type="checkbox" name="cdt_enable_tours" value="1" <?php checked($enable_tours); ?>>
                            Add Product + Tour schema with reviews
                        </label>
                    </td>
                </tr>
                <tr>
                    <th>Category/Location Pages</th>
                    <td>
                        <label>
                            <input type="checkbox" name="cdt_enable_categories" value="1" <?php checked($enable_categories); ?>>
                            Add Organization + AggregateRating schema
                        </label>
                        <p class="description" style="color: #d63638;">⚠️ <strong>Risky:</strong> Only enable if reviews are visible on category pages. May not show stars in Google.</p>
                    </td>
                </tr>
                <tr>
                    <th>Breadcrumbs</th>
                    <td>
                        <label>
                            <input type="checkbox" name="cdt_enable_breadcrumbs" value="1" <?php checked($enable_breadcrumbs); ?>>
                            Add BreadcrumbList schema
                        </label>
                        <p class="description" style="color: #d63638;">⚠️ <strong>Warning:</strong> Disable if Rank Math already adds breadcrumbs (may cause duplicates).</p>
                    </td>
                </tr>
            </table>
            
            <h2>Business Information</h2>
            <table class="form-table">
                <tr>
                    <th>Phone Number</th>
                    <td><input type="text" name="cdt_phone" value="<?php echo esc_attr($phone); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th>Street Address</th>
                    <td><input type="text" name="cdt_street" value="<?php echo esc_attr($street); ?>" class="regular-text" placeholder="33 Hillview Cres"></td>
                </tr>
                <tr>
                    <th>Locality/Suburb</th>
                    <td><input type="text" name="cdt_locality" value="<?php echo esc_attr($locality); ?>" class="regular-text" placeholder="Whitfield"></td>
                </tr>
                <tr>
                    <th>Postcode</th>
                    <td><input type="text" name="cdt_postcode" value="<?php echo esc_attr($postcode); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th>Latitude</th>
                    <td><input type="text" name="cdt_lat" value="<?php echo esc_attr($lat); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th>Longitude</th>
                    <td><input type="text" name="cdt_lng" value="<?php echo esc_attr($lng); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th>Opening Hours</th>
                    <td><input type="time" name="cdt_opening_hours" value="<?php echo esc_attr($open); ?>"></td>
                </tr>
                <tr>
                    <th>Closing Hours</th>
                    <td><input type="time" name="cdt_closing_hours" value="<?php echo esc_attr($close); ?>"></td>
                </tr>
            </table>
            
            <h2>Default Review Settings</h2>
            <table class="form-table">
                <tr>
                    <th>Default Rating</th>
                    <td><input type="text" name="cdt_default_rating" value="<?php echo esc_attr($rating); ?>" placeholder="4.9"></td>
                </tr>
                <tr>
                    <th>Default Review Count</th>
                    <td><input type="text" name="cdt_default_reviews" value="<?php echo esc_attr($reviews); ?>" placeholder="355"></td>
                </tr>
            </table>
            
            <p class="submit">
                <input type="submit" name="cdt_save_settings" class="button button-primary button-hero" value="💾 Save Settings & Apply Schema">
            </p>
        </form>
        
        <div class="notice notice-info">
            <h3>📋 How It Works:</h3>
            <ul>
                <li>✅ Check the boxes above to enable schema on specific page types</li>
                <li>✅ Click "Save Settings & Apply Schema" to activate</li>
                <li>✅ Schema is automatically added to all matching pages</li>
                <li>✅ Edit individual posts/pages to override rating/reviews</li>
                <li>✅ Test your schema: <a href="https://search.google.com/test/rich-results" target="_blank">Google Rich Results Test</a></li>
            </ul>
            <p><strong>Note:</strong> This plugin does NOT add Article schema (Rank Math handles that).</p>
        </div>
    </div>
    <?php
}

add_action('wp_head', 'cdt_add_schema_markup');

function cdt_add_schema_markup() {
    $schemas = [];
    
    // Homepage or About page
    if (cdt_get_option('enable_homepage', true) && (is_front_page() || is_page() && (strpos(get_permalink(), 'about') !== false))) {
        $schemas[] = [
            '@context' => 'https://schema.org',
            '@type' => ['LocalBusiness', 'TravelAgency'],
            'name' => get_bloginfo('name'),
            'url' => home_url('/'),
            'telephone' => cdt_get_option('phone', '+61740283567'),
            'email' => 'bookings@cairnsdiscoverytours.com',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => cdt_get_option('street', '33 Hillview Cres'),
                'addressLocality' => cdt_get_option('locality', 'Whitfield'),
                'addressRegion' => 'QLD',
                'postalCode' => cdt_get_option('postcode', '4870'),
                'addressCountry' => 'AU'
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => cdt_get_option('lat', '-16.9056739'),
                'longitude' => cdt_get_option('lng', '145.7251436')
            ],
            'aggregateRating' => [
                '@type' => 'AggregateRating',
                'ratingValue' => cdt_get_option('default_rating', '4.9'),
                'reviewCount' => cdt_get_option('default_reviews', '355'),
                'bestRating' => '5'
            ],
            'openingHoursSpecification' => [
                [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Monday','Tuesday','Wednesday','Thursday','Friday'],
                    'opens' => cdt_get_option('opening_hours', '09:00'),
                    'closes' => cdt_get_option('closing_hours', '17:00')
                ]
            ]
        ];
    }
    
    // Tour/Product pages - detects /tours/ in URL
    if (cdt_get_option('enable_tours', true) && (is_singular('product') || (is_singular() && strpos(get_permalink(), '/tours/') !== false))) {
        $rating = get_post_meta(get_the_ID(), '_cdt_rating', true) ?: cdt_get_option('default_rating', '4.9');
        $reviews = get_post_meta(get_the_ID(), '_cdt_review_count', true) ?: cdt_get_option('default_reviews', '355');
        $price = get_post_meta(get_the_ID(), '_cdt_price', true) ?: '195.00';
        
        $schemas[] = [
            '@context' => 'https://schema.org',
            '@type' => ['Product', 'Tour'],
            'name' => get_the_title(),
            'description' => get_the_excerpt() ?: wp_trim_words(get_the_content(), 20),
            'brand' => [
                '@type' => 'Organization',
                'name' => get_bloginfo('name')
            ],
            'offers' => [
                '@type' => 'Offer',
                'price' => $price,
                'priceCurrency' => 'AUD',
                'availability' => 'https://schema.org/InStock',
                'url' => get_permalink()
            ],
            'aggregateRating' => [
                '@type' => 'AggregateRating',
                'ratingValue' => $rating,
                'reviewCount' => $reviews,
                'bestRating' => '5'
            ]
        ];
    }
    
    // Category/Location pages
    if (cdt_get_option('enable_categories', false) && (is_category() || is_archive())) {
        $rating = get_term_meta(get_queried_object_id(), '_cdt_rating', true) ?: cdt_get_option('default_rating', '4.9');
        $reviews = get_term_meta(get_queried_object_id(), '_cdt_review_count', true) ?: cdt_get_option('default_reviews', '355');
        
        $schemas[] = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => single_cat_title('', false),
            'url' => get_category_link(get_queried_object_id()),
            'aggregateRating' => [
                '@type' => 'AggregateRating',
                'ratingValue' => $rating,
                'bestRating' => '5',
                'reviewCount' => $reviews
            ]
        ];
    }
    
    // Breadcrumbs (all pages except homepage)
    if (cdt_get_option('enable_breadcrumbs', false) && !is_front_page()) {
        $breadcrumbs = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => 'Home',
                    'item' => home_url('/')
                ]
            ]
        ];
        
        $position = 2;
        if (is_category() || is_single()) {
            $categories = get_the_category();
            if ($categories) {
                $breadcrumbs['itemListElement'][] = [
                    '@type' => 'ListItem',
                    'position' => $position++,
                    'name' => $categories[0]->name,
                    'item' => get_category_link($categories[0]->term_id)
                ];
            }
        }
        
        if (is_singular()) {
            $breadcrumbs['itemListElement'][] = [
                '@type' => 'ListItem',
                'position' => $position,
                'name' => get_the_title(),
                'item' => get_permalink()
            ];
        }
        
        $schemas[] = $breadcrumbs;
    }
    
    // Output all schemas
    foreach ($schemas as $schema) {
        echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>' . "\n";
    }
}

// Add meta box for posts/pages
add_action('add_meta_boxes', 'cdt_add_meta_boxes');
function cdt_add_meta_boxes() {
    add_meta_box('cdt_schema_meta', '⭐ Schema Data', 'cdt_meta_box_callback', ['post', 'page', 'product'], 'side', 'high');
}

function cdt_meta_box_callback($post) {
    wp_nonce_field('cdt_save_meta', 'cdt_meta_nonce');
    $rating = get_post_meta($post->ID, '_cdt_rating', true);
    $reviews = get_post_meta($post->ID, '_cdt_review_count', true);
    $price = get_post_meta($post->ID, '_cdt_price', true);
    ?>
    <p><label><strong>Rating:</strong><br><input type="text" name="cdt_rating" value="<?php echo esc_attr($rating); ?>" placeholder="4.9" style="width:100%"></label></p>
    <p><label><strong>Reviews:</strong><br><input type="text" name="cdt_review_count" value="<?php echo esc_attr($reviews); ?>" placeholder="355" style="width:100%"></label></p>
    <p><label><strong>Price (AUD):</strong><br><input type="text" name="cdt_price" value="<?php echo esc_attr($price); ?>" placeholder="195.00" style="width:100%"></label></p>
    <p><small>Leave empty to use default values from settings.</small></p>
    <?php
}

add_action('save_post', 'cdt_save_meta_box');
function cdt_save_meta_box($post_id) {
    if (!isset($_POST['cdt_meta_nonce']) || !wp_verify_nonce($_POST['cdt_meta_nonce'], 'cdt_save_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    
    if (isset($_POST['cdt_rating'])) update_post_meta($post_id, '_cdt_rating', sanitize_text_field($_POST['cdt_rating']));
    if (isset($_POST['cdt_review_count'])) update_post_meta($post_id, '_cdt_review_count', sanitize_text_field($_POST['cdt_review_count']));
    if (isset($_POST['cdt_price'])) update_post_meta($post_id, '_cdt_price', sanitize_text_field($_POST['cdt_price']));
}

// Remove Article schema from Rank Math/Yoast on non-blog pages
add_filter('rank_math/json_ld', 'cdt_filter_article_schema', 99, 2);
function cdt_filter_article_schema($data, $jsonld) {
    if (is_array($data)) {
        foreach ($data as $key => $schema) {
            if (isset($schema['@type']) && $schema['@type'] === 'Article') {
                // Only keep Article schema on blog posts
                if (!is_singular('post') || strpos(get_permalink(), '/cairns-travel-blog/') === false) {
                    unset($data[$key]);
                }
            }
        }
    }
    return array_values($data);
}

// Also filter Yoast if present
add_filter('wpseo_schema_graph', 'cdt_filter_yoast_article_schema', 99);
function cdt_filter_yoast_article_schema($data) {
    if (is_array($data)) {
        foreach ($data as $key => $schema) {
            if (isset($schema['@type']) && $schema['@type'] === 'Article') {
                if (!is_singular('post') || strpos(get_permalink(), '/cairns-travel-blog/') === false) {
                    unset($data[$key]);
                }
            }
        }
    }
    return array_values($data);
}
