<?php

function lightning_save_settings() {

    if (array_search('change_permalink', $_POST['settings']) !== false) {
        lightning_rewrite_permalink();
    }
    if (array_search('delete_hello_dolly', $_POST['settings']) !== false) {
        lightning_delete_hello_dolly();
    }
    if (array_search('activate_akismet', $_POST['settings']) !== false) {
        lightning_activate_akismet();
    }
    if (array_search('disable_user_registration', $_POST['settings']) !== false) {
        lightning_disable_user_registration();
    }
    if (array_search('delete_sample', $_POST['settings']) !== false) {
        lightning_delete_sample_content();
    }

    if (array_search('empty_trash', $_POST['settings']) !== false) {
        lightning_empty_trash();
    }
    if (array_search('delete_default_theme', $_POST['settings']) !== false) {
        lightning_delete_default_theme();
    }

    status_header(202);
    wp_send_json_success(array('message' => 'Settings updated successfully'));
}

add_action('wp_ajax_lightning_save_settings', 'lightning_save_settings');

function lightning_create_choosed_pages() {

    $pages = $_POST['page_names'];

    foreach ($pages as $page) {
        $slug = sanitize_title($page);
        ob_start();
        require_once LIGHTNING_SETUP__PLUGIN_DIR . 'pages/' . $slug . '.php';
        $html = ob_get_clean();
        wp_insert_post(array(
            'post_title' => $page,
            'post_content' => $html,
            'post_status' => 'publish',
            'post_author' => 1,
            'post_type' => 'page'
        ));
    }

    status_header(202);
    wp_send_json_success(array('message' => 'Selected pages created successfully'));
}

add_action('wp_ajax_lightning_create_choosed_pages', 'lightning_create_choosed_pages');

function lightning_install_plugins() {

    $urls = $_POST['plugin_urls'];
    require_once(ABSPATH . 'wp-admin/includes/class-wp-upgrader.php');
    require_once(ABSPATH . 'wp-admin/includes/plugin-install.php');
    $data = array();
    for ($i = 0; $i < count($urls); $i++) {
        $resp = lightning_install_plugin($urls[$i]);
        $data[$resp] = $data[$resp] ++;
    }
    status_header(202);
    wp_send_json_success(array('message' => 'Plugin installed successfully'));
}

add_action('wp_ajax_lightning_install_plugins', 'lightning_install_plugins');

function lightning_install_themes() {

    $urls = $_POST['theme_urls'];
    require_once(ABSPATH . 'wp-admin/includes/class-wp-upgrader.php');
    require_once(ABSPATH . 'wp-admin/includes/theme-install.php');
    $data = array();
    for ($i = 0; $i < count($urls); $i++) {
        $resp = lightning_install_theme($urls[$i]);
        $data[$resp] = $data[$resp] ++;
    }
    status_header(202);
    wp_send_json_success(array('message' => 'Theme successfully installed'));
}

add_action('wp_ajax_lightning_install_themes', 'lightning_install_themes');


/* * ******* create page ******** */

function lightning_create_blank_pages() {
    $page_names = $_POST['page_names'];
    for ($i = 0; $i < count($page_names); $i++) {
        if (!get_page_by_title($page_names[$i])) {
            $post['author'] = get_current_user_id();
            $post['post_type'] = 'page';
            $post['post_title'] = $page_names[$i];
            $post['post_status'] = 'publish';
            $sf[] = wp_insert_post($post);
        }
    }
    status_header(202);
    wp_send_json_success(array('message' => 'Blank pages created sucessfully'));
}

add_action('wp_ajax_lightning_create_blank_pages', 'lightning_create_blank_pages');


/* * ******* create category ******** */

function lightning_create_categories() {
    $category_names = $_POST['category_names'];
    for ($i = 0; $i < count($category_names); $i++) {
        if (0 == get_cat_ID('Uncategorized'))
            wp_create_category($category_names[$i]);
        else {
            $arg = array('cat_ID' => get_cat_ID('Uncategorized'), 'cat_name' => $category_names[$i]);
            wp_insert_category($arg);
        }
    }
    status_header(202);
    wp_send_json_success(array('message' => 'Categories created sucessfully'));
}

add_action('wp_ajax_lightning_create_categories', 'lightning_create_categories');

function lightning_create_content() {

    $content = $_POST['content'];

    // Call set_include_path() as needed to point to your client library.
    require_once ( LIGHTNING_SETUP__PLUGIN_DIR . 'google-api-php-client/src/Google_Client.php');
    require_once ( LIGHTNING_SETUP__PLUGIN_DIR . 'google-api-php-client/src/contrib/Google_YouTubeService.php');

    $arr = explode(',', $content['keywords']);

    foreach ($arr as $single_word) {
        /* Set $DEVELOPER_KEY to the "API key" value from the "Access" tab of the
          Google APIs Console <http://code.google.com/apis/console#access>
          Please ensure that you have enabled the YouTube Data API for your project. */
        $DEVELOPER_KEY = 'AIzaSyDOkg-u9jnhP-WnzX5WPJyV1sc5QQrtuyc';

        $client = new Google_Client();
        $client->setDeveloperKey($DEVELOPER_KEY);

        $youtube = new Google_YoutubeService($client);

        try {
            $searchResponse = $youtube->search->listSearch('id,snippet', array(
                'q' => $single_word,
                'maxResults' => 1,
            ));

            $videos = '';
            $channels = '';
            $video_id = '';
            foreach ($searchResponse['items'] as $searchResult) {
                switch ($searchResult['id']['kind']) {
                    case 'youtube#video':
                        $video_id = $searchResult['id']['videoId'];
                        $videos .= sprintf('<li>%s (%s)</li>', $searchResult['snippet']['title'], $searchResult['id']['videoId'] . "<a href=http://www.youtube.com/watch?v=" . $searchResult['id']['videoId'] . " target=_blank>   Watch This Video</a>");
                        break;
                    case 'youtube#channel':
                        $channels .= sprintf('<li>%s (%s)</li>', $searchResult['snippet']['title'], $searchResult['id']['channelId']);
                        break;
                }
            }
        } catch (Google_ServiceException $e) {
            $htmlBody .= sprintf('<p>A service error occurred: <code>%s</code></p>', htmlspecialchars($e->getMessage()));
        } catch (Google_Exception $e) {
            $htmlBody .= sprintf('<p>An client error occurred: <code>%s</code></p>', htmlspecialchars($e->getMessage()));
        }


        $post_content = '';
        if ($content['yt_video'] == 'Yes') {
            $post_content = '<iframe width="560" height="315" src="//www.youtube.com/embed/' . $video_id . '" frameborder="0" allowfullscreen></iframe>';
        }

        $post = array(
            'post_title' => $single_word,
            'post_content' => $post_content,
            'post_status' => 'publish',
            'post_author' => 1,
            'post_type' => $content['post_type']
        );

        // Insert the post into the database
        $id = wp_insert_post($post);
    }
    status_header(202);
    wp_send_json_success(array('message' => 'Content created sucessfully'));
}

add_action('wp_ajax_lightning_create_content', 'lightning_create_content');

function lightning_activate_plugin() {

    $key = $_POST['activation_key'];
    $email = $_POST['activation_email'];

    $args = array(
        'request' => 'activation',
        'email' => $email,
        'product_id' => LIGHTNING_PRODUCT_ID,
        'secret_key' => LIGHTNING_SECRET_KEY,
        'licence_key' => $key
    );
    $base_url = add_query_arg('wc-api', 'software-api', LIGHTNING_BASE_URL);
    $url = $base_url . '&' . http_build_query($args);
    $response = wp_remote_get($url);

    $data = json_decode(wp_remote_retrieve_body($response), true);

    if (intval($data['code']) >= 100 && intval($data['code']) <= 105) {
        wp_send_json_error(array('message' => $data['error']));
    } else {
        update_option('lightning_plugin_activated', 1);
        update_option('lightning_license_code', $key);
        update_option('lightning_activation_email', $email);
        wp_send_json_success();
    }
}

add_action('wp_ajax_lightning_activate_plugin', 'lightning_activate_plugin');
