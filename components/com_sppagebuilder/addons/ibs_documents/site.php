<?php
/**
 * @package SP Page Builder
 * @author JoomShaper http://www.joomshaper.com
 * @copyright Copyright (c) 2010 - 2016 JoomShaper
 * @license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPLv2 or later
*/
//no direct accees
defined ('_JEXEC') or die ('restricted aceess');

class SppagebuilderAddonIbs_documents extends SppagebuilderAddons {

	public function render() {

		$items = $this->addon->settings;
		$type = !empty($items->docType) ? $items->docType : 'docAuto';

		$out = array();
		foreach($items->ibs_documents_items as $item)
		{
			$out[] = $item->title;
		}
		return self::documents($items->ibs_documents_items,$items->title,$type);

		//return implode('',$out);
		
	}

	public function scripts() {
		return array(JURI::base(true) . '/components/com_sppagebuilder/addons/ibs_documents/assets/js/ibs_documents.js?1');
	}

	public function stylesheets() {
		return array(JURI::base(true) . '/components/com_sppagebuilder/addons/ibs_documents/assets/css/ibs_documents.css?3',JURI::base(true) . '/components/com_sppagebuilder/addons/ibs_documents/assets/css/animate.min.css');
	}

	    protected function geraUrl($link = '')
	    {
			$f = str_split($link);

	    	$secret = [
	        'bqjWXWOeR-',
	        '3xGgopQz-',
	        'fiQQjjbk5-',
	        's33BTxIbX-',
	        'fuOppcDDe-',
	        'JotaKKbb5-'
	      ];

	    	$gera = '';
	    	foreach($f as $s){
	    		$rand_keys = array_rand($secret, 2);
	    		$gera .= $s.$secret[$rand_keys[0]];
	    	}

	    	$decrypt = preg_replace($secret,'',$gera);

	    	$list = (Object) array('crypt' => $gera, 'decrypt' => $decrypt);
	    	return $list;
	    }
	    

	    protected function documents($documents,$tit = 'Titulo',$type){

	    	$documents = array_filter($documents);
	    	$t = [];
	    	$t[] = '<div class="ibs-documents">';
	    	
	        $t[] = '<h2>'.$tit.'</h2>';
	    	foreach($documents as $doc)
	    	{
	    		$list = self::_documents($doc->documents);
	    		$t[] = '<div class="ibs-documents-item">';
	    		$t[] = '<h3>'.$doc->title.'</h3>';
	    		$t[] = '<ul class="ibs-documents-items">';
	    		foreach($list as $m=> $items)
	    		{
	                $exLink = array_filter(explode("|",$items));
	                $exLink = count($exLink);
	    			

	    			if($exLink){
	                    $items = array_filter(explode("\n",$items));
	                    $t[] = '<li class="ibs-document-title"><h4>'.$m.'</h4>';
	                    $t[] = '<ul>'.self::_links($items,$type).'</ul>';
	                    $t[] = '</li>';
	                }else{
	                    $items = array_filter(explode("\n",$m));
	                    $t[] = self::_links($items,$type);
	                }

	    			
	    		}
	    		$t[] = '</ul>';
	    		$t[] = '</div>';
	    		
	    	}
	    	$t[] = '</div>';
	    	return implode('',$t);
	    }

	    //Links 
	    protected function _links($items,$type){
	        $t = [];

	        //Plugin Url PDF
	            $pUrl =  JURI::base(true) . '/components/com_sppagebuilder/addons/ibs_documents/files/view/viewer.html';
	        foreach ($items as $title => $item)
	        {
	            list($title,$link) = array_filter(explode("|",trim($item)));

	            $urlPath = '/'.implode('/',array_filter(explode('/',trim($link))));

	            $urlLink = parse_url($link);

	            //abrir o pdf na forma normal
	            $pdfN = explode('*',$link);
	            $link = count($pdfN) > 1 ? $pdfN[0] : $link;

	            /*Type*/
	            switch ($type) {
	            	case 'docAuto':
	            		if(isset($urlLink['scheme'])){
	            		    //Class Protected
	            		    $classP = '';
	            		    $href = $link;
	            		}else{
	            			if(count($pdfN) > 1){
	            				$href = $link;
	            				$classP = '';

	            			}else{
	            				$li = self::geraUrl($urlPath);
	            		    	$link = $pUrl.'?file='.$li->crypt;
	            		    	$classP =  'ibsDocumentFile';
	            		    	$href = '#';
	            		    	$dataFile = 'data-file="'.$link.'"';
	            			}
	            		}
	            		break;
	            	case 'docNormal' :
	            		$href = $link;
	            		$classP = '';
	            		break;
	            }

	            $t[] = '<li class="ibs-documents-sub '.$classP.'"><a href="'.$href.'" '.$dataFile.' target="_blank">'.$title.'</a></li>';
	        }

	        return implode('',$t);
	    }

	    
	    protected function _documents($str)
	    {
			//Removendo espaços
			$str = trim($str);
			$document = array_filter(explode("[",$str));
			$docs = [];
			foreach($document as $doc)
			{
				list($item,$sDoc) = explode(']',$doc);	
				$docs[$item] = $sDoc;
			}
			return $docs;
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
