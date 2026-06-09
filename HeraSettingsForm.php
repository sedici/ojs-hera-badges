<?php

/**
 * @file plugins/generic/hera/BadgesSettingsForm.inc.php
 *
 * Copyright 2024
 * Portal de Revistas de la Universidad Nacional de La Plata
 *  https://revistas.unlp.edu.ar 
 *  https://sedici.unlp.edu.ar
 *
 * @author quedaporhacer
 * 
 * @class BadgesSettingsForm
 * @ingroup plugins_generic_hera
 *
 * @brief Form for journal managers to modify hera plugin options
 */ 

namespace APP\plugins\generic\hera;

use PKP\form\Form;
use PKP\form\validation\FormValidatorCSRF;
use PKP\form\validation\FormValidatorPost;
use APP\template\TemplateManager;


class HeraSettingsForm extends Form {

	/** @var int */
	var $_journalId;

	/** @var object */
	var $_plugin;

	/**
	 * Constructor
	 * @param $plugin BadgesPlugin
	 * @param $journalId int
	 */
	function __construct($plugin, $journalId) {
		$this->_journalId = $journalId;
		$this->_plugin = $plugin;

		parent::__construct($plugin->getTemplateResource('heraSettingsForm.tpl'));

		$this->addCheck(new FormValidatorPost($this));
		$this->addCheck(new FormValidatorCSRF($this));
	}
	/**
	 * Initialize form data.
	 */
	function initData() {
		$this->_data = array(
			'showHeraJournal' => $this->_plugin->getSetting($this->_journalId, 'showHeraJournal'),
			'showHeraArticle' => $this->_plugin->getSetting($this->_journalId, 'showHeraArticle'),
		);
    }

    /**
	 * Assign form data to user-submitted data.
	 */
	function readInputData() {
		$this->readUserVars(array('showHeraJournal'));
		$this->readUserVars(array('showHeraArticle'));
	
    }
    
    /**
	 * Fetch the form.
	 * @copydoc Form::fetch()
	 */
	function fetch($request,$template = NULL, $display = false) {
		$templateMgr = TemplateManager::getManager($request);
		$templateMgr->assign('pluginName', $this->_plugin->getName());
		return parent::fetch($request);
    }
    
    /**
	 * Save settings.
	 */
		/**
	 * @copydoc Form::execute()
	 */


	function execute(...$functionArgs) {
		$plugin =& $this->_plugin;
		$contextId = $this->_journalId;

		$plugin->updateSetting($contextId, 'showHeraJournal', $this->getData('showHeraJournal'), 'string');
		$plugin->updateSetting($contextId, 'showHeraArticle', $this->getData('showHeraArticle'), 'string');

		parent::execute(...$functionArgs);

	}



}

if (!PKP_STRICT_MODE) {
    class_alias('APP\plugins\generic\hera\HeraSettingsForm', '\HeraSettingsForm');
}