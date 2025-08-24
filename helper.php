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
use Fabrik\Helpers\Worker;
use Joomla\CMS\MVC\Model;

class ModWorkflowNotificationHelper
{
    public static $count = 0;

    public static function getNotifications($params) {
        JModelLegacy::addIncludePath(JPATH_ROOT . "/components/com_fabrik/models");
        $db = Factory::getContainer()->get("DatabaseDriver");
        $user = Factory::getApplication()->getIdentity();
        $isAdmin = $user->authorise('core.admin');

        if($user->guest || $isAdmin) return;

        $query = $db->getQuery(true);
        $query->select($db->qn(["r.req_id", "r.req_request_type_id", "r.req_list_id", "r.form_Data", "r.req_reviewers_votes", "r.req_owner_id", "r.req_user_id"]))
            ->from($db->qn("#__fabrik_requests", "r"))
            ->join("INNER", $db->qn("#__fabrik_lists", "l") . " ON " . $db->qn("l.id") . " = " . $db->qn("r.req_list_id"))
            ->where($db->qn("r.req_status") . " = " . $db->q("verify"))
            ->where($db->qn("l.published") . " = " . $db->q("1"))
            ->order($db->qn("r.req_list_id"));
        $db->setQuery($query);
        $requests = $db->loadObjectList();

        foreach ($requests as $request) {
            $listModel = Factory::getApplication()->bootComponent('com_fabrik')->getMVCFactory()->createModel("list", "FabrikFEModel");

            $listId = $request->req_list_id;
			$listModel->setId($listId);

			$formParams = $listModel->getFormModel()->getParams();
            $approvalByVote = (bool) $formParams->get("workflow_approval_by_vote");
            $canApproveRequests = !in_array(false, FabrikWorker::getPluginManager()->runPlugins("canApproveRequests", $listModel->getFormModel(), "form", $request));

            if(!$canApproveRequests) continue;

            $data[$listId]++;
            self::$count++;
        }

        return $data;
    }

    public static function getListParams($listId)
    {
        $app = Factory::getApplication();
        $menu = $app->getMenu();

        $url = "index.php?option=com_fabrik&view=list&listid={$listId}";
        $menuLinked = $menu->getItems("link", $url, true);
        $routeList = $menuLinked->route;
        $linkList = (isset($routeList) ? ($routeList . "/?wfl_action=list_requests#eventsContainer") : ($url . "&wfl_action=list_requests#eventsContainer"));

        $listParams["listUrl"] = $linkList;
        $listParams["label"] = $menuLinked->title;

        return $listParams;
    }
}
