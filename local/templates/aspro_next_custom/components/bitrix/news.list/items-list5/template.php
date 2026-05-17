<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
$this->addExternalCss("/bitrix/css/main/bootstrap.css");
$this->addExternalCss("/bitrix/css/main/font-awesome.css");
$this->addExternalCss($this->GetFolder().'/themes/'.$arParams['TEMPLATE_THEME'].'/style.css');
?>
<?if($arResult["ITEMS"]){?>
	<div class="services-list">
		<?if($arParams["DISPLAY_TOP_PAGER"]){?>
			<?=$arResult["NAV_STRING"]?><br />
		<?}?>
		<div class="row">
			<?foreach($arResult["ITEMS"] as $arItem){?>
				<?
				$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
				$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
				?>
				<div class="col-sm-6 col-md-5 border-box" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
					<div class="item-block">
						<?if($arParams["DISPLAY_NAME"]!="N" && $arItem["NAME"]){?>
							<h3 class="services-title"><?= $arItem["NAME"]?></h3>
						<?}?>
						<?if($arParams["DISPLAY_PREVIEW_TEXT"]!="N" && $arItem["PREVIEW_TEXT"]){?>
							<div class="text-blockz">
								<?= $arItem["PREVIEW_TEXT"];?>
							</div>
						<?}?>
						<div class="row">
							<div class="col-xs-5">
								<button class="btn btn-default btn-block" data-event="jqm" data-param-form_id="ORGANIZATION_TOORDER" data-name="organization_toorder" data-autoload-product_name="<?= $arItem["NAME"]?>" data-autoload-product_id="<?= $arItem["ID"]?>">
									<span><?=GetMessage('CT_BNL_TOORDER')?></span>
								</button>
							</div>
						</div>
					</div>
				</div>
			<?}?>
		</div>
		<?if($arParams["DISPLAY_BOTTOM_PAGER"]){?>
			<br /><?=$arResult["NAV_STRING"]?>
		<?}?>
	</div>
<?}?>
