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
define( 'DB_NAME', 'Library' );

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
define( 'AUTH_KEY',         'KLUwALzUr#xm2M<}RDVl;VdSpNRUqo<VUe<Y7ul(,>-#/$Z.[vaNuf_o:bXoT.jw' );
define( 'SECURE_AUTH_KEY',  '16AlWWt^7lPifJh,E2L;N~-nPJ$9px$i(cgpf-$WZnF1/,O?,_<8;?lsucFW)H1r' );
define( 'LOGGED_IN_KEY',    'x`kG44>QsC2,:0gUw+PCZWIv<gV!9*Dg(n+q9s:F4qgb=Ki~}45|;V| 7Sk;Ue&O' );
define( 'NONCE_KEY',        'xubwvm)&kNfYks32dvd{p;00uE~CE?zinlEre#:nu4}USb3qmqh38Z?OuVsmh6ct' );
define( 'AUTH_SALT',        'G%pNVP2H_w]c7xTFyNSvrg%X3AI4=NA(IZGa1zNU<m0C->u)vc<^&!I4XHQS4.he' );
define( 'SECURE_AUTH_SALT', '{TIN6y;~uS};#H/Rl=KU>?EXob8w)4efHKre2h};Z~I15vy7BMr{=nTjUl#?pK/?' );
define( 'LOGGED_IN_SALT',   'dO--Jl}St&6Xsi[d838r2N/%lq^@v}5p[ydl`qd@C!lJV#(R4%KZ![e1^[cdOIkM' );
define( 'NONCE_SALT',       '<>.kdy0#Oho,gQ rbS6HIx1Hi$Lyd|gc]e1gk|zLEMOt2IlqHJCCx%MwrrUj5J6;' );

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


define('UPLOADS', 'wp-content/uploads');
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
