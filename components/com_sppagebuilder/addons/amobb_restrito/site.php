<?php
/**
 * @package SP Page Builder
 * @author JoomShaper http://www.joomshaper.com
 * @copyright Copyright (c) 2010 - 2016 JoomShaper
 * @license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPLv2 or later
*/
//no direct accees
defined ('_JEXEC') or die ('restricted aceess');

class SppagebuilderAddonAmobb_restrito extends SppagebuilderAddons {

	public function render() {


		$items = $this->addon->settings;
		

		$out = array();
		$out[] = '<div class="m">';
		$out[] = '<div class="a-restrita">';
		$out[] = '<ul>';
		foreach($items->amobb_items as $item)
		{
			$link = $item->link ? 'href="'.$item->link.'"' : '';
			$out[] = '
				<li>
					<div>
		   				<a '.$link.'><i class="'.$item->icone.'" aria-hidden="true" title=""></i></a>
						<span>'.$item->title.'</span>
					</div>
				</li>
			';
		}

		$out[] = '<ul>';
		$out[] = '</div>';
		$out[] = '</div>';

		return implode('',$out);
		
	}

	public function scripts() {
		return array(JURI::base(true) . '/components/com_sppagebuilder/addons/ibs_documents/assets/js/ibs_documents.js?1');
	}

	public function stylesheets() {
		return array(JURI::base(true) . '/components/com_sppagebuilder/addons/amobb_restrito/assets/css/style.css?3',JURI::base(true) . '/components/com_sppagebuilder/addons/amobb_restrito/assets/css/animate.min.css');
	}

	

	    public function css() {
	    	$addon_id = '#sppb-addon-' . $this->addon->id;

	    	$color = isset($this->addon->settings->global_text_color) ? $this->addon->settings->global_text_color : false;
	    	$css = '';
	    	if($color) {
	    		$css .= $addon_id . ' .ibs-documents h2 {';
	    		$css .= 'background: '.$color.';';
	    		$css .= "\n" . '}' . "\n"	;

	    		$css .= $addon_id . ' .ibs-documents .ibs-documents-item:hover h3, .ibs-documents .ibs-documents-item h3.show {';
	    		$css .= 'color: '.$color.';';
	    		$css .= "\n" . '}' . "\n"	;

	    		$css .= $addon_id . ' .ibs-documents .ibs-documents-items li:last-child h4.show {';
	    		$css .= 'border-color: '.$color.';';
	    		$css .= "\n" . '}' . "\n"	;

	    		$css .= $addon_id . ' .ibs-documents .ibs-documents-items li h4:hover, .ibs-documents .ibs-documents-items li h4.show {';
	    		$css .= 'border-color: '.$color.'; color: '.$color.';';
	    		$css .= "\n" . '}' . "\n"	;

	    		$css .= $addon_id . ' .ibs-documents .ibs-documents-items li:last-child h4.show {';
	    		$css .= 'border-color: '.$color.'!important;';
	    		$css .= "\n" . '}' . "\n"	;
	    	}


	    	return $css;
	    }	
}
