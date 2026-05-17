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
<link rel="stylesheet" href="/local/templates/aspro_next_custom/components/bitrix/news.list/pohoroniy_calculator/css/owl.carousel.min.css">
<link rel="stylesheet" href="/local/templates/aspro_next_custom/components/bitrix/news.list/pohoroniy_calculator/css/owl.theme.default.min.css">
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="/local/templates/aspro_next_custom/components/bitrix/news.list/pohoroniy_calculator/js/owl.carousel.min.js"></script>


<div class="block-header">
	<div class="title"> <?=$arResult["IPROPERTY_VALUES"]['SECTION_PAGE_TITLE']?> 
	</div>
	<div class="top-price">
		
	</div>
</div>
<div class="owl-carousel owl-theme" id="slider">
	<?foreach($arResult["ITEMS"] as $arItem){?>
		<?
		$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
		$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
		?>
		<?
		$ar_res = CPrice::GetByID($arItem['ID']);
		$ar_price = CPrice::GetBasePrice($arItem["ID"]);
		?>
		<div class="slide">
			<img class="img" src="<?=$arItem['PREVIEW_PICTURE']['SRC']?>" alt="">
			<div class="text" class="slide__title"><?=$arItem['NAME']?></div>
			<div class="price-block" data-price="<?=$ar_price["PRICE"]?>"> Цена: <span class="price"><?=$ar_price["PRICE"]?> </span> руб.	</div>
			<div class="slide_button">Выбрать</div>
		</div>
	<?}?>
</div>

<script>
$(document).ready(function(){
    const slider = $("#slider").owlCarousel({
        margin:25,
        /* nav:true, */
        responsive:{
            0:{
                items:1
            },
            600:{
                items:3
            },
            1000:{
                items:5
            }
        }
    });
});

$('.slide_button').on('click', function () {
	
	$('.slide').removeClass('chosen');
	$(this).closest(".slide").addClass('chosen');
	console.log($('.chosen [data-price]').attr('data-price'));
	$('.top-price').text($('.chosen [data-price]').attr('data-price') + " руб.");
})


</script>



<style>
.top-price{
	font-size:20px ;
}
.block-header{
	display: flex;
    flex-direction: row;
    justify-content: space-between;
}

.slide.chosen{
	background-color: #00000021;
	padding: 10px;
	-webkit-box-shadow: 0px -1px 18px -3px rgba(24, 13, 8, 1);
	-moz-box-shadow: 0px -1px 18px -3px rgba(24, 13, 8, 1);
	box-shadow: 0px -1px 18px -3px rgba(24, 13, 8, 1);
}
.title{
	font-size: 25px;
	margin: 20px;
}
.slide_button:hover{
	background-color: black;
	color: #fff;
}
.owl-item.active{
	cursor: pointer;
}
.price-block{
	text-align: center;
	padding: 5px ;
}
.slide_button {
    text-align: center;
    margin: 5px 45px;
    border: 1px solid black;
    border-radius: 4px;
    background-color: #0000001f;
}
.text{
	text-align: center;
	padding: 5px;
	min-height: 76px;
	color: #443d3d;
}

.owl-carousel .owl-item img {
    display: block;
    width: 100%;
    min-height: 144px;
	max-height: 144px;
}

.img{
	background-image: url('<?=$arItem['PREVIEW_PICTURE']['SRC']?>');
	background-repeat: no-repeat;
}
</style>