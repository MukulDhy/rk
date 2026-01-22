<?php

//Begin Really Simple SSL session cookie settings
@ini_set('session.cookie_httponly', true);
@ini_set('session.cookie_secure', true);
@ini_set('session.use_only_cookies', true);
//END Really Simple SSL
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the
 * installation. You don't have to use the web site, you can
 * copy this file to "wp-config.php" and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * MySQL settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://codex.wordpress.org/Editing_wp-config.php
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
/** The name of the database for WordPress */
define('DB_NAME', 'mywebsite_db_temp');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_HOST', 'localhost');



/** Database Charset to use in creating database tables. */
define('DB_CHARSET', 'utf8mb4');

/** The Database Collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');

/**#@+
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         '6QFXp7><+;fmD}246#{9lGp(v3?_uHVcrk/ }0E`?tb2G{.d uMjnmcOCp@loeP/');
define('SECURE_AUTH_KEY',  'vD)RaCCA3?=gc?C,c{*EI?vV>HXRfwM5{gDK~oMn93W)gmmz:T&aR9<>KAdqe9wF');
define('LOGGED_IN_KEY',    'yq[ARQ8:8LTX]o#C]?tc-63?P9=G+B$&Fp$jk~Hk`TL{@l-MjaVD%n?#4=)3 zz#');
define('NONCE_KEY',        '4yuXc}a{9_Br@cFB<vLzCZqlpf.@M=BE7cBQ(v_2&ny 8`xGxQCenR6``C@3aB~F');
define('AUTH_SALT',        './Bz7x?a+X)5+G?rNYDd,e[ZJXYx~I|)Cp8QoC__A8c+cU0Ni5{iC-!Rf8Cb3@<X');
define('SECURE_AUTH_SALT', '+)zOEd~mJ5xx!=RYsk:Zyr[t]@2.+Az>W4M?!>GH)pvA0iij8*r|>zf* /gEKq.!');
define('LOGGED_IN_SALT',   'I}HGfo_? j tWO~HaQ.P}M;,enDRm9-M&B=aN0f9y}CYODk[zrV6BrM!w~-Af,Y+');
define('NONCE_SALT',       '2m&3pg%)B %T`1J_uy4CjN Pp_>)et1XM+IJvC}R{o96uN7(dF^iia^~VwZc8S>A');

/**#@-*/

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix  = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the Codex.
 *
 * @link https://codex.wordpress.org/Debugging_in_WordPress
 */
define('WP_DEBUG', true);

define( 'WP_MEMORY_LIMIT', '512M' );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', true );
/* That's all, stop editing! Happy blogging. */

/** Absolute path to the WordPress directory. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Sets up WordPress vars and included files. */
require_once(ABSPATH . 'wp-settings.php');
