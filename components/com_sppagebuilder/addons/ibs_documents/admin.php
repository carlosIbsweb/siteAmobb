<?php
/**
* @package SP Page Builder
* @author JoomShaper http://www.joomshaper.com
* @copyright Copyright (c) 2010 - 2016 JoomShaper
* @license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPLv2 or later
*/
//no direct accees
defined ('_JEXEC') or die ('restricted aceess');

SpAddonsConfig::addonConfig(
	array(
		'type'=>'repeatable',
		'addon_name'=>'ibs_documents',
		'category'=>'IBS',
		'title'=>JText::_('IBS Documentos'),
		'desc'=>JText::_('-'),
		'attr'=>array(
			'general' => array(

				'title'=>array(
					'type'=>'text',
					'title'=>JText::_('Título'),
					'desc'=>JText::_(''),
					'std'=> ''
				),
				'docType'=>array(
					'type'=>'select',
					'title'=>JText::_('Formato'),
					'desc'=>JText::_('Formato de exibição do PDF'),
					'values'=>array(
						'docAuto'=>JText::_('Auto'),
						'docNormal'=>JText::_('Normal'),
					),
					'std'=>'docAuto',
				),

				//repeatable
				'ibs_documents_items'=>array(
					'title'=> JText::_('Items'),
					'attr'=>  array(

						'title'=>array(
							'type'=>'text',
							'title'=>JText::_('Título'),
							'desc'=>JText::_(''),
							'std'=>'',
						),

						'documents'=>array(
							'type'=>'textarea',
							'title'=>JText::_('Documentos'),
							'desc'=>JText::_(''),
							'std'=> ''
						),

					),
				),
			),
		),
	)
);
