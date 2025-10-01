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
define( 'DB_NAME', 'wordpress' );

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
define( 'AUTH_KEY',         '2RkFk%S=s[x}u$N06?tPIRq4~Un[^l6n~`b.YZP3y:4PeTY-0>xyRB~W6]Z?^RhE' );
define( 'SECURE_AUTH_KEY',  'nJa&}WoZkCbmnVOcB3m?Lk{0*@(YhG=k~7RTc7>`QULFuw43J$$]+H&,O(Z]?KKB' );
define( 'LOGGED_IN_KEY',    'C+@b8:4G,x<?zhnn}1>Z.E47<*Bl0ascYUi.[4>[@78f7=-.>a:QuvYl%pm% gi^' );
define( 'NONCE_KEY',        'PL#kAF8Pc,}|1<1cZ$~j=FF{bMH+fsWZ6/K6xz h=]`~DHq^&M1^9QbC9qKbR*L<' );
define( 'AUTH_SALT',        '9j4%CoyZ2R`z?r*A2<:f)FtXISx|;&(fg7$eJQ^v.B<dZ<^t!;)f1f1s,_h2Y*.8' );
define( 'SECURE_AUTH_SALT', '|t#WF&hjQ7^%>8ULuvs<diEzA@f=@EEv:([Km>IF;4S]?b4d[/FMoytk#4{d pin' );
define( 'LOGGED_IN_SALT',   '7z(ye%s:5Jm$U~XKHT;:WHy)_BM#~+r`ZEN5|0sXI;I.$CTgB<T?] xSzgB}+:B~' );
define( 'NONCE_SALT',       'FE2#g+5EVBBCPj=S(LSYx WHXG(|Sw7[n0x<{Z46u0!8x13#AtTwPbED@|gUaFG2' );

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
