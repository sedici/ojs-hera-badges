<?php

/**
 * @file plugins/block/hera/HeraBlockPlugin.inc.php
 * 
 * Copyright 2024 
 * Portal de Revistas de la Universidad Nacional de La Plata
 *  https://revistas.unlp.edu.ar 
 *  https://sedici.unlp.edu.ar
 *
 * @author quedaporhacer
 *
 * @class HeraBlockPlugin
 * @ingroup plugins_block_hera
 *
 * @brief hera plugin block
 */

namespace APP\plugins\generic\hera;

use PKP\plugins\BlockPlugin;

class HeraBlockPlugin extends BlockPlugin {
	protected $_parentPlugin;

	/**
	 * Constructor
	 * @param $parentPlugin AnnouncementFeedPlugin
	 */
	public function __construct($parentPlugin) {
		$this->_parentPlugin = $parentPlugin;
		parent::__construct();
	}

	/**
	 * Get the name of this plugin. The name must be unique within
	 * its category.
	 * @return String name of plugin
	 */
	public function getName() {
		return 'HeraBlockPlugin';
	}

	/**
	 * Hide this plugin from the management interface (it's subsidiary)
	 */
	public function getHideManagement() {
		return false;
	}

	/**
	 * Get the plugin display name.
	 * @return string
	 */
	function getDisplayName() {
		return __('plugins.generic.hera.displayNameBlock');
	}

	/**
	 * Get the plugin description.
	 * @return string
	 */
	function getDescription() {
		return __('plugins.generic.hera.descriptionBlock');
	}

	/**
     * @see BlockPlugin::getContents
     */
    public function getContents($templateMgr, $request = null) {
        if (!$request) $request = $this->getRequest();
        $context = $request->getContext();
        if (!$context) return '';

        // Intentamos obtener el ISSN Online
        $issn = $context->getData('onlineIssn');
        
        // Si está vacío, intentamos con el Impreso
        if (empty($issn)) {
            $issn = $context->getData('printIssn');
        }

        // Si la revista no tiene ningún ISSN cargado, ocultamos el bloque
        if (empty($issn)) {
            return '';
        }

        $templateMgr->assign([
            'issn' => $issn,
        ]);

        // Renderiza la plantilla block.tpl que está en tu carpeta de templates
        return $templateMgr->fetch($this->_parentPlugin->getTemplateResource('block.tpl'));
    }

}
?>
