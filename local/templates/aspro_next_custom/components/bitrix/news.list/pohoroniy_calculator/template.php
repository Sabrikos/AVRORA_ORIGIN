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
?>

<?$uniqId = $arResult["SECTION"]["PATH"][0]["ID"];
$hasItems = false;
foreach($arResult["ITEMS"] as $arItem){
	if (!empty($arItem["PROPERTIES"]["TO_CALCK"]["VALUE"])) {
		$hasItems = true;
		break;
	}
}
if (!$hasItems) {
	return;
}
?>

<div class="block-header">
	<div class="title-iw"> <?=$arResult["IPROPERTY_VALUES"]['SECTION_PAGE_TITLE']?></div>

	<div class="	top-price top-price<?=$uniqId?>">
		0
	</div>
</div>
<div class="owl-carousel owl-theme" id="slider<?=$uniqId?>">
	<?foreach($arResult["ITEMS"] as $arItem){?>
		<?
		if (!empty($arItem["PROPERTIES"]["TO_CALCK"]["VALUE"])) {

			$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
			$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
			?>
			<?
			$image_resize = CFile::ResizeImageGet($arItem["PREVIEW_PICTURE"], array("width" => 205, "height" => 144));
			$ar_res = CPrice::GetByID($arItem['ID']);
			$ar_price = CPrice::GetBasePrice($arItem["ID"]);
			?>
			<div class="slide slide<?=$uniqId?>">
				<div class="img_wrapp">
					<img src="<?=$arItem["PREVIEW_PICTURE"]['SRC']?>" alt="">
				</div>
				<div class="text-iw"><?=$arItem['NAME']?>
				<?if ($arResult["SECTION"]["PATH"][0]["ID"] == 141) {?>
					<br><span style='    font-size: 12px;
    font-weight: 400;'>	Маршрут: морг бсмп - сгк кладбище	</span>
				<?}?>

				</div>
				<div class="price-block" data-price<?=$uniqId?>="<?=$ar_price["PRICE"]?>"> Цена: <span class="price"><?=$ar_price["PRICE"]?> </span> руб.	</div>
				<div class="slide_button  small  btn btn-default transition_bg  slide_button<?=$uniqId?>" >Выбрать</div>
			</div>
		<?}?>
	<?}?>

</div>
<hr style="width: 100%; background:#dad9d9; height:1px;">
<script>
$(document).ready(function(){
    const slider = $("#slider<?=$uniqId?>").owlCarousel({
        margin:25,
		dots: false,
		nav:true,
        responsive:{
            0:{
                items:1
            },
            600:{
                items:3
            },
			900:{
                items:4
            },
            1000:{
                items:6
            }
        }
    });

	$('.slide_button<?=$uniqId?>').on('click', function () {
		$(".sum-price").show();
		if ($(this).closest(".slide<?=$uniqId?>").hasClass('chosen')) {
			$(this).closest(".slide<?=$uniqId?>").removeClass('chosen');
		}else{
			$(this).closest(".slide<?=$uniqId?>").addClass('chosen');
		};

		let sum_slide = 0;
		$('.chosen [data-price<?=$uniqId?>]').each(function(){
			sum_slide += parseInt($(this).attr('data-price<?=$uniqId?>'), 10);
		});

		$('.top-price<?=$uniqId?>').text(sum_slide);
	})

	$('.slide_button').on('click', function () {

		$(".sum-price").show();
		var summ = 0;
		$(".top-price").each(function(){

			let slide_vall = parseInt($(this).text(), 10);
			if (slide_vall > 0) {
				summ += slide_vall;
			}
		});

		$(".sum-price-val").html(summ);
	});

});
</script>
