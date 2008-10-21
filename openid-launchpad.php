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

add_action('login_form', 'openid_launchpad_wp_login_form');
add_action('wp_authenticate', 'openid_launchpad_wp_authenticate');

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

?>