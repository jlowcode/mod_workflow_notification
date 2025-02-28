<?php

/**
 * Workflow Notification
 *
 * @version 	4.0.1
 * @author		Jlowcode
 * @copyright	© 2020-2024. All rights reserved.
 * @license 	GNU/GPL v.3 or later.
 */

// No direct access
defined('_JEXEC') or die; 

// Include the syndicate functions only once
require_once JPATH_SITE . '/modules/mod_workflow_notification/helper.php';

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;

HTMLHelper::stylesheet('modules/mod_workflow_notification/tmpl/default.css');

$user = Factory::getUser();
$status = $user->guest;

$notifications = ModWorkflowNotificationHelper::getNotifications($params);

$style = $notifications == false ? 'background-color: #c2c1c1' : 'background-color: rgba(179, 38, 30, 1)';
$display = $notifications == false ? 'd-none' : '';
$count = ModWorkflowNotificationHelper::$count > 99 ? '+99' : ModWorkflowNotificationHelper::$count;

?>

<?php if(!$user->guest) : ?>
    <nav class='g-main-nav' data-g-hover-expand='true'>
        <ul class='g-toplevel'>
            <li class='g-menu-item g-menu-item-255 g-menu-item-type-separator g-parent g-standard'>
                <div class='g-menu-item-container' data-g-menuparent=''> <span class='g-separator g-menu-item-content'>
                        <span class='g-menu-item-title bell-notifications'>
                            <?php echo FabrikHelperHTML::image('bell.png', 'list') ?>
                            <span id="qtn-notifications" style="<?php echo $style ?>"><?php echo $count ?></span>
                        </span>
                    </span>
                    <span class='g-menu-parent-indicator <?php echo $display ?>'></span>
                </div>
                <ul class='g-dropdown g-dropdown-right g-fade g-inactive <?php echo $display ?>'>
                    <li class='g-dropdown-column'>
                        <div class='g-grid'>
                            <div class='g-block size-100'>
                                <ul class='g-sublevel'><?php echo $notifications ?></ul>
                            </div>
                        </div>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>
<?php endif ?>