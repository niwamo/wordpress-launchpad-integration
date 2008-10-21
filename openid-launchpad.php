<?php

/*
Plugin Name: OpenID launchpad
Description: Launchpad-specific OpenID changes for Wordpress
Version: 0.1
Author: Stuart Metcalfe
Author URI: http://launchpad.net/~stuartmetcalfe
*/

define('LAUNCHPAD_PRODUCTION_URL', 'https://login.launchpad.net/');
define('LAUNCHPAD_PRODUCTION_OP',
       'https://login.launchpad.net/+openid');
define('LAUNCHPAD_TESTING_URL', 'https://login.demo.launchpad.net/');
define('LAUNCHPAD_TESTING_OP',
       'https://login.demo.launchpad.net/+openid');
define('LAUNCHPAD_STAGING_URL',
       'https://login.staging.launchpad.net/');
define('LAUNCHPAD_STAGING_OP',
       'https://login.staging.launchpad.net/+openid');

define('LAUNCHPAD_USERPAGE_FORMAT', 'https://launchpad.net/~%s');

add_action('login_form', 'openid_launchpad_wp_login_form');
add_action('wp_authenticate', 'openid_launchpad_wp_authenticate');
add_filter('comments_template', 'openid_launchpad_comment_form', 10);
add_filter('get_comment_author_url', 'openid_launchpad_get_comment_author_url');
//add_action('wp_login', ''); // Use this to sync user with launchpad profile

/**
 * Add the launchpad login button to the login form
 */
function openid_launchpad_wp_login_form() {
  echo '
		<hr />
		<p style="margin-top:2em; text-align:center;">
		  <input type="submit" name="launchpad" value="'.
		    __('Login with Launchpad', 'openid').'" />
		</p>
  ';
}

/**
 * Handle the authentication request for launchpad sign-in
 *
 * @param string $credentials username and password provided in login
 *                            form
 */
function openid_launchpad_wp_authenticate(&$credentials) {
	if (isset($_REQUEST['launchpad'])) {
		openid_start_login(LAUNCHPAD_PRODUCTION_URL, 'login',
                      array('redirect_to' => $_REQUEST['redirect_to']),
                      site_url('/wp-login.php', 'login_post'));
	}
}

/**
 * Display an alternative comments form for better launchpad
 * integration.
 *
 * Looks in the following places (and order):
 *   1. {$current_theme_dir}/launchpad_comments.php
 *   2. {$openid-launchpad_plugin_dir}/launchpad_comments.php
 *   3. The normal comments form
 *
 * @param string $file
 * @return string
 */
function openid_launchpad_comment_form($file) {
  if (file_exists(dirname($file).'/launchpad_comments.php')) {
    return dirname($file).'/launchpad_comments.php';
  } elseif (file_exists(dirname(__FILE__).'/launchpad_comments.php')) {
    return dirname(__FILE__).'/launchpad_comments.php';
  } else {
    return $file;
  }
}

/**
 * Display the user's launchpad user page in comments instead of their
 * launchpad id as the latter doesn't contain any useful data for
 * normal people.
 *
 * @param string $url
 * @return string
 */
function openid_launchpad_get_comment_author_url($url) {
  if (is_comment_openid()) {
    $user = get_userdata_by_various($url);
    if ($user) {
      return sprintf(LAUNCHPAD_USERPAGE_FORMAT, $data['nickname']);
    }
  }
  return $url;
}

?>