<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'Agency' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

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
define( 'AUTH_KEY',         'TzccLb3RiZiJ)#mKoIpdulGdjTtwg$VpKYFF32nMwej|:lwsfTm^6 YXyB6E|YEo' );
define( 'SECURE_AUTH_KEY',  'OX(jE|cc4ynpMkn_<i}^c!w;?<?wF;T3,72^4{G!V`ONvOE60G;)^FEc5sv7lwo1' );
define( 'LOGGED_IN_KEY',    '(bRD@}_%2AjY)U7CH6*yALUbN0Ae1$;t+Z?G6|]I;3T29|[?^.6n{:C{io`4>&);' );
define( 'NONCE_KEY',        'GQ+{qs>x(F1cU5_B ~8IdQ_I;{lGCjg|%gG.j|>/CI+z~62u;$gh#y2.]5RQs];M' );
define( 'AUTH_SALT',        '9HWu?EJa2Nv(}9Rh73r#wp~me9-KjT[*pe`.,ot4/J`3=-EQ{u6(%@l|^|sw($0u' );
define( 'SECURE_AUTH_SALT', 'iCAE7ITNUUxMC)D{YC.n=IOn?N9Fal^.Vt^^c02wMm(bxmdZ6z0ENY|tf]$ :f2p' );
define( 'LOGGED_IN_SALT',   '$fI75s!gw,JsT 9Qr>Uj6k:[A@@d}.BCnq1R$Ph=Qqa/KAAHet om_y87xLRCPJz' );
define( 'NONCE_SALT',       '2rn}?EA[t}I7HxWa5{!Y|`GXL5+HTGL+a,h?J9+tW.z<`B|ocsL=8QLmpy`^/JDx' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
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
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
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
