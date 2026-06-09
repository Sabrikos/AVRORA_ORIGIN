<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?
//***********************************
//setting section
//***********************************
?>
<form action="<?=$arResult["FORM_ACTION"]?>" method="post">
<?echo bitrix_sessid_post();?>
<table width="100%" border="0" cellpadding="0" cellspacing="0" class="data-table top">
<thead><tr><td colspan="2"><h4><?echo GetMessage("subscr_title_settings")?>
	<?if($arResult["SUBSCRIPTION"]["CONFIRMED"] == "Y" && $arResult["SUBSCRIPTION"]["ACTIVE"] == "Y"):?>
		<span class="subscribe-status-note">Ваша рассылка активна</span>
	<?endif;?>
</h4></td></tr></thead>
<tr valign="top">
	<td class="left_blocks">
		<div class="form-control">
			<label><?echo GetMessage("subscr_email")?> <span class="star">*</span></label>
			<input type="text" name="EMAIL" value="<?=$arResult["SUBSCRIPTION"]["EMAIL"]!=""?$arResult["SUBSCRIPTION"]["EMAIL"]:$arResult["REQUEST"]["EMAIL"];?>" size="30" maxlength="255" />
		</div>
		<div class="adaptive more_text">
			<div class="more_text_small">
				После сохранения мы отправим письмо для подтверждения рассылки.
			</div>
		</div>
		<h5 class="subscribe-rubrics-title"><?echo GetMessage("subscr_rub")?><span class="star">*</span>
			<?foreach($arResult["RUBRICS"] as $itemID => $itemValue):?>
				<?$rubricName = ($itemValue["NAME"] === "Новости магазина" ? "Акции магазина" : $itemValue["NAME"]);?>
				<input type="hidden" name="RUB_ID[]" value="<?=$itemValue["ID"]?>" />
				<span class="subscribe-rubric-note"><?=$rubricName?></span>
			<?endforeach;?>
		</h5>
		<input type="hidden" name="FORMAT" value="<?=($arResult["SUBSCRIPTION"]["FORMAT"] == "text" ? "text" : "html")?>" />
	</td>
	<td class="right_blocks">
		<div class="more_text_small subscribe-email-note">
			После сохранения мы отправим письмо для подтверждения рассылки.
		</div>
	</td>
</tr>
<tfoot><tr><td colspan="2">
	<?global $arTheme;?>
	<?if($arTheme["SHOW_LICENCE"]["VALUE"] == "Y" && !$arResult["ID"] ):?>
		<div class="subscribe_licenses">
			<div class="licence_block filter label_block">
				<?if($arResult["ERROR"] && !$_POST["licenses_subscribe"]):?>
					<label id="licenses_subscribe-error" class="error" for="licenses_subscribe"><?=GetMessage("JS_REQUIRED_LICENSES");?></label>
				<?endif;?>
				<input type="checkbox" id="licenses_subscribe" <?=($_POST["licenses_subscribe"] ? "checked" : ($_POST ? "" : ($arTheme["SHOW_LICENCE"]["DEPENDENT_PARAMS"]["LICENCE_CHECKED"]["VALUE"] == "Y" ? "checked" : "")));?> name="licenses_subscribe" value="Y">
				<label for="licenses_subscribe">
					<?$APPLICATION->IncludeFile(SITE_DIR."include/licenses_text.php", Array(), Array("MODE" => "html", "NAME" => "LICENSES")); ?>
				</label>
			</div>
		</div>
	<?endif;?>
	<input type="submit" name="Save" class="btn btn-default" value="Сохранить" />
</td></tr></tfoot>
</table>
<input type="hidden" name="PostAction" value="<?echo ($arResult["ID"]>0? "Update":"Add")?>" />
<input type="hidden" name="ID" value="<?echo $arResult["SUBSCRIPTION"]["ID"];?>" />
<?if($_REQUEST["register"] == "YES"):?>
	<input type="hidden" name="register" value="YES" />
<?endif;?>
<?if($_REQUEST["authorize"]=="YES"):?>
	<input type="hidden" name="authorize" value="YES" />
<?endif;?>
	<input type="hidden" name="check_condition" value="YES" />
</form>
<br />
<style>
	.subscribe-edit .subscribe-email-note {
		margin-top: 28px;
	}
	.subscribe-edit .subscribe-rubric-note {
		color: #777;
		font-size: inherit;
		font-weight: 400;
		margin-left: 10px;
	}
	.subscribe-edit .subscribe-status-note {
		color: #777;
		font-size: inherit;
		font-weight: 400;
		margin-left: 14px;
	}
</style>
