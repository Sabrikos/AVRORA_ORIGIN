<?
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

if($arResult['SHOW_SMS_FIELD'] && !$arResult["strProfileError"]){
	CJSCore::Init('phone_auth');
}

global $arTheme;

// get phone auth params
list($bPhoneAuthSupported, $bPhoneAuthShow, $bPhoneAuthRequired, $bPhoneAuthUse) = Aspro\Next\PhoneAuth::getOptions();

$bPasswordChangeSubmitted = isset($_POST["CHANGE_PASSWORD"]) && $_POST["CHANGE_PASSWORD"] === "Y";
$bPasswordChangeOpened = $bPasswordChangeSubmitted && $arResult['DATA_SAVED'] !== 'Y';

$bCanChangePassword = true;
global $USER;
if(is_object($USER) && $USER->IsAuthorized())
{
	$rsUser = CUser::GetByID($USER->GetID());
	if($arCurrentUser = $rsUser->Fetch())
	{
		$bCanChangePassword = $arCurrentUser["EXTERNAL_AUTH_ID"] !== "socservices";
	}
}
?>
<div class="module-form-block-wr lk-page border_block">
	<?if($arResult["strProfileError"]):?>
		<?//ShowError($arResult["strProfileError"]);?>
		<div class="alert alert-danger"><?=$arResult["strProfileError"]?></div>
	<?endif;?>
	<?if($arResult['DATA_SAVED'] === 'Y'):?>
		<div class="alert alert-success"><?=GetMessage('PROFILE_DATA_SAVED')?></div>
	<?endif;?>
	<?if($arResult["SHOW_SMS_FIELD"] && !$arResult["strProfileError"]):?>
		<div class="alert alert-success"><?=GetMessage('main_profile_code_sent')?></div>
	<?endif;?>
	<div class="form-block-wr">
		<?if($arResult["SHOW_SMS_FIELD"] && !$arResult["strProfileError"]):?>
			<form method="post" name="form1" class="main" action="<?=$arResult["FORM_TARGET"]?>?" enctype="multipart/form-data">
				<?=$arResult["BX_SESSION_CHECK"]?>
				<input type="hidden" name="lang" value="<?=LANG?>" />
				<input type="hidden" name="ID" value=<?=$arResult["ID"]?> />
				<input type="hidden" name="SIGNED_DATA" value="<?=htmlspecialcharsbx($arResult["SIGNED_DATA"])?>" />
				<div class="form-control">
					<div class="wrap_md">
						<div class="iblock label_block">
							<label><?=GetMessage("main_profile_code")?><span class="star">*</span></label>
							<input size="30" type="text" name="SMS_CODE" value="<?=htmlspecialcharsbx($arResult["SMS_CODE"])?>" autocomplete="off" />
						</div>
					</div>
				</div>
				<div class="but-r">
					<button class="btn btn-default" type="submit" name="code_submit_button" value="Y"><span><?=GetMessage("main_profile_send")?></span></button>
				</div>
				<div id="bx_profile_error" style="display:none"><?ShowError("error")?></div>
				<div id="bx_profile_resend"></div>
				<script>
				new BX.PhoneAuth({
					containerId: 'bx_profile_resend',
					errorContainerId: 'bx_profile_error',
					interval: <?=$arResult["PHONE_CODE_RESEND_INTERVAL"]?>,
					data:
						<?=CUtil::PhpToJSObject([
							'signedData' => $arResult["SIGNED_DATA"],
						])?>,
					onError:
						function(response)
						{
							var errorDiv = BX('bx_profile_error');
							var errorNode = BX.findChildByClassName(errorDiv, 'errortext');
							errorNode.innerHTML = '';
							for(var i = 0; i < response.errors.length; i++)
							{
								errorNode.innerHTML = errorNode.innerHTML + BX.util.htmlspecialchars(response.errors[i].message) + '<br>';
							}
							errorDiv.style.display = '';
						}
				});
				</script>
			</form>
		<?else:?>
			<form method="post" name="form1" class="main" action="<?=$arResult["FORM_TARGET"]?>?" enctype="multipart/form-data">
				<?=$arResult["BX_SESSION_CHECK"]?>
				<input type="hidden" name="lang" value="<?=LANG?>" />
				<input type="hidden" name="ID" value=<?=$arResult["ID"]?> />
				<?if($arTheme["LOGIN_EQUAL_EMAIL"]["VALUE"] == "Y"):?>
					<input type="hidden" name="LOGIN" maxlength="50" value="<? echo $arResult["arUser"]["LOGIN"]?>" />
				<?else:?>
					<div class="form-control">
						<div class="wrap_md">
							<div class="iblock label_block">
								<label><?=GetMessage("PERSONAL_LOGIN")?><span class="star">*</span></label>
								<input required type="text" name="LOGIN" required value="<?=$arResult["arUser"]["LOGIN"]?>" />
							</div>
						</div>
					</div>
				<?endif;?>
				<?if($arTheme["PERSONAL_ONEFIO"]["VALUE"] == "Y"):?>
					<div class="form-control">
						<div class="wrap_md">
							<div class="iblock label_block">
								<label><?=GetMessage("PERSONAL_FIO")?><span class="star">*</span></label>
								<?
								$arName = array();
								if(!$arResult["strProfileError"])
								{
									if($arResult["arUser"]["LAST_NAME"]){
										$arName[] = $arResult["arUser"]["LAST_NAME"];
									}
									if($arResult["arUser"]["NAME"]){
										$arName[] = $arResult["arUser"]["NAME"];
									}
									if($arResult["arUser"]["SECOND_NAME"]){
										$arName[] = $arResult["arUser"]["SECOND_NAME"];
									}
								}
								else
									$arName[] = htmlspecialcharsbx($_POST["NAME"]);
								?>
								<input required type="text" name="NAME" maxlength="50" value="<?=implode(' ', $arName);?>" />
							</div>
							<div class="iblock text_block">
								<?=GetMessage("PERSONAL_NAME_DESCRIPTION")?>
							</div>
						</div>
					</div>
				<?else:?>
					<div class="form-control">
						<div class="wrap_md">
							<div class="iblock label_block">
								<label><?=GetMessage("PERSONAL_LASTNAME")?></label>
								<input type="text" name="LAST_NAME" maxlength="50" value="<?=$arResult["arUser"]["LAST_NAME"];?>" />
							</div>
						</div>
					</div>
					<div class="form-control">
						<div class="wrap_md">
							<div class="iblock label_block">
								<label><?=GetMessage("PERSONAL_NAME")?></label>
								<input type="text" name="NAME" maxlength="50" value="<?=$arResult["arUser"]["NAME"];?>" />
							</div>
						</div>
					</div>
					<div class="form-control">
						<div class="wrap_md">
							<div class="iblock label_block">
								<label><?=GetMessage("PERSONAL_SECONDNAME")?></label>
								<input type="text" name="SECOND_NAME" maxlength="50" value="<?=$arResult["arUser"]["SECOND_NAME"];?>" />
							</div>
						</div>
					</div>
				<?endif;?>
				<div class="form-control">
					<div class="wrap_md">
						<div class="iblock label_block">
							<label><?=GetMessage("PERSONAL_EMAIL")?><span class="star">*</span></label>
							<input required type="text" name="EMAIL" maxlength="50" placeholder="name@company.ru" value="<? echo $arResult["arUser"]["EMAIL"]?>" />
						</div>
						<div class="iblock text_block">
							<?if($arTheme["LOGIN_EQUAL_EMAIL"]["VALUE"] != "Y"):?>
								<?=GetMessage("PERSONAL_EMAIL_SHORT_DESCRIPTION")?>
							<?else:?>
								<?=GetMessage("PERSONAL_EMAIL_DESCRIPTION")?>
							<?endif;?>
						</div>
					</div>
				</div>
				<?$mask = \Bitrix\Main\Config\Option::get('aspro.next', 'PHONE_MASK', '+7 (999) 999-99-99');?>
				<div class="form-control">
					<div class="wrap_md">
						<div class="iblock label_block">
							<label><?=GetMessage("PERSONAL_PHONE")?><span class="star">*</span></label>
							<?
							if(strlen($arResult["arUser"]["PERSONAL_PHONE"]) && strpos($arResult["arUser"]["PERSONAL_PHONE"], '+') === false && strpos($mask, '+') !== false){
								$arResult["arUser"]["PERSONAL_PHONE"] = '+'.$arResult["arUser"]["PERSONAL_PHONE"];
							}
							?>
							<input required type="tel" name="PERSONAL_PHONE" class="phone" maxlength="255" value="<?=$arResult["arUser"]["PERSONAL_PHONE"]?>" />
						</div>
						<div class="iblock text_block">
							<?=GetMessage("PERSONAL_PHONE_DESCRIPTION")?>
						</div>
					</div>
				</div>
				<?if($arResult['PHONE_REGISTRATION']):?>
					<div class="form-control">
						<div class="wrap_md">
							<div class="iblock label_block">
								<label><?=GetMessage("main_profile_phone_number")?><?=($arResult['PHONE_REQUIRED'] ? '<span class="star">*</span>' : '')?></label>
								<?
								if(strlen($arResult["arUser"]["PHONE_NUMBER"]) && strpos($arResult["arUser"]["PHONE_NUMBER"], '+') === false && strpos($mask, '+') !== false){
									$arResult["arUser"]["PHONE_NUMBER"] = '+'.$arResult["arUser"]["PHONE_NUMBER"];
								}
								?>
								<input <?=($arResult['PHONE_REQUIRED'] ? 'required' : '')?> type="tel" name="PHONE_NUMBER" class="phone" maxlength="255" value="<?=$arResult["arUser"]["PHONE_NUMBER"]?>" />
							</div>
							<div class="iblock text_block">
								<?=GetMessage("PHONE_NUMBER_DESCRIPTION".($bPhoneAuthUse ? '_WITH_AUTH' : ''))?>
							</div>
						</div>
					</div>
				<?endif;?>
				<?if($bCanChangePassword):?>
					<div class="form-control profile-current-password">
						<div class="wrap_md">
							<div class="iblock label_block">
								<label>&#1058;&#1077;&#1082;&#1091;&#1097;&#1080;&#1081; &#1087;&#1072;&#1088;&#1086;&#1083;&#1100;</label>
								<div class="profile-password-view">
									<input type="password" id="profile_current_password" value="" autocomplete="current-password" />
									<button type="button" class="profile-password-eye" data-password-eye="profile_current_password" aria-label="&#1055;&#1086;&#1082;&#1072;&#1079;&#1072;&#1090;&#1100; &#1087;&#1072;&#1088;&#1086;&#1083;&#1100;">
										<span></span>
									</button>
								</div>
							</div>
							<div class="iblock text_block">
								&#1055;&#1072;&#1088;&#1086;&#1083;&#1100; &#1084;&#1086;&#1078;&#1085;&#1086; &#1091;&#1074;&#1080;&#1076;&#1077;&#1090;&#1100;, &#1077;&#1089;&#1083;&#1080; &#1086;&#1085; &#1089;&#1086;&#1093;&#1088;&#1072;&#1085;&#1077;&#1085; &#1074; &#1073;&#1088;&#1072;&#1091;&#1079;&#1077;&#1088;&#1077;
							</div>
						</div>
					</div>
					<div class="profile-password-toggle">
						<button class="btn btn-default white white-bg grey" type="button" data-password-toggle="Y"<?=($bPasswordChangeOpened ? ' style="display:none;"' : '')?>>
							<span>&#1057;&#1084;&#1077;&#1085;&#1080;&#1090;&#1100; &#1087;&#1072;&#1088;&#1086;&#1083;&#1100;</span>
						</button>
					</div>
					<div class="profile-password-fields"<?=($bPasswordChangeOpened ? '' : ' style="display:none;"')?>>
						<input type="hidden" name="CHANGE_PASSWORD" value="Y"<?=($bPasswordChangeOpened ? '' : ' disabled')?> />
						<div class="form-control">
							<div class="wrap_md">
								<div class="iblock label_block">
									<label><?=GetMessage("NEW_PASSWORD_REQ")?><span class="star">*</span></label>
									<div class="profile-password-view">
										<input type="password" name="NEW_PASSWORD" maxlength="50" value="" id="profile_new_password" autocomplete="new-password" class="bx-auth-input password"<?=($bPasswordChangeOpened ? ' required' : ' disabled')?> />
										<button type="button" class="profile-password-eye" data-password-eye="profile_new_password" aria-label="&#1055;&#1086;&#1082;&#1072;&#1079;&#1072;&#1090;&#1100; &#1087;&#1072;&#1088;&#1086;&#1083;&#1100;">
											<span></span>
										</button>
									</div>
								</div>
								<div class="iblock text_block">
									<div class="pr"><?=GetMessage("PASSWORD_MIN_LENGTH")?></div>
								</div>
							</div>
						</div>
						<div class="form-control">
							<div class="wrap_md">
								<div class="iblock label_block">
									<label><?=GetMessage("NEW_PASSWORD_CONFIRM")?><span class="star">*</span></label>
									<div class="profile-password-view">
										<input type="password" name="NEW_PASSWORD_CONFIRM" maxlength="50" value="" id="profile_new_password_confirm" autocomplete="new-password"<?=($bPasswordChangeOpened ? ' required' : ' disabled')?> />
										<button type="button" class="profile-password-eye" data-password-eye="profile_new_password_confirm" aria-label="&#1055;&#1086;&#1082;&#1072;&#1079;&#1072;&#1090;&#1100; &#1087;&#1072;&#1088;&#1086;&#1083;&#1100;">
											<span></span>
										</button>
									</div>
								</div>
							</div>
						</div>
					</div>
				<?endif;?>
				<div class="but-r">
					<button class="btn btn-default" type="submit" name="save" value="Y"><span><?=(($arResult["ID"]>0) ? GetMessage("MAIN_SAVE_TITLE") : GetMessage("MAIN_ADD_TITLE"))?></span></button>
				</div>
			</form>
			<?if($arResult["SOCSERV_ENABLED"]){ $APPLICATION->IncludeComponent("bitrix:socserv.auth.split", "main", array("SUFFIX"=>"form", "SHOW_PROFILES" => "Y","ALLOW_DELETE" => "Y"),false);}?>
		<?endif;?>
	</div>
	<style>
		.profile-password-view {
			position: relative;
		}
		.profile-password-view input {
			padding-right: 46px;
		}
		.profile-password-eye {
			position: absolute;
			right: 10px;
			top: 50%;
			width: 28px;
			height: 28px;
			margin: -14px 0 0;
			padding: 0;
			border: 0;
			background: transparent;
			cursor: pointer;
		}
		.profile-password-eye span,
		.profile-password-eye span:before {
			position: absolute;
			display: block;
			content: "";
		}
		.profile-password-eye span {
			left: 4px;
			top: 8px;
			width: 20px;
			height: 12px;
			border: 2px solid #777;
			border-radius: 50%;
		}
		.profile-password-eye span:before {
			left: 6px;
			top: 2px;
			width: 6px;
			height: 6px;
			background: #777;
			border-radius: 50%;
		}
	</style>
	<script>
	$(document).ready(function(){
		var form = $(".form-block-wr form");
		form.validate({
			rules:{
				EMAIL: { email: true },
				NEW_PASSWORD_CONFIRM: { equalTo: "#profile_new_password" }
			},
			messages:{
				NEW_PASSWORD_CONFIRM: { equalTo: "\u041f\u0430\u0440\u043e\u043b\u0438 \u043d\u0435 \u0441\u043e\u0432\u043f\u0430\u0434\u0430\u044e\u0442" }
			}
		});

		$("[data-password-toggle]").on("click", function(){
			var fields = $(".profile-password-fields");

			fields.slideDown(150);
			fields.find("input").prop("disabled", false);
			fields.find("input[type='password']").val("");
			fields.find("input[type='password']").prop("required", true).first().focus();
			$(this).hide();
		});

		$("[data-password-eye]").on("mousedown touchstart", function(e){
			e.preventDefault();
			$("#" + $(this).data("password-eye")).attr("type", "text");
		}).on("mouseup mouseleave touchend touchcancel", function(){
			$("#" + $(this).data("password-eye")).attr("type", "password");
		});

		<?if($bPasswordChangeSubmitted && $arResult['DATA_SAVED'] === 'Y'):?>
			var clearCurrentPassword = function(){
				$("#profile_current_password").val("");
			};

			clearCurrentPassword();
			setTimeout(clearCurrentPassword, 100);
			setTimeout(clearCurrentPassword, 500);
			setTimeout(clearCurrentPassword, 1200);
		<?endif;?>
	})
	</script>
</div>
