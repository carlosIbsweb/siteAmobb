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
		'addon_name'=>'amobb_restrito',
		'category'=>'IBS',
		'title'=>JText::_('Área Restrita'),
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
				'amobb_items'=>array(
					'title'=> JText::_('Items'),
					'attr'=>  array(
						'icone'=>array(
							'type'=>'text',
							'title'=>JText::_('Ícone'),
							'desc'=>JText::_(''),
							'std'=> ''
						),

						'title'=>array(
							'type'=>'text',
							'title'=>JText::_('Título'),
							'desc'=>JText::_(''),
							'std'=>'',
						),

						'link'=>array(
							'type'=>'text',
							'title'=>JText::_('Link'),
							'desc'=>JText::_(''),
							'std'=> ''
						),

					),
				),
			),
		),
	)
);
