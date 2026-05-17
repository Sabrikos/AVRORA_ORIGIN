<?
include_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/wsrubi.smtp/classes/general/wsrubismtp.php");

AddEventHandler("main", "OnPageStart", "OnPageStartHandler");
function OnPageStartHandler() {
    global $APPLICATION;
    $text = $_SERVER["REQUEST_URI"];
    if (!strpos($text, "PAGEN")) {
        if (stristr($text, "?", true) !== false) {
            $text = stristr($_SERVER["REQUEST_URI"], "?", true);
        }
        $APPLICATION->SetPageProperty("canonical", "https://".$_SERVER["HTTP_HOST"].$text);
    }

}


