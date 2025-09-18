<?php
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
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'i6399619_wp2' );

/** MySQL database username */
define( 'DB_USER', 'i6399619_wp2' );

/** MySQL database password */
define( 'DB_PASSWORD', 'E.gLqMQNCyBDY5dgcFi27' );

/** MySQL hostname */
define( 'DB_HOST', 'localhost' );

/** Database Charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The Database Collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         'WWDXHa65DADC5280SZjjU43w5mxDjnr64sPkvHmqK2UDVD8yq8r0gjHiuaeOl7aS');
define('SECURE_AUTH_KEY',  'M2lycTIDo1B6Hxt9g87JBYagmrsTrxk31dBffaEvcKTP6P0Lo2XttiCvyG6gYjfF');
define('LOGGED_IN_KEY',    '6vaptVsEJJuXHqzlw1BX49RBlDBeex6gJKTD1gxpcUVpOQBDT1OBGjXi9CRrKQZp');
define('NONCE_KEY',        'e5opxv31ncC4uE3kL4IZo5PppN6ulUDaPbPaRn0nxly83Xrq1sUwdsp6ADFvEanI');
define('AUTH_SALT',        'AG41jNwh58Lbpw1FW9msBShd1jypGt4Nwx78vFc2GRBGGT0Ko68fxdSlUenUsssE');
define('SECURE_AUTH_SALT', '335w4TuaAnOWeXlD9zN2BNXOwkK3Arf83muQKqCwYmUn7t3zDcfxzzVe6Sp8cO1b');
define('LOGGED_IN_SALT',   'iSDAIAg0Gaaoztwr5BKegFK8sMV6FUlQ8fEQdBLdOEFSEAEeLkU0ReeVYDz6OQ8E');
define('NONCE_SALT',       'BZPHgxVDo0RRde2VKrsRCo8jGEtd4BskcqBqgarptgnBqjwYPfhun9BNUr5S0twv');

/**
 * Other customizations.
 */
define('FS_METHOD','direct');
define('FS_CHMOD_DIR',0755);
define('FS_CHMOD_FILE',0644);
define('WP_TEMP_DIR',dirname(__FILE__).'/wp-content/uploads');

/**
 * Turn off automatic updates since these are managed externally by Installatron.
 * If you remove this define() to re-enable WordPress's automatic background updating
 * then it's advised to disable auto-updating in Installatron.
 */
define('AUTOMATIC_UPDATER_DISABLED', true);


/**#@-*/

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';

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
define( 'WP_DEBUG', true );

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
