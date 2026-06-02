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
@media (max-width: 767px) {
	.help-text-frame {
		padding: 22px;
	}
}
</style>');
$APPLICATION->SetPageProperty("title", "Условия оплаты");
$APPLICATION->SetPageProperty("keywords", "Условия оплаты");
$APPLICATION->SetPageProperty("description", "Условия оплаты");
$APPLICATION->SetTitle("Условия оплаты");
?><div class="help-text-frame">
<p>
	 Вы можете выбрать один из трёх вариантов оплаты:
</p>
<h3>Оплата наличными</h3>
<p>
	 При выборе варианта оплаты наличными, вы дожидаетесь приезда курьера и передаёте ему сумму за товар в рублях. Курьер предоставляет товар, который можно осмотреть на предмет повреждений, соответствие указанным условиям. Покупатель подписывает товаросопроводительные документы, вносит денежные средства и получает чек.
</p>
<p>
	 Также оплата наличными доступна при самовывозе из магазина, оплаты транспортной компанией&nbsp;
</p>
<h3>Безналичный расчёт</h3>
 При оформлении заказа в корзине вы можете оплатить товар безналичным расчетом.&nbsp; Мы принимаем карты Visa и Master Card.
<p>
	 Безналичным расчётом можно воспользоваться при курьерской доставке&nbsp; и самовывозе из магазина.
</p>
<h3>Электронные системы (оплата онлайн)</h3>
<p>
	 Для оплаты вы можете воспользоваться одной из электронных платёжных систем:
</p>
<ul>
	<li>
	PayPal; </li>
	<li>
	WebMoney; </li>
	<li>
	Яндекс.Деньги. </li>
</ul>
<p>
	 Вас перенаправит на страницу платежного сервиса, следуя инструкциям, заполните правильную форму.
</p></div><?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>
