<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle(" ");


?>

<div class="page-title" >
РАСЧЕТ ЦЕН НА РИТУАЛЬНЫЕ УСЛУГИ
</div>

<div class="sum-price">
	Итого:
	<div class="sum-price-val" >

	</div>
	руб.
</div>	

<?$APPLICATION->IncludeComponent(
	"bitrix:news.list", 
	"pohoroniy_calculator", 
	array(
		"ACTIVE_DATE_FORMAT" => "d.m.Y",
		"ADD_SECTIONS_CHAIN" => "N",
		"AJAX_MODE" => "N",
		"AJAX_OPTION_ADDITIONAL" => "",
		"AJAX_OPTION_HISTORY" => "N",
		"AJAX_OPTION_JUMP" => "N",
		"AJAX_OPTION_STYLE" => "Y",
		"CACHE_FILTER" => "N",
		"CACHE_GROUPS" => "Y",
		"CACHE_TIME" => "36000000",
		"CACHE_TYPE" => "A",
		"CHECK_DATES" => "Y",
		"COMPONENT_TEMPLATE" => "pohoroniy_calculator",
		"COMPOSITE_FRAME_MODE" => "A",
		"COMPOSITE_FRAME_TYPE" => "AUTO",
		"DETAIL_URL" => "",
		"DISPLAY_BOTTOM_PAGER" => "Y",
		"DISPLAY_DATE" => "Y",
		"DISPLAY_NAME" => "Y",
		"DISPLAY_PICTURE" => "Y",
		"DISPLAY_PREVIEW_TEXT" => "Y",
		"DISPLAY_TOP_PAGER" => "N",
		"FIELD_CODE" => array(
			0 => "",
			1 => "",
		),
		"FILTER_NAME" => "",
		"HIDE_LINK_WHEN_NO_DETAIL" => "N",
		"IBLOCK_ID" => "17",
		"IBLOCK_TYPE" => "aspro_next_catalog",
		"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
		"INCLUDE_SUBSECTIONS" => "Y",
		"MESSAGE_404" => "",
		"NEWS_COUNT" => "200",
		"PAGER_BASE_LINK_ENABLE" => "N",
		"PAGER_DESC_NUMBERING" => "N",
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
		"PAGER_SHOW_ALL" => "N",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_TEMPLATE" => ".default",
		"PAGER_TITLE" => "",
		"PARENT_SECTION" => "93",
		"PARENT_SECTION_CODE" => "",
		"PREVIEW_TRUNCATE_LEN" => "",
		"PROPERTY_CODE" => array(
			0 => "",
			1 => "TO_CALCK",
			2 => "",
		),
		"SET_BROWSER_TITLE" => "N",
		"SET_LAST_MODIFIED" => "N",
		"SET_META_DESCRIPTION" => "Y",
		"SET_META_KEYWORDS" => "Y",
		"SET_STATUS_404" => "N",
		"SET_TITLE" => "N",
		"SHOW_404" => "N",
		"SORT_BY1" => "CATALOG_PRICE_1",
		"SORT_BY2" => "SORT",
		"SORT_ORDER1" => "ASC",
		"SORT_ORDER2" => "ASC",
		"STRICT_SECTION_CHECK" => "N"
	),
	false
);?>
<?$APPLICATION->IncludeComponent(
	"bitrix:news.list", 
	"pohoroniy_calculator", 
	array(
		"ACTIVE_DATE_FORMAT" => "d.m.Y",
		"ADD_SECTIONS_CHAIN" => "N",
		"AJAX_MODE" => "N",
		"AJAX_OPTION_ADDITIONAL" => "",
		"AJAX_OPTION_HISTORY" => "N",
		"AJAX_OPTION_JUMP" => "N",
		"AJAX_OPTION_STYLE" => "Y",
		"CACHE_FILTER" => "N",
		"CACHE_GROUPS" => "Y",
		"CACHE_TIME" => "36000000",
		"CACHE_TYPE" => "A",
		"CHECK_DATES" => "Y",
		"COMPONENT_TEMPLATE" => "pohoroniy_calculator",
		"COMPOSITE_FRAME_MODE" => "A",
		"COMPOSITE_FRAME_TYPE" => "AUTO",
		"DETAIL_URL" => "",
		"DISPLAY_BOTTOM_PAGER" => "Y",
		"DISPLAY_DATE" => "Y",
		"DISPLAY_NAME" => "Y",
		"DISPLAY_PICTURE" => "Y",
		"DISPLAY_PREVIEW_TEXT" => "Y",
		"DISPLAY_TOP_PAGER" => "N",
		"FIELD_CODE" => array(
			0 => "",
			1 => "",
		),
		"FILTER_NAME" => "",
		"HIDE_LINK_WHEN_NO_DETAIL" => "N",
		"IBLOCK_ID" => "17",
		"IBLOCK_TYPE" => "aspro_next_catalog",
		"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
		"INCLUDE_SUBSECTIONS" => "Y",
		"MESSAGE_404" => "",
		"NEWS_COUNT" => "200",
		"PAGER_BASE_LINK_ENABLE" => "N",
		"PAGER_DESC_NUMBERING" => "N",
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
		"PAGER_SHOW_ALL" => "N",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_TEMPLATE" => ".default",
		"PAGER_TITLE" => "Новости",
		"PARENT_SECTION" => "141",
		"PARENT_SECTION_CODE" => "",
		"PREVIEW_TRUNCATE_LEN" => "",
		"PROPERTY_CODE" => array(
			0 => "",
			1 => "TO_CALCK",
			2 => "",
		),
		"SET_BROWSER_TITLE" => "N",
		"SET_LAST_MODIFIED" => "N",
		"SET_META_DESCRIPTION" => "Y",
		"SET_META_KEYWORDS" => "N",
		"SET_STATUS_404" => "N",
		"SET_TITLE" => "N",
		"SHOW_404" => "N",
		"SORT_BY1" => "CATALOG_PRICE_1",
		"SORT_BY2" => "SORT",
		"SORT_ORDER1" => "ASC",
		"SORT_ORDER2" => "ASC",
		"STRICT_SECTION_CHECK" => "N"
	),
	false
);?>
<?$APPLICATION->IncludeComponent(
	"bitrix:news.list", 
	"pohoroniy_calculator", 
	array(
		"ACTIVE_DATE_FORMAT" => "d.m.Y",
		"ADD_SECTIONS_CHAIN" => "N",
		"AJAX_MODE" => "N",
		"AJAX_OPTION_ADDITIONAL" => "",
		"AJAX_OPTION_HISTORY" => "N",
		"AJAX_OPTION_JUMP" => "N",
		"AJAX_OPTION_STYLE" => "Y",
		"CACHE_FILTER" => "N",
		"CACHE_GROUPS" => "Y",
		"CACHE_TIME" => "36000000",
		"CACHE_TYPE" => "A",
		"CHECK_DATES" => "Y",
		"COMPONENT_TEMPLATE" => "pohoroniy_calculator",
		"COMPOSITE_FRAME_MODE" => "A",
		"COMPOSITE_FRAME_TYPE" => "AUTO",
		"DETAIL_URL" => "",
		"DISPLAY_BOTTOM_PAGER" => "Y",
		"DISPLAY_DATE" => "Y",
		"DISPLAY_NAME" => "Y",
		"DISPLAY_PICTURE" => "Y",
		"DISPLAY_PREVIEW_TEXT" => "Y",
		"DISPLAY_TOP_PAGER" => "N",
		"FIELD_CODE" => array(
			0 => "",
			1 => "",
		),
		"FILTER_NAME" => "",
		"HIDE_LINK_WHEN_NO_DETAIL" => "N",
		"IBLOCK_ID" => "17",
		"IBLOCK_TYPE" => "aspro_next_catalog",
		"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
		"INCLUDE_SUBSECTIONS" => "Y",
		"MESSAGE_404" => "",
		"NEWS_COUNT" => "200",
		"PAGER_BASE_LINK_ENABLE" => "N",
		"PAGER_DESC_NUMBERING" => "N",
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
		"PAGER_SHOW_ALL" => "N",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_TEMPLATE" => ".default",
		"PAGER_TITLE" => "Новости",
		"PARENT_SECTION" => "81",
		"PARENT_SECTION_CODE" => "",
		"PREVIEW_TRUNCATE_LEN" => "",
		"PROPERTY_CODE" => array(
			0 => "TO_CALCK",
			1 => "",
		),
		"SET_BROWSER_TITLE" => "N",
		"SET_LAST_MODIFIED" => "N",
		"SET_META_DESCRIPTION" => "N",
		"SET_META_KEYWORDS" => "N",
		"SET_STATUS_404" => "N",
		"SET_TITLE" => "N",
		"SHOW_404" => "N",
		"SORT_BY1" => "CATALOG_PRICE_1",
		"SORT_BY2" => "SORT",
		"SORT_ORDER1" => "ASC",
		"SORT_ORDER2" => "ASC",
		"STRICT_SECTION_CHECK" => "N"
	),
	false
);?>
<?$APPLICATION->IncludeComponent(
	"bitrix:news.list", 
	"pohoroniy_calculator", 
	array(
		"ACTIVE_DATE_FORMAT" => "d.m.Y",
		"ADD_SECTIONS_CHAIN" => "N",
		"AJAX_MODE" => "N",
		"AJAX_OPTION_ADDITIONAL" => "",
		"AJAX_OPTION_HISTORY" => "N",
		"AJAX_OPTION_JUMP" => "N",
		"AJAX_OPTION_STYLE" => "Y",
		"CACHE_FILTER" => "N",
		"CACHE_GROUPS" => "Y",
		"CACHE_TIME" => "36000000",
		"CACHE_TYPE" => "A",
		"CHECK_DATES" => "Y",
		"COMPONENT_TEMPLATE" => "pohoroniy_calculator",
		"COMPOSITE_FRAME_MODE" => "A",
		"COMPOSITE_FRAME_TYPE" => "AUTO",
		"DETAIL_URL" => "",
		"DISPLAY_BOTTOM_PAGER" => "Y",
		"DISPLAY_DATE" => "Y",
		"DISPLAY_NAME" => "Y",
		"DISPLAY_PICTURE" => "Y",
		"DISPLAY_PREVIEW_TEXT" => "Y",
		"DISPLAY_TOP_PAGER" => "N",
		"FIELD_CODE" => array(
			0 => "",
			1 => "",
		),
		"FILTER_NAME" => "",
		"HIDE_LINK_WHEN_NO_DETAIL" => "N",
		"IBLOCK_ID" => "17",
		"IBLOCK_TYPE" => "aspro_next_catalog",
		"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
		"INCLUDE_SUBSECTIONS" => "Y",
		"MESSAGE_404" => "",
		"NEWS_COUNT" => "200",
		"PAGER_BASE_LINK_ENABLE" => "N",
		"PAGER_DESC_NUMBERING" => "N",
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
		"PAGER_SHOW_ALL" => "N",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_TEMPLATE" => ".default",
		"PAGER_TITLE" => "Новости",
		"PARENT_SECTION" => "92",
		"PARENT_SECTION_CODE" => "",
		"PREVIEW_TRUNCATE_LEN" => "",
		"PROPERTY_CODE" => array(
			0 => "TO_CALCK",
			1 => "",
		),
		"SET_BROWSER_TITLE" => "N",
		"SET_LAST_MODIFIED" => "N",
		"SET_META_DESCRIPTION" => "N",
		"SET_META_KEYWORDS" => "N",
		"SET_STATUS_404" => "N",
		"SET_TITLE" => "N",
		"SHOW_404" => "N",
		"SORT_BY1" => "CATALOG_PRICE_1",
		"SORT_BY2" => "SORT",
		"SORT_ORDER1" => "ASC",
		"SORT_ORDER2" => "ASC",
		"STRICT_SECTION_CHECK" => "N"
	),
	false
);?>
<?$APPLICATION->IncludeComponent(
	"bitrix:news.list", 
	"pohoroniy_calculator", 
	array(
		"ACTIVE_DATE_FORMAT" => "d.m.Y",
		"ADD_SECTIONS_CHAIN" => "N",
		"AJAX_MODE" => "N",
		"AJAX_OPTION_ADDITIONAL" => "",
		"AJAX_OPTION_HISTORY" => "N",
		"AJAX_OPTION_JUMP" => "N",
		"AJAX_OPTION_STYLE" => "Y",
		"CACHE_FILTER" => "N",
		"CACHE_GROUPS" => "Y",
		"CACHE_TIME" => "36000000",
		"CACHE_TYPE" => "A",
		"CHECK_DATES" => "Y",
		"COMPONENT_TEMPLATE" => "pohoroniy_calculator",
		"COMPOSITE_FRAME_MODE" => "A",
		"COMPOSITE_FRAME_TYPE" => "AUTO",
		"DETAIL_URL" => "",
		"DISPLAY_BOTTOM_PAGER" => "Y",
		"DISPLAY_DATE" => "Y",
		"DISPLAY_NAME" => "Y",
		"DISPLAY_PICTURE" => "Y",
		"DISPLAY_PREVIEW_TEXT" => "Y",
		"DISPLAY_TOP_PAGER" => "N",
		"FIELD_CODE" => array(
			0 => "",
			1 => "",
		),
		"FILTER_NAME" => "",
		"HIDE_LINK_WHEN_NO_DETAIL" => "N",
		"IBLOCK_ID" => "17",
		"IBLOCK_TYPE" => "aspro_next_catalog",
		"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
		"INCLUDE_SUBSECTIONS" => "Y",
		"MESSAGE_404" => "",
		"NEWS_COUNT" => "200",
		"PAGER_BASE_LINK_ENABLE" => "N",
		"PAGER_DESC_NUMBERING" => "N",
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
		"PAGER_SHOW_ALL" => "N",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_TEMPLATE" => ".default",
		"PAGER_TITLE" => "Новости",
		"PARENT_SECTION" => "97",
		"PARENT_SECTION_CODE" => "",
		"PREVIEW_TRUNCATE_LEN" => "",
		"PROPERTY_CODE" => array(
			0 => "TO_CALCK",
			1 => "",
		),
		"SET_BROWSER_TITLE" => "N",
		"SET_LAST_MODIFIED" => "N",
		"SET_META_DESCRIPTION" => "N",
		"SET_META_KEYWORDS" => "N",
		"SET_STATUS_404" => "N",
		"SET_TITLE" => "N",
		"SHOW_404" => "N",
		"SORT_BY1" => "",
		"SORT_BY2" => "SORT",
		"SORT_ORDER1" => "ASC",
		"SORT_ORDER2" => "ASC",
		"STRICT_SECTION_CHECK" => "N"
	),
	false
);?>
<?$APPLICATION->IncludeComponent(
	"bitrix:news.list", 
	"pohoroniy_calculator", 
	array(
		"ACTIVE_DATE_FORMAT" => "d.m.Y",
		"ADD_SECTIONS_CHAIN" => "N",
		"AJAX_MODE" => "N",
		"AJAX_OPTION_ADDITIONAL" => "",
		"AJAX_OPTION_HISTORY" => "N",
		"AJAX_OPTION_JUMP" => "N",
		"AJAX_OPTION_STYLE" => "Y",
		"CACHE_FILTER" => "N",
		"CACHE_GROUPS" => "Y",
		"CACHE_TIME" => "36000000",
		"CACHE_TYPE" => "A",
		"CHECK_DATES" => "Y",
		"COMPONENT_TEMPLATE" => "pohoroniy_calculator",
		"COMPOSITE_FRAME_MODE" => "A",
		"COMPOSITE_FRAME_TYPE" => "AUTO",
		"DETAIL_URL" => "",
		"DISPLAY_BOTTOM_PAGER" => "Y",
		"DISPLAY_DATE" => "Y",
		"DISPLAY_NAME" => "Y",
		"DISPLAY_PICTURE" => "Y",
		"DISPLAY_PREVIEW_TEXT" => "Y",
		"DISPLAY_TOP_PAGER" => "N",
		"FIELD_CODE" => array(
			0 => "",
			1 => "",
		),
		"FILTER_NAME" => "",
		"HIDE_LINK_WHEN_NO_DETAIL" => "N",
		"IBLOCK_ID" => "17",
		"IBLOCK_TYPE" => "aspro_next_catalog",
		"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
		"INCLUDE_SUBSECTIONS" => "Y",
		"MESSAGE_404" => "",
		"NEWS_COUNT" => "200",
		"PAGER_BASE_LINK_ENABLE" => "N",
		"PAGER_DESC_NUMBERING" => "N",
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
		"PAGER_SHOW_ALL" => "N",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_TEMPLATE" => ".default",
		"PAGER_TITLE" => "Новости",
		"PARENT_SECTION" => "98",
		"PARENT_SECTION_CODE" => "",
		"PREVIEW_TRUNCATE_LEN" => "",
		"PROPERTY_CODE" => array(
			0 => "TO_CALCK",
			1 => "",
		),
		"SET_BROWSER_TITLE" => "N",
		"SET_LAST_MODIFIED" => "N",
		"SET_META_DESCRIPTION" => "N",
		"SET_META_KEYWORDS" => "N",
		"SET_STATUS_404" => "N",
		"SET_TITLE" => "N",
		"SHOW_404" => "N",
		"SORT_BY1" => "",
		"SORT_BY2" => "SORT",
		"SORT_ORDER1" => "ASC",
		"SORT_ORDER2" => "ASC",
		"STRICT_SECTION_CHECK" => "N"
	),
	false
);?>

<div class="service-checkboxes">
	<?php
	$IBLOCK_ID = 55;
	$arFilter = Array(
		'IBLOCK_ID'=>$IBLOCK_ID
	);
	$obSection = CIBlockSection::GetList(Array("sort"=>"asc"), $arFilter);
	while($arResult = $obSection->GetNext()){
		$sortArr[$arResult['ID']]["CATEGORY"] = $arResult['NAME'];
		$sortArr[$arResult['ID']]["CATEGORY_ID"] = $arResult['ID'];
		$sectionsIdsArr[] = $arResult['ID'];
	}



	$arSelect = Array("ID", "IBLOCK_ID", "NAME", "PREVIEW_TEXT", "IBLOCK_SECTION_ID");
	$arFilter = Array("IBLOCK_ID"=>$IBLOCK_ID, "SECTION_ID" => $sectionsIdsArr);
	$res = CIBlockElement::GetList(Array(), $arFilter, false, false, $arSelect);

	while($el = $res->GetNext()){ 
		 $sortArr[$el["IBLOCK_SECTION_ID"]]["SERVICES"][$el['ID']]["PRICE"] = $el["PREVIEW_TEXT"]; 
		 $sortArr[$el["IBLOCK_SECTION_ID"]]["SERVICES"][$el['ID']]["NAME"] = $el['NAME']; 		
	}

	foreach ($sortArr as $sectionID) {?>
		<div class="wrapper-top-text">
			<span>
				<?=$sectionID["CATEGORY"]?>
			</span>
		</div>
		<div class="chekbox-wrapper-iw">
			<?foreach ($sectionID["SERVICES"] as $value) {?>
				<label><input type="radio"  class="fluency"  name="dva<?=$sectionID["CATEGORY_ID"]?>"/><?=$value["NAME"]?> &#160;<div class="iw-price"> <?=$value["PRICE"]?> </div></label>
			<?}?>

		</div>
	<?}?> 
</div>


<?$APPLICATION->IncludeComponent(
	"bitrix:form.result.new",
	"inline",
	Array(
		"CACHE_TIME" => "3600",
		"CACHE_TYPE" => "A",
		"CHAIN_ITEM_LINK" => "",
		"CHAIN_ITEM_TEXT" => "",
		"COMPOSITE_FRAME_MODE" => "A",
		"COMPOSITE_FRAME_TYPE" => "AUTO",
		"EDIT_URL" => "",
		"IGNORE_CUSTOM_TEMPLATE" => "N",
		"LIST_URL" => "",
		"SEF_MODE" => "N",
		"SUCCESS_URL" => "pohoroni_result.php",
		"USE_EXTENDED_ERRORS" => "N",
		"VARIABLE_ALIASES" => Array("RESULT_ID"=>"RESULT_ID","WEB_FORM_ID"=>"WEB_FORM_ID"),
		"WEB_FORM_ID" => "12"
	)
);?>

<div class="footer-calc">
	<div class="btn btn-default zakaz-btn" > Заказать </div>
</div>
<script>
	$(document).ready(function(){
		let summ = 0;
		$(".sum-price").hide();
		$(".service-checkboxes input[type='radio']").each(function(i, e){
			$(e).on("change", function(event){
				summ = 0;
				$(".sum-price").show();
				if(this.checked == true){
					$(this).closest(".chekbox-wrapper-iw").find(".iw-price").removeClass("top-price");
					$(this).siblings(".iw-price").addClass("top-price");
					$(this).closest(".chekbox-wrapper-iw").find(".iw-price").closest("label").removeClass("chose");
					$(this).siblings(".iw-price").closest("label").addClass("chose");
				}

				$(".top-price").each(function(ichecked, echecked){
					
					let vall = parseInt($(echecked).text(), 10);
					if (vall > 0) {
						summ += vall;
					}
					
				});

				$(".sum-price-val").html(summ) ;	
							
			});	
		});


	  $('.zakaz-btn').on("click", function(){

			let resText = "";
			$(".chosen .text-iw").each(function(){
				if ($(this).text() != undefined) {
					
					resText += $(this).text() + " - ";
					resText += $(this).closest(".slide").find(".price").text() + "руб. \n";
				}
			})

			$(".wrapper-top-text span").each(function(){
				resText += $(this).text().trim() + ": " + $(this).closest(".wrapper-top-text").next('.chekbox-wrapper-iw').find('.chose').text().trim() + "\n";
			})
			
			resText += "Итого: " + $(".sum-price-val").html() + " руб.";

			$(".form-control textarea").html(resText);

			$("#licenses_inline").click()
			$('[name="web_form_submit"]').click();
	  
	  });

	});

</script>


<style>
  	.ritual_calc .form_head{
		display:none;
	}

	[name="form_textarea_903"] {
		display:none;
	}
	/* .chekbox-wrapper-iw label.chose::after{
		content: '\2713';
		right: 3px;
		font-size: 38px;
	} */

	.ritual_calc .form_footer{
		display:none;
	}

	.chekbox-wrapper-iw {
		font-size: 18px;
		width: 100%;
		display: flex;
		flex-direction: column;
	}

	.chekbox-wrapper-iw label{
		display:flex;
	}

	.page-title{
		text-align: center; font-size:35px;
	}
	/* .slide.chosen .img_wrapp::before{
		content: '\2713';
		position: absolute;
		right: 3px;
		font-size: 38px;
	} */

	.chekbox-wrapper-iw label{
		cursor: pointer;
	}

	.chekbox-wrapper-iw input{
		margin: 4px 9px;
	}
	.form.inline.ritual_calc{
		/* visibility: hidden;
		height: 0px; */
	}
	.footer-calc{
		width: 100%;
		text-align: center;
	}
	hr{
		background: #dad9d9;
    	height: 1px;
	}
	.chekbox-wrapper-iw{
		margin-top: 10px;
	}
	.chekbox-wrapper-iw label{
		font-size: 15px;
	}
	.wrapper-top-text{
		margin-top: 25px;
		text-align: ;
		width: 100%;
		font-size: 20px;
	}

	.iw-price{
		display: block !important;
	}	
	.top-price1 {
		font-size: 20px;
		
	}
	.top-price2 {
		font-size: 20px;
		
	}
	#slider81 img{
		margin: 0 auto;
		width: auto;
	}
	#slider92 img{
		margin: 0 auto;
		width: auto;
	}
 .sum-price{
	text-align: end; font-size: 20px;     text-align: end;
    position: sticky;
    top: 64px;
    margin-right: -180px;
 }
.owl-next{
    font-size: 60px !important;
    position: absolute;
    right: -24px;
    top: 118px;
}

.owl-prev{
    font-size: 60px !important;
    position: absolute;
    top: 118px;
    left: -24px;
}
.owl-theme .owl-nav [class*=owl-]:hover {
    background: none;
    color: black;
    text-decoration: none;
}
.ritual_calc
{
	width: 400px;
}
	@media (max-width: 600px) {
		.ritual_calc{
			max-width:400px;
			width: auto;
		}
		.owl-prev{
			font-size: 60px !important;
			position: absolute;
			top: 190px;
			left: -1px;
		}
		.owl-next{
			font-size: 60px !important;
			position: absolute;
			top: 190px;
			right: -1px;
		}

		.slide.chosen {
			background-color: #00000021;
			padding: 5px;
			-webkit-box-shadow: 0px -1px 18px -3px rgb(24 13 8);
			-moz-box-shadow: 0px -1px 18px -3px rgba(24, 13, 8, 1);
			box-shadow: 0px -1px 18px -3px rgb(24 13 8);
			margin: 37px;
			border: 1px solid #00000030;
			border-radius: 4px;
			padding: 30px;
		}
		.sum-price {
			text-align: end;
			font-size: 20px;
			text-align: end;
			position: sticky;
			top: 0px;
			background-color: #c3c3c354;
			z-index: 20000;
			margin-top: 11px;
			margin-left: -15px;
			margin-right: -15px;
			padding: 10px;
			display: flex;
    		justify-content: flex-end;
			font-size:17px;
		}

		.owl-carousel .owl-item img {
			display: block;
			margin: 0 auto;
			width: auto;
			border-radius: 4px;
	   		margin-top: 12px;
		}
		.slide{
			margin: 37px;
			border: 1px solid #00000030;
			border-radius: 4px;
			padding: 30px;
			text-align:center;
		}
		/* .slide.chosen .img_wrapp::before {
			content: '\2713';
			position: absolute;
			right: 41px;
			font-size: 38px;
			top: 43px;
		} */
		.chekbox-wrapper-iw label {
			font-size: 14px;
		}
		.top-price {
			font-size: 18px;
		}
		.top-price1 {
			font-size: 18px;
		}
		.top-price2 {
			font-size: 18px;
		}

		.page-title {
			text-align: center;
			font-size: 26px;
		}
		.sum-price-val{
			font-weight:bold;
		}
	}
		
</style>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
