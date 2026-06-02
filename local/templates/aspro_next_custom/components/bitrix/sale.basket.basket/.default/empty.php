<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;
?>

<div class="bx-sbb-empty-cart-container">
	<div class="bx-sbb-empty-cart-image">
		<img src="" alt="">
	</div>
	<div class="bx-sbb-empty-cart-text"><?=Loc::getMessage("SBB_EMPTY_BASKET_TITLE")?></div>
	<?
	$emptyBasketPath = !empty($arParams['EMPTY_BASKET_HINT_PATH']) ? $arParams['EMPTY_BASKET_HINT_PATH'] : SITE_DIR.'catalog/';
	?>
	<div class="bx-sbb-empty-cart-desc">
		<a href="<?=$emptyBasketPath?>">Нажмите здесь, чтобы продолжить покупки</a>
	</div>
</div>
