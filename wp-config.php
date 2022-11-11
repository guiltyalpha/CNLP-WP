<?php

/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define('DB_NAME', 'cnlpwp_db');

/** Database username */
define('DB_USER', 'root');

/** Database password */
define('DB_PASSWORD', '');

/** Database hostname */
define('DB_HOST', 'localhost');

/** Database charset to use in creating database tables. */
define('DB_CHARSET', 'utf8mb4');

/** The database collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         ':J+vTr{ty5ln q3[h.15#|U]`sG94wSdUn~a9FhW@6dKX6-%v10E1+>pEY`z(nnB');
define('SECURE_AUTH_KEY',  '$HyE4Z5[pd1*suW,cw=pEz:i~}*Y7u,MxxYX48mj8T?|`<rHBQ=7R7}*xDUi*zUf');
define('LOGGED_IN_KEY',    ')Vci:XPwD))Zn>X1U3|avGTa@gb{l~<oYzZ<<#!5QgMbu)z+dw8|/9+RhTc1x|u*');
define('NONCE_KEY',        'Mh@m^N#93ZMPG>vkIXEG]M/ !Xz<0s=I4.XT{}?=.Phm_p(02=H NeV_4rV]a0]^');
define('AUTH_SALT',        'WR&kz{h7`+&`euv]UouU]5&28~x13 qg+_=V!}{)aH/~ci|$_Ru)-Pi14&Ix5dNa');
define('SECURE_AUTH_SALT', 'nOJ$)pU DC_XWWjw4_cYWv0!<iHuK{KiTLMlA,#X5O@K^de`CCIP;W~8I59~qU(c');
define('LOGGED_IN_SALT',   '^N26 h08%NdZWrbw0d5lnv:ypv/U@kw!M^gVek|^g3)Et S;E&_=kKjw@{uWm:w3');
define('NONCE_SALT',       'Sy-Z|ny0Lgc-M|YTF_~v@F_&_eDG_hkLpj8`tWEpDk8Y;G?l_!ljTe{5Sf5(ZmzU');

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'cnlp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
define('WP_DEBUG', false);

/* Add any custom values between this line and the "stop editing" line. */

define('FORCE_SSL_ADMIN', true);
// in some setups HTTP_X_FORWARDED_PROTO might contain 
// a comma-separated list e.g. http,https
// so check for https existence
if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strpos($_SERVER['HTTP_X_FORWARDED_PROTO'], 'https') !== false) {
	$_SERVER['HTTPS'] = 'on';
}

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if (!defined('ABSPATH')) {
	define('ABSPATH', __DIR__ . '/');
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
