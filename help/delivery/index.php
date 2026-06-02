<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->AddHeadString('<style>
.help-text-frame {
	padding: 30px;
	border: 1px solid #dedede;
	background: #fff;
}
.help-text-frame > *:first-child {
	margin-top: 0 !important;
}
.help-text-frame h3 {
	margin: 34px 0 16px;
	color: #1d2029;
	font-size: 22px;
	line-height: 1.3;
	font-weight: 700;
}
.help-text-frame p,
.help-text-frame li {
	color: #555;
	font-size: 14px;
	line-height: 1.6;
}
.help-text-frame p {
	margin: 0 0 18px;
}
.help-text-frame ul,
.help-text-frame ol {
	margin-top: 0;
	margin-bottom: 22px;
}
.help-text-frame blockquote {
	margin: 24px 0;
}
.help-text-frame > span {
	display: block;
	margin: 34px 0 16px;
	color: #1d2029 !important;
	font-size: 22px !important;
	line-height: 1.3;
	font-weight: 700 !important;
}
@media (max-width: 767px) {
	.help-text-frame {
		padding: 22px;
	}
}
</style>');
$APPLICATION->SetPageProperty("title", "Условия доставки");
$APPLICATION->SetPageProperty("keywords", "Условия доставки");
$APPLICATION->SetPageProperty("description", "Условия доставки");
$APPLICATION->SetTitle("Условия доставки");
?><div class="help-text-frame">
<p>
	 Наш интернет-магазин предлагает несколько вариантов доставки:
</p>
<ul>
	<li>курьерская;</li>
	<li>самовывоз из магазина;</li>
</ul>
<h3>Курьерская доставка*</h3>
<p>
	 Вы можете заказать доставку товара с помощью курьера, который прибудет по указанному адресу в будние дни и субботу с 9.00 до 18.00. Курьерская служба, после поступления товара на склад, свяжется с вами и предложит выбрать удобное время доставки. Уточнит адрес.
</p>
<p>
	 Вы осматриваете товаро на целостность и соответствие с заказом.&nbsp;
</p>
<p>
	 Доставка бесплатна при заказе от 10000 рублей.
</p>
<p>
</p>
<blockquote>
	<p>
		 *Действует ли в вашем городе курьерская служба, уточняйте у менеджера магазина.
	</p>
</blockquote>
 <span style="color: #383838; font-size: 1.6em; font-weight: bold;">Самовывоз из магазина</span>
<p>
	 Вы можете забрать товар в одном из наших&nbsp;магазинов. Просто приходите &nbsp;магазин, обращаетесь к сотруднику в кассовой зоне и называете номер заказа. Забрать покупку может ваш друг или родственник, который знает номер и имя, на кого он оформлен.
</p>
<h3><span style="color: #555555;"><br>
 О доставке в другие регионы России и страны СНГ уточняйте менеджеров магазина.</span><br>
 </h3></div><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
