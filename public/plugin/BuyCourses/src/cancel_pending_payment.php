<?php

declare(strict_types=1);

/* For license terms, see /license.txt */

use ChamiloSession as Session;

/**
 * Process payments for the Buy Courses plugin.
 */
require_once '../config.php';

api_block_anonymous_users();

$currentUserId = api_get_user_id();

$productType = (int) $_REQUEST['t'];
$productId = (int) $_REQUEST['i'];

$plugin = BuyCoursesPlugin::create();
$pendingSales = $plugin->getSaleListByUserId($currentUserId, BuyCoursesPlugin::SALE_STATUS_PENDING);

foreach ($pendingSales as $sale) {
    $plugin->cancelSale($sale['id']);
}

header('Location: '.api_get_path(WEB_PLUGIN_PATH).'BuyCourses/index.php');
exit;




