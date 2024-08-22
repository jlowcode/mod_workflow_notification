<?php
/**
 * Workflow Notification! Module Entry Point
 * @package    Workflow 
 * @subpackage Modules
 * @license    GNU/GPL, see LICENSE.php
 * Workflow Notification. This version may have been modified pursuant
 * to the GNU General Public License, and as distributed it includes or
 * is derivative of works licensed under the GNU General Public License or
 * other free or open source software licenses.
 */

// No direct access
defined('_JEXEC') or die;
// Include the syndicate functions only once
require_once dirname(__FILE__) . '/helper.php';
use Joomla\CMS\Factory;
$user = Factory::getUser();
$status = $user->guest;

$notification = $user->guest == 1 ? '<div></div>' : ModWorkflowNotificationHelper::init($params);
require JModuleHelper::getLayoutPath('mod_workflow_notification');