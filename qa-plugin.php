<?php
/*
	Plugin Name: Last Login List
	Plugin URI: https://github.com/Kuddus95/q2a-last-login-list
	Plugin Description: It shows last login time of the users.
	Plugin Version: 1.6
	Plugin Date: 2026-12-15
	Plugin Author: Aman
	Plugin Author URI: https://ask-ans.com
	Plugin License: GPLv2
	Plugin Minimum Question2Answer Version: 1.8
*/

if (!defined('QA_VERSION')) {
	header('Location: ../../');
	exit;
}

qa_register_plugin_module('page', 'qa-last-login-page.php', 'qa_last_login_page', 'Last Login List');
qa_register_plugin_layer('qa-last-login-layer.php', 'Last Login List Menu');
