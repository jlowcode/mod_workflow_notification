<?php

/**
 * Helper for Workflow Notification
 * 
 * @package    Workflow 
 * @subpackage Modules
 * @license        GNU/GPL, see LICENSE.php
 * Workflow Notification is free software. This version may have been modified pursuant
 * to the GNU General Public License, and as distributed it includes or
 * is derivative of works licensed under the GNU General Public License or
 * other free or open source software licenses.
 */

use Joomla\CMS\Factory;

class ModWorkflowNotificationHelper
{
    public static $count = 0;

    public static function getNotifications($params)
    {
        $db = Factory::getContainer()->get('DatabaseDriver');

        JLoader::register('FieldsHelper', JPATH_ADMINISTRATOR . '/components/com_fields/helpers/fields.php');
        $userData = FieldsHelper::getFields('com_users.user', Factory::getApplication()->getIdentity(), true);
        $reqs = json_decode($userData['0']->rawvalue)->requisicoes;

        if ($reqs != null) {
            $li = '';
            foreach ($reqs as $k => $v) {
                $sql = "SELECT COUNT(*) FROM `#__fabrik_lists` WHERE id = {$v->lista};";
                $db->setQuery($sql);

                if(!$db->loadResult()) continue;

                $listParams = self::getListParams($v->lista);
                $li .= "<li class='g-menu-item g-menu-item-type-url g-menu-item-340 '> <a class='g-menu-item-container' href='/{$listParams['listUrl']}' target='_blank' rel='noopener noreferrer'> <span class='g-menu-item-content'><span class='g-menu-item-title'>{$listParams['label']} ({$v->qtd})</span></span></a></li>";
                self::$count += $v->qtd;
            }
            return $li;
        }
        return false;
    }

    public static function getListParams($listId)
    {
        $app = Factory::getApplication();
        $menu = $app->getMenu();

        $url = "index.php?option=com_fabrik&view=list&listid={$listId}";
        $menuLinked = $menu->getItems('link', $url, true);
        $routeList = $menuLinked->route;
        $linkList = (isset($routeList) ? ($routeList . "/?wfl_action=list_requests#eventsContainer") : ($url . "&wfl_action=list_requests#eventsContainer"));

        $listParams['listUrl'] = $linkList;
        $listParams['label'] = $menuLinked->title;

        return $listParams;
    }
}
