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

require_once JPATH_BASE . '/components/com_fabrik/models/list.php';

class ModWorkflowNotificationHelper
{
    /**
     *
     * @param   array  $params An object containing the module parameters
     *
     * @access public
     */
    public static function init($params)
    {
        $notifcations = self::getNotifications($params);

        $style = $notifcations == false ? 'color: #c2c1c1' : 'color: #FF8888';
        $display = $notifcations == false ? 'd-none' : '';


        return "<nav class='g-main-nav' data-g-hover-expand='true'>
                    <ul class='g-toplevel'>
                        <li class='g-menu-item g-menu-item-255 g-menu-item-type-separator g-parent g-standard'>
                            <div class='g-menu-item-container' data-g-menuparent=''> <span class='g-separator g-menu-item-content'>
                                    <span class='g-menu-item-title'><i class='fa-solid fa-bell' style='{$style}'></i></span>
                                </span>
                                <span class='g-menu-parent-indicator {$display}'></span>
                            </div>
                           <ul class='g-dropdown g-dropdown-right g-fade g-inactive {$display}'>
                                <li class='g-dropdown-column'>
                                    <div class='g-grid'>
                                        <div class='g-block size-100'>
                                            <ul class='g-sublevel'>{$notifcations}</ul>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </nav>";
    }

    public static function getNotifications($params)
    {
        $listModel = new FabrikFEModelList();
        JLoader::register('FieldsHelper', JPATH_ADMINISTRATOR . '/components/com_fields/helpers/fields.php');
        $userData = FieldsHelper::getFields('com_users.user', JFactory::getUser(), true);
        $reqs = json_decode($userData['0']->rawvalue)->requisicoes;

        if ($reqs != null) {
            $li = '';
            foreach ($reqs as $k => $v) {
                $listModel->setId($v->lista);
                $tableModel = $listModel->getTable();
                $exist = $tableModel->get('db_table_name');
                $listModel->reset();

                if(!$exist) continue;

                $listParams = self::getListParams($v->lista);
                $li .= "<li class='g-menu-item g-menu-item-type-url g-menu-item-340 '> <a class='g-menu-item-container' href='/{$listParams['listUrl']}' target='_blank' rel='noopener noreferrer'> <span class='g-menu-item-content'><span class='g-menu-item-title'>{$listParams['label']} ({$v->qtd})</span></span></a></li>";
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
