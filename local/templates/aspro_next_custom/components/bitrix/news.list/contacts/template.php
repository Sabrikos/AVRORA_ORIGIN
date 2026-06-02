<?if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();?>
<?$this->setFrameMode(true);?>
<div class="item-views-wrapper <?=$templateName;?>">

	<?if($arResult['SECTIONS']):?>
		<div class="maxwidth-theme contacts-stores-list">
			<?foreach($arResult['SECTIONS'] as $si => $arSection):?>
				<?$bHasSection = (isset($arSection['SECTION']) && $arSection['SECTION'])?>
				<?if($bHasSection):?>
					<?
					$arSectionButtons = CIBlock::GetPanelButtons($arSection['SECTION']['IBLOCK_ID'], 0, $arSection['SECTION']['ID'], array('SESSID' => false, 'CATALOG' => true));
					$this->AddEditAction($arSection['SECTION']['ID'], $arSectionButtons['edit']['edit_section']['ACTION_URL'], CIBlock::GetArrayByID($arSection['SECTION']['IBLOCK_ID'], 'SECTION_EDIT'));
					$this->AddDeleteAction($arSection['SECTION']['ID'], $arSectionButtons['edit']['delete_section']['ACTION_URL'], CIBlock::GetArrayByID($arSection['SECTION']['IBLOCK_ID'], 'SECTION_DELETE'), array('CONFIRM' => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
					?>
					<div class="contacts-stores-section" id="<?=$this->GetEditAreaId($arSection['SECTION']['ID'])?>">
						<h4><?=$arSection['SECTION']['NAME'];?></h4>
					</div>
				<?endif;?>

				<div class="contacts-stores-rows">
					<?foreach($arSection['ITEMS'] as $i => $arItem):?>
						<?
						$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
						$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), array('CONFIRM' => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
						$address = ($arItem['PROPERTIES']['ADDRESS']['VALUE'] ? ", ".$arItem['PROPERTIES']['ADDRESS']['VALUE'] : "");
						?>

						<div class="contacts-store-row" id="<?=$this->GetEditAreaId($arItem['ID'])?>">
							<div class="contacts-store-info">
								<div class="contacts-store-title">
									<a href="<?=$arItem["DETAIL_PAGE_URL"];?>" class="dark_link"><?=$arItem['NAME'];?><?=$address;?></a>
								</div>

								<?if($arItem['PROPERTIES']['METRO']['VALUE']):?>
									<div class="contacts-store-line">
										<?foreach($arItem['PROPERTIES']['METRO']['VALUE'] as $metro):?>
											<span class="contacts-store-detail">
												<i><?=CNext::showIconSvg("metro colored", SITE_TEMPLATE_PATH."/images/svg/Metro.svg");?></i>
												<span><?=$metro;?></span>
											</span>
										<?endforeach;?>
									</div>
								<?endif;?>

								<?if($arItem['PROPERTIES']['SCHEDULE']['VALUE']):?>
									<div class="contacts-store-line">
										<span class="contacts-store-detail">
											<i><?=CNext::showIconSvg("clock colored", SITE_TEMPLATE_PATH."/images/svg/WorkingHours.svg");?></i>
											<span><?=$arItem['PROPERTIES']['SCHEDULE']['~VALUE']['TEXT'];?></span>
										</span>
									</div>
								<?endif;?>
							</div>

							<div class="contacts-store-contacts">
								<?if($arItem['PROPERTIES']['PHONE']['VALUE']):?>
									<div class="contacts-store-phones">
										<?foreach($arItem['PROPERTIES']['PHONE']['VALUE'] as $phone):?>
											<a href="tel:<?=str_replace(array(' ', ',', '-', '(', ')'), '', $phone);?>" class="black"><?=$phone;?></a>
										<?endforeach;?>
									</div>
								<?endif;?>
							</div>
						</div>
					<?endforeach;?>
				</div>
			<?endforeach;?>
		</div>
	<?endif;?>
</div>
