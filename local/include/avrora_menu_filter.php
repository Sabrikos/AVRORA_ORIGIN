<?php
if(!function_exists('avroraFilterRemovedMenuItems')){
	function avroraFilterRemovedMenuItems(array $items){
		foreach($items as $key => $item){
			$link = isset($item['LINK']) ? (string)$item['LINK'] : '';
			$text = isset($item['TEXT']) ? trim((string)$item['TEXT']) : '';
			$upperText = function_exists('mb_strtoupper') ? mb_strtoupper($text, 'UTF-8') : strtoupper($text);
			$normalizedLink = preg_replace('#^https?://[^/]+#i', '', $link);

			if(
				strpos($normalizedLink, '/services/') === 0 ||
				strpos($normalizedLink, '/organizatsiya-pokhoron/') === 0 ||
				$upperText === 'ПОХОРОНЫ' ||
				$text === 'Услуги'
			){
				unset($items[$key]);
				continue;
			}

			if(!empty($item['CHILD']) && is_array($item['CHILD'])){
				$items[$key]['CHILD'] = avroraFilterRemovedMenuItems($item['CHILD']);
			}
		}

		return array_values($items);
	}
}
