<?php

/**
 * @file plugins/generic/hera/HeraPlugin.inc.php
 * 
 * Copyright 2024 
 * Portal de Revistas de la Universidad Nacional de La Plata
 *  https://revistas.unlp.edu.ar 
 *  https://sedici.unlp.edu.ar
 *
 * @author quedaporhacer
 *
 * @class HeraPlugin
 * @ingroup plugins_generic_hera
 *
 * @brief hera plugin class
 */

namespace APP\plugins\generic\hera;

use PKP\plugins\GenericPlugin;
use PKP\plugins\Hook;
use PKP\config\Config;
use PKP\linkAction\LinkAction;
use PKP\linkAction\request\AjaxModal;

use APP\template\TemplateManager;

use APP\plugins\generic\hera\HeraSettingsForm;
use APP\plugins\generic\hera\HeraBlockPlugin;

use PKP\core\JSONMessage;
use Application;


class HeraPlugin extends GenericPlugin {
	/**
	 * Called as a plugin is registered to the registry
	 * @param $category String Name of category plugin was registered to
	 * @return boolean True iff plugin initialized successfully; if false,
	 * 	the plugin will not be registered.
	 */
	function register($category, $path, $mainContextId = NULL) {
		$success = parent::register($category, $path);
		
		if (!Config::getVar('general', 'installed') || defined('RUNNING_UPGRADE')) return true;
		
		$context = $this->getRequest()->getContext();

		if ($success && $this->getEnabled()) {

			$showHeraArticle = $this->getSetting($context->getId(), 'showHeraArticle');
			if ($showHeraArticle == "on"){
				Hook::add('Templates::Article::Details', array($this, 'addHeraArticleLevelMetrics'));
				Hook::add('Templates::Preprint::Details', array($this, 'addHeraArticleLevelMetrics'));
			}
			
			$showHeraJournal = $this->getSetting($context->getId(), 'showHeraJournal');
			if ($showHeraJournal == "on"){
                // Hook fundamental para enganchar nuestro bloque en la categoría 'blocks' de OJS
                Hook::add('PluginRegistry::loadCategory', array($this, 'registerBlockPlugin'));
            }
		}
		return $success;
	}

	function registerBlockPlugin($hookName, $params) {
        $category =& $params[0];
        $plugins =& $params[1];

        // Si OJS está cargando los bloques, le sumamos el nuestro de Hera
        if ($category === 'blocks') {
            $blockPlugin = new HeraBlockPlugin($this);
            $plugins[$blockPlugin->getName()] = $blockPlugin;
        }
        return false;
    }

	/**
	 * Get the plugin display name.
	 * @return string
	 */
	function getDisplayName() {
		return __('plugins.generic.hera.displayName');
	}

	/**
	 * Get the plugin description.
	 * @return string
	 */
	function getDescription() {
		return __('plugins.generic.hera.description');
	}

	/**
	 * Get the publication identifier (DOI) from the template variables
	 * @param $smarty Smarty
	 */
	private function getPubId($smarty) {
		$pubObject = $smarty->getTemplateVars('article') ?? $smarty->getTemplateVars('preprint');
		$doi = $pubObject->getStoredPubId('doi');
		return $doi;
	}

	/**
	 * Add badges to article/preprint landing page
	 * @param $hookName string
	 * @param $params array
	 */
	function addHeraArticleLevelMetrics($hookName, $params) {

		$request = $this->getRequest();
		$context = $request->getContext();

		$smarty =& $params[1];
		$output =& $params[2];

		$doi = $this->getPubId($smarty);
		if (empty($doi)) {
			return false;
		} 

		$smarty->assign('doi', $doi);
		$showHeraArticle = $this->getSetting($context->getId(), 'showHeraArticle');

		if ($showHeraArticle == "on" && !empty($doi)) {
			$smarty->assign("showHeraArticle","true");
		}	

		$output .= $smarty->fetch($this->getTemplateResource('badges.tpl'));
		return false;		

	}
	
	/**
     * NUEVA FUNCIÓN: Añade el widget a la página de inicio de la revista
     * @param $hookName string
     * @param $params array
     */
    /*function addHeraJournalMetrics($hookName, $params) {
        $request = $this->getRequest();
        $context = $request->getContext();

        $smarty =& $params[1];
        $output =& $params[2];

        // Aquí puedes pasar variables específicas de la revista a Smarty si lo necesitas
        // Quiero pasar el issn
		$issn = $context->getData('printIssn') ?? $context->getData('onlineIssn');
		$smarty->assign('issn', $issn);

        // Renderiza una plantilla exclusiva para la revista (ej: journal_widget.tpl)
        $output .= $smarty->fetch($this->getTemplateResource('block.tpl'));
        
        return false;       
    }*/

	/**
	 * @copydoc Plugin::getActions()
	 */
	function getActions($request, $verb) {
		$router = $request->getRouter();
		return array_merge(
			$this->getEnabled()?array(
				new LinkAction(
					'settings',
					new AjaxModal(
						$router->url($request, null, null, 'manage', null, array('verb' => 'settings', 'plugin' => $this->getName(), 'category' => 'generic')),
						$this->getDisplayName()
					),
					__('manager.plugins.settings'),
					null
				),
			):array(),
			parent::getActions($request, $verb)
		);
    }
    

    /**
	 * @copydoc Plugin::manage()
	 */
	function manage($args, $request) {
		switch ($request->getUserVar('verb')) {
			case 'settings':
				$context = $request->getContext();

				$form = new HeraSettingsForm($this, $context->getId());

				if ($request->getUserVar('save')) {
					$form->readInputData();
					if ($form->validate()) {
						$form->execute();
						return new JSONMessage(true);
					}
				} else {
					$form->initData();
				}
				return new JSONMessage(true, $form->fetch($request));
		}
		return parent::manage($args, $request);
	}
}

if (!PKP_STRICT_MODE) {
    class_alias('APP\plugins\generic\hera\HeraPlugin', '\HeraPlugin');
}

?>
