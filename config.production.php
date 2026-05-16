<?
// =====================================================
// PRODUCTION CONFIG - bbpasifik.com/tisbbp
// =====================================================
// BEFORE UPLOADING: replace CPANEL_USER with your actual cPanel username
// Example: if cPanel username is "bbpasifi"
//   USER     = "bbpasifi_dbtisbbp"
//   DATABASE = "bbpasifi_dbtisbbp"
//   ROOT_LOCATION = "/home/bbpasifi/public_html/tisbbp"
// =====================================================

define("SERVER",   "localhost");
define("USER",     "CPANEL_USER_dbtisbbp");
define("PASSWORD", "YOUR_DB_PASSWORD");
define("DATABASE", "CPANEL_USER_dbtisbbp");
define("PREFIX","b_");

define('ROOT_PATH', str_replace('\\', '/', dirname(__FILE__)));
define('TCPDF_PATH', ROOT_PATH . '/tcpdf');

define("LOCATION",       "https://bbpasifik.com/tisbbp");
define("LOCSERVER",      "https://bbpasifik.com/tisbbp");
define("ROOT_LOCATION",  "/home/CPANEL_USER/public_html/tisbbp");
define("ADMIN_LOCATION", ROOT_LOCATION."/admin/");
define("REAL_LOCATION",  ROOT_LOCATION."/admin/");
define("IMAGES_LOCATION",ROOT_LOCATION."/images/");
define("BACKUP_LOCATION",ROOT_LOCATION."/backup/");
