<?php

namespace Kanboard\Plugin\BusyBee;

use Kanboard\Core\Plugin\Base;
use Kanboard\Core\Security\Role;
use Kanboard\Plugin\BusyBee\Helper\BusyBeeHelper;
use Kanboard\Plugin\BusyBee\Model\AnswerModel;

class Plugin extends Base
{
    public function initialize()
    {
        $this->container['busyBeeAnswerModel'] = function ($c) {
            return new AnswerModel($c);
        };

        $this->helper->register('busyBee', BusyBeeHelper::class);

        $this->applicationAccessMap->add('SettingsController', '*', Role::APP_ADMIN);

        $this->hook->on('template:layout:css', array('template' => 'plugins/BusyBee/Assets/css/busybee.css'));
        $this->hook->on('template:layout:js', array('template' => 'plugins/BusyBee/Assets/js/busybee.js'));

        // Pretty URL. The query-string form (?controller=SettingsController&action=index&plugin=BusyBee) still works.
        $this->route->addRoute('/settings/busybee', 'SettingsController', 'index', 'BusyBee');

        // SortaFolders renders these two hooks where the question bar goes, so with it the bar also shows above its
        // folder page and its My projects, My tasks and My subtasks pages. A build without the hooks never renders them.
        $this->template->hook->attach('template:sortafolders:folder:before-tabs', 'BusyBee:hook/bar');
        $this->template->hook->attach('template:sortafolders:dashboard:before-tabs', 'BusyBee:hook/bar');
        $this->template->hook->attach('template:config:sidebar', 'BusyBee:hook/config_sidebar');

        // One KanDo action per question the admin left on, so the questions stay reachable with the bar hidden. Each opens the
        // question's answer on the Overview page. Without KanDo nothing calls this.
        $this->hook->on('kando:commands', function (array $user, $projectId) {
            $bee = $this->helper->busyBee;
            $texts = $bee->questionTexts();
            $commands = array();

            foreach ($bee->questions('overview') as $key) {
                $commands[] = array(
                    'id' => 'busybee.'.$key,
                    // t() escapes for HTML and KanDo shows the text as plain text, so undo it.
                    'title' => html_entity_decode($texts[$key][0], ENT_QUOTES, 'UTF-8'),
                    'group' => 'BusyBee',
                    'icon' => $bee->iconKey('question'),
                    'url' => $bee->questionUrl($key),
                    'keywords' => array('busybee', 'question', 'answer', html_entity_decode($texts[$key][1], ENT_QUOTES, 'UTF-8')),
                );
            }

            if ($this->userSession->isAdmin()) {
                $commands[] = array(
                    'id' => 'busybee.settings',
                    'title' => t('BusyBee settings'),
                    'group' => 'BusyBee',
                    'icon' => 'cog',
                    'url' => $this->helper->url->to('SettingsController', 'index', array('plugin' => 'BusyBee')),
                    'keywords' => array('busybee', 'questions', 'icons', 'hide'),
                );
            }

            return $commands;
        });

        // The question bar as one row for an interface that draws the dashboard itself. A click goes to the same page
        // with ask=<key>, and the interface asks for the row again to show the answer. Without one, nothing calls this.
        $this->hook->on('kanbox:dashboard:top', function (array $user, $page) {
            $bee = $this->helper->busyBee;
            $hidden = $bee->hiddenProjectIds();
            $scope = array_diff_key($bee->projects((int) $user['id']), array_flip($hidden));
            $ask = $bee->build($page, $scope, $bee->mine($page, (int) $user['id']));

            if ($ask === null) {
                return array();
            }

            return array(array(
                'key' => 'busybee_ask',
                'template' => 'BusyBee:ask',
                'params' => array(
                    'ask' => $ask,
                    'url_params' => $bee->linkParams(array('user_id' => (int) $user['id'])),
                    'ask_controller' => 'DashboardController',
                    'ask_action' => $page === 'overview' ? 'show' : $page,
                ),
            ));
        });
    }

    /**
     * Runs after every plugin's initialize(), so it can tell whether SortaFolders is really on. On core's Overview, My projects,
     * My tasks and My subtasks pages the bar goes above the page content. Core's pages share one layout with no hook there, so
     * BusyBee ships a copy of it. SortaFolders ships its own copy of the same layout and renders the hooks below. BusyBee leaves the
     * layout alone only when SortaFolders is loaded and on: SortaFolders turns itself off on a database it has no schema for, and then
     * nothing else would render the bar.
     */
    public function onStartup()
    {
        if (! isset($this->container['sortaFolderModel'])) {
            $this->template->setTemplateOverride('dashboard/layout', 'BusyBee:dashboard/layout');
        }
    }

    public function getPluginName()
    {
        return 'BusyBee';
    }

    public function getPluginDescription()
    {
        return t('Ten one-click questions about your tasks on Overview, My projects, My tasks and My subtasks');
    }

    public function getPluginAuthor()
    {
        return 'Christefano Reyes';
    }

    public function getPluginVersion()
    {
        return '1.0.3';
    }

    public function getPluginHomepage()
    {
        return '';  // set when the plugin has a published home
    }

    public function getCompatibleVersion()
    {
        return '>=1.2.54';
    }
}
