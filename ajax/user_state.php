<?
define("PUBLIC_AJAX_MODE", true);
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

global $USER;

header("Content-Type: application/json; charset=UTF-8");

$isAuthorized = is_object($USER) && $USER->IsAuthorized();
$displayName = "";

if ($isAuthorized)
{
	$userId = (int)$USER->GetID();
	$user = $userId > 0 ? CUser::GetByID($userId)->Fetch() : false;

	if (is_array($user))
	{
		$displayName = trim(implode(" ", array_filter(array(
			$user["LAST_NAME"],
			$user["NAME"],
		))));

		if ($displayName === "")
		{
			$displayName = trim($user["LOGIN"]);
		}
	}

	if ($displayName === "")
	{
		$displayName = trim($USER->GetLogin());
	}
}

echo \Bitrix\Main\Web\Json::encode(array(
	"authorized" => $isAuthorized,
	"profileUrl" => SITE_DIR."personal/",
	"displayName" => $displayName,
));

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/epilog_after.php");
?>
