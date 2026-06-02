<?
define("PUBLIC_AJAX_MODE", true);
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

global $USER;

header("Content-Type: application/json; charset=UTF-8");

echo \Bitrix\Main\Web\Json::encode(array(
	"authorized" => is_object($USER) && $USER->IsAuthorized(),
	"profileUrl" => SITE_DIR."personal/",
));

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_after.php");
?>
