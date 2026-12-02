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
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'koshaorganic_wpdb' );

/** Database username */
define( 'DB_USER', 'koshaorganic_wpdbun' );

/** Database password */
define( 'DB_PASSWORD', 'ko.wp@dbpwd1' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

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
define( 'AUTH_KEY',         'T~H_j>U`&jA&O%cEN>6^MGK6kQTl)P1Fi&!}KQ bTS^+t9e;Mu#16F8 9&:PtC6<' );
define( 'SECURE_AUTH_KEY',  '5LyR5eea]@#iD?34YNb_.16Uuqpi M~`w*06|0k|0rLR^:}OF^cqBBoju YEVq^4' );
define( 'LOGGED_IN_KEY',    '[<twC(T9H({h1Zn>;|A@Cv+4M<D!!Slk23M|uFfF SL_QCQ7!7tlAW>_v4a<.14)' );
define( 'NONCE_KEY',        'POh:qHOeWCo*o)eo-v]LIz^Bm_swMVj6 SyFBvQ.eW6XjX>=cU,k 2aO|Om7c`z-' );
define( 'AUTH_SALT',        'Q~Q.Mp]0=59.(ahVds92z^2(m47&MhK5:av=7_8]U`Sq/3FcyGsu$8M:!3a&7}jG' );
define( 'SECURE_AUTH_SALT', 'V;c7]t7F>oa((F^<=5LAftRrue%9#9q@>{rpGls0_<K-Cz!WE_]e4%<>3],Z?V,7' );
define( 'LOGGED_IN_SALT',   '2=ax;5Kk)88+@n0S^]iZ)!RP3vJq96x]]/rtT4l&pu1,/HfI?c9,JNKyOGOO_}ZI' );
define( 'NONCE_SALT',       'HYdP *^-LvYvIELhJ(ZDw})3GDRozj*Uk(5GuYD8&@u<xoiA3QYcM(aU`N<$u!&}' );

/**#@-*/

/**
 * WordPress database table prefix.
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
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
