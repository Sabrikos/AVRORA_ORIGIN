<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();?>
<div class="footer_inner <?=($arTheme["SHOW_BG_BLOCK"]["VALUE"] == "Y" ? "fill" : "no_fill");?> footer-grey ext_view">
	<div class="bottom_wrapper">
		<div class="wrapper_inner">
			<style>
				#footer .footer-balanced-row {
					display: flex;
					align-items: flex-start;
					max-width: 1180px;
					margin-left: auto;
					margin-right: auto;
				}

				#footer .footer-contacts-col {
					text-align: left;
				}

				#footer .footer-subscribe-col {
					text-align: center;
				}

				#footer .footer-company-col {
					text-align: right;
				}

				#footer .footer-company-col .bottom-menu,
				#footer .footer-company-col .items,
				#footer .footer-company-col .wrap {
					display: inline-block;
					text-align: left;
				}

				#footer .footer-rating {
					margin-top: 18px;
					text-align: right;
				}

				#footer .footer-rating iframe {
					border: 0;
					display: block;
					overflow: hidden;
				}

				#footer .footer-bottom-row {
					display: flex;
					justify-content: space-between;
					align-items: center;
					gap: 30px 0;
					max-width: 1180px;
					margin-left: auto;
					margin-right: auto;
				}

				#footer .footer-payment-col,
				#footer .footer-copy-col,
				#footer .footer-metrics-col {
					float: none;
					width: 33.333%;
				}

				#footer .footer-payment-col {
					text-align: left;
				}

				#footer .pay_system_icons.footer-payment-col {
					display: block;
					max-width: none;
					white-space: nowrap;
					transform: translateX(-18px);
				}

				#footer .pay_system_icons.footer-payment-col i {
					display: inline-block;
					height: 20px;
					width: 34px;
					margin: 0 7px 0 0;
					background-image: url("<?=SITE_TEMPLATE_PATH?>/images/pay_icons.png");
					background-repeat: no-repeat;
				}

				#footer .pay_system_icons.footer-payment-col i.yandex_money {
					width: 21px;
				}

				#footer .pay_system_icons.footer-payment-col i:last-child {
					margin-right: 0;
				}

				#footer .footer-copy-col {
					display: block;
					text-align: center;
					margin: 0;
					padding: 0;
				}

				#footer .footer-metrics-col {
					text-align: right;
				}

				#footer .footer-copy-col .copy {
					display: inline-block;
					float: none;
					margin: 0 auto;
					transform: translateX(34px);
					text-align: center;
				}

				@media (max-width: 767px) {
					#footer .footer-balanced-row,
					#footer .footer-bottom-row {
						display: block;
						max-width: 420px;
					}

					#footer .footer-contacts-col,
					#footer .footer-subscribe-col,
					#footer .footer-company-col,
					#footer .footer-payment-col,
					#footer .footer-copy-col,
					#footer .footer-metrics-col {
						width: 100%;
						text-align: center;
					}

					#footer .footer-company-col {
						margin-top: 25px;
					}

					#footer .footer-payment-col,
					#footer .footer-metrics-col {
						margin-top: 18px;
					}

					#footer .footer-copy-col .copy,
					#footer .pay_system_icons.footer-payment-col {
						transform: none;
					}
				}
			</style>
			<div class="row bottom-middle footer-balanced-row">
				<div class="col-md-4 col-sm-4 footer-contacts-col">
					<div class="info contacts_block_footer">
						<span class="white_middle_text">Наши контакты</span>
						<div class="phone blocks">
							<div class="phone">
								<i class="svg svg-phone"></i>
								<a rel="nofollow" href="tel:+79287774554">+7 (928) 777-45-54</a>
							</div>
						</div>
						<div class="email blocks">
							<a href="mailto:info@pohoroni-rostov.ru">avrorarnd.rostov@yandex.ru</a>
						</div>
						<div class="address blocks">
							г. Ростов-на-Дону, <br>
							ул. Особенная, д. 79/1
						</div>
					</div>
				</div>
				<div class="col-md-4 col-sm-4 footer-subscribe-col">
					<div class="subscribe_wrap">
						<div class="subscribe-form s_Arsw7O">
							<div class="wrap_bg">
								<div class="top_blocks">
									<div class="text">
										<div class="title">Будьте всегда в курсе!</div>
										<div class="more">Узнавайте о скидках и акциях первым</div>
									</div>
								</div>
								<form action="/personal/subscribe/" class="sform box-sizing">
									<label for="sf_RUB_ID_1Arsw7O" class="hidden">
										<input type="checkbox" name="sf_RUB_ID[]" id="sf_RUB_ID_1Arsw7O" value="1" checked>
										Новости магазина
									</label>
									<div class="email_wrap">
										<input type="email" title="Ваш e-mail" class="email_input" name="sf_EMAIL" maxlength="100" required size="20" value="" placeholder="Ваш e-mail">
										<input type="submit" name="OK" class="btn btn-default send_btn" value="Подписаться">
									</div>
								</form>
							</div>
						</div>
						<script>
							var obDataSubscribe = "Arsw7O";
						</script>
					</div>
				</div>
				<div class="col-md-4 col-sm-4 footer-company-col">
					<div class="bottom-menu">
						<div class="items">
							<div class="item-link">
								<div class="item">
									<div class="title">
										<a href="/company/index.php">Компания</a>
									</div>
								</div>
							</div>
							<div class="wrap">
								<div class="item-link">
									<div class="item">
										<div class="title">
											<a href="/company/">О компании</a>
										</div>
									</div>
								</div>
								<div class="item-link">
									<div class="item">
										<div class="title">
											<a href="/contacts/stores/">Магазины</a>
										</div>
									</div>
								</div>
								<div class="item-link">
									<div class="item">
										<div class="title">
											<a href="/include/licenses_detail.php">Политика</a>
										</div>
									</div>
								</div>
								<div class="item-link">
									<div class="item">
										<div class="title">
											<a href="/blog/">Статьи</a>
										</div>
									</div>
								</div>
							</div>
							<div class="footer-rating">
								<!-- noindex -->
								<iframe src="https://yandex.ru/sprav/widget/rating-badge/1313391712" width="150" height="50" class="border0" frameborder="0" scrolling="no"></iframe>
								<!-- /noindex -->
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="bottom-under">
				<div class="row">
					<div class="col-md-12 outer-wrapper">
						<div class="inner-wrapper row footer-bottom-row">
							<div class="pay_system_icons footer-payment-col">
								<span class="">
									<i title="Cash" class="cacsh"></i>
									<i title="MasterCard" class="mastercard"></i>
									<i title="Visa" class="visa"></i>
									<i title="Yandex" class="yandex_money"></i>
									<i title="WebMoney" class="webmoney"></i>
									<i title="Qiwi" class="qiwi"></i>
									<i title="Sberbank" class="sbrf"></i>
									<i title="Alfa" class="alfa"></i>
								</span>
							</div>
							<div class="copy-block footer-copy-col">
								<div class="copy">
									<?$APPLICATION->IncludeFile(SITE_DIR."include/footer/copy/copyright.php", Array(), Array(
											"MODE" => "php",
											"NAME" => "Copyright",
											"TEMPLATE" => "include_area.php",
										)
									);?>
								</div>
								<div class="print-block"></div>
								<div id="bx-composite-banner"></div>
							</div>
							<div class="footer-metrics-col">
								<?$APPLICATION->IncludeFile(SITE_DIR."include/footer/copy/metrika.php", Array(), Array(
										"MODE" => "php",
										"NAME" => "Metrika",
										"TEMPLATE" => "include_area.php",
									)
								);?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
