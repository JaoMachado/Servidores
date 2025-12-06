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
define( 'DB_NAME', 'wordpress_db' );

/** Database username */
define( 'DB_USER', 'irado' );

/** Database password */
define( 'DB_PASSWORD', 'irados' );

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
define( 'AUTH_KEY',         'XcrkdH{{m,[/g<2,6tZ,EA d(oWK?+@03]RXZiOB5jGzaL_NZUu~(Jgu/R*(sdLr' );
define( 'SECURE_AUTH_KEY',  '`I$Ek@8qLMFkiGOv=7R0#OzM!{<#z kE)=1y1L%Gu?Q[T)A[<tTP,}X<xV)B)h?=' );
define( 'LOGGED_IN_KEY',    'G$1z1Mx@aeebolscMk<QAe3S^_(94{Wm_u@<phL(rmJ.eO`:eRv?nj:>W{s1z9hS' );
define( 'NONCE_KEY',        'zPxD4=2{k)kun+LV#~:+v^Y2{L-~NW|9>Z&Ya>D^=AE09eI(V=e4/P)zm~91@N|E' );
define( 'AUTH_SALT',        'l wAf^>DfG3<.NZ7{3HXEqIC;Q9#G+YXta(MZ13+x.hli3TcQxPE6_-]f%A$pEfd' );
define( 'SECURE_AUTH_SALT', 'UPM|yTR^VZ(D p|hll7z0sB^%=)4CAFaDJ*GCIOZpkUx+9rj>1@lPs%oe6*?av.^' );
define( 'LOGGED_IN_SALT',   '^0kvpts>RQr/A>v}w[=w$-`&B!jaXd`R~L1(7npRN:6({BQ#9dX3Q~o(FB,P`+8j' );
define( 'NONCE_SALT',       'kDV,9r4^B>&P-?GufY@&myFE-fw{`YBYZahT;l&6>|PgVltFv?<G*q*YdK|=OUVT' );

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

define( 'WP_HOME', 'http://' . $_SERVER['HTTP_HOST'] . '/wordpress' );
define( 'WP_SITEURL', 'http://' . $_SERVER['HTTP_HOST'] . '/wordpress' );

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
