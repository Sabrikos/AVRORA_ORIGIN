						<?CNext::checkRestartBuffer();?>
						<?IncludeTemplateLangFile(__FILE__);?>
						
							<?if(!$isIndex):?>
								<?if($isBlog):?>
									</div> <?// class=col-md-9 col-sm-9 col-xs-8 content-md?>
									<div class="col-md-3 col-sm-3 hidden-xs hidden-sm right-menu-md">
										<div class="sidearea">
											<?$APPLICATION->ShowViewContent('under_sidebar_content');?>
											<?CNext::get_banners_position('SIDE', 'Y');?>
											<?$APPLICATION->IncludeComponent("bitrix:main.include", "", array("AREA_FILE_SHOW" => "sect", "AREA_FILE_SUFFIX" => "sidebar", "AREA_FILE_RECURSIVE" => "Y"), false);?>
										</div>
									</div>
								</div><?endif;?>
								<?if($isHideLeftBlock && !$isWidePage):?>
									</div> <?// .maxwidth-theme?>
								<?endif;?>
								</div> <?// .container?>
							<?else:?>
								<?CNext::ShowPageType('indexblocks');?>
							<?endif;?>
							<?CNext::get_banners_position('CONTENT_BOTTOM');?>
						</div> <?// .middle?>
					<?//if(!$isHideLeftBlock && !$isBlog):?>
					<?if(($isIndex && $isShowIndexLeftBlock) || (!$isIndex && !$isHideLeftBlock) && !$isBlog):?>
						</div> <?// .right_block?>				
						<?if($APPLICATION->GetProperty("HIDE_LEFT_BLOCK") != "Y" && !defined("ERROR_404")):?>
							<div class="left_block">
								<?CNext::ShowPageType('left_block');?>
							</div>
						<?endif;?>
					<?endif;?>
				<?if($isIndex):?>
					</div>
				<?elseif(!$isWidePage):?>
					</div> <?// .wrapper_inner?>				
				<?endif;?>
					<a href="/raschet-cen-na-ritualnye-uslugi/">
						<div title="Рассчитать стоимость оптового заказа" class="button_toCalc btn-lg w_icons  btn btn-default transition_bg animate-load">Рассчитать стоимость оптового заказа</div>	
					</a>
			</div>
			 <?// #content?>
			<?CNext::get_banners_position('FOOTER');?>
		</div><?// .wrapper?>
		<footer id="footer">
			<?if($APPLICATION->GetProperty("viewed_show") == "Y" || $is404):?>
				<?$APPLICATION->IncludeComponent(
					"bitrix:main.include", 
					"basket", 
					array(
						"COMPONENT_TEMPLATE" => "basket",
						"PATH" => SITE_DIR."include/footer/comp_viewed.php",
						"AREA_FILE_SHOW" => "file",
						"AREA_FILE_SUFFIX" => "",
						"AREA_FILE_RECURSIVE" => "Y",
						"EDIT_TEMPLATE" => "standard.php",
						"PRICE_CODE" => array(
							0 => "BASE",
						),
						"STORES" => array(
							0 => "",
							1 => "",
						),
						"BIG_DATA_RCM_TYPE" => "bestsell"
					),
					false
				);?>					
			<?endif;?>
			<?CNext::ShowPageType('footer');?>
		</footer>
		<div class="bx_areas">
			<?CNext::ShowPageType('bottom_counter');?>
		</div>
		<?CNext::ShowPageType('search_title_component');?>
		<?CNext::setFooterTitle();
		CNext::showFooterBasket();?>
		<style>
			.button_toCalc {
				position: fixed !important;
				right: 28px !important;
				bottom: 28px !important;
				z-index: 10000 !important;
				height: auto !important;
				min-height: 46px !important;
				width: 164px !important;
				padding: 8px 12px !important;
				font-size: 12px !important;
				line-height: 1.2 !important;
				white-space: normal !important;
				color: #fff !important;
				border-color: #282b2f !important;
				background: #282b2f !important;
			}

			a.scroll-to-top {
				right: 28px !important;
				bottom: 102px !important;
				background-color: #282b2f !important;
			}
		</style>
		<script>
			(function () {
				if (window.avroraFloatingButtonsDocked) {
					return;
				}

				function initDocking() {
					var footer = document.getElementById('footer');
					var footerGap = 18;
					var ticking = false;
					var buttons = [
						{ selector: '.button_toCalc', bottom: 28, extraLift: 0 },
						{ selector: 'a.scroll-to-top', bottom: 102, extraLift: 74 }
					];

					if (!footer) {
						return;
					}

					window.avroraFloatingButtonsDocked = true;

					function setImportantStyle(element, property, value) {
						element.style.setProperty(property, value, 'important');
					}

					function getAbsoluteParent(element) {
						var parent = element.parentElement;

						while (parent && parent !== document.body) {
							if (window.getComputedStyle(parent).position !== 'static') {
								return parent;
							}

							parent = parent.parentElement;
						}

						return document.body;
					}

					function update() {
						ticking = false;

						var scrollTop = window.pageYOffset || document.documentElement.scrollTop || 0;
						var viewportBottom = scrollTop + window.innerHeight;
						var footerTop = footer.getBoundingClientRect().top + scrollTop;

						buttons.forEach(function (button) {
							var element = document.querySelector(button.selector);

							if (!element) {
								return;
							}

							var height = element.offsetHeight;
							var fixedTop = viewportBottom - button.bottom - height;
							var dockedTop = footerTop - footerGap - button.extraLift - height;
							var offsetParent = getAbsoluteParent(element);
							var parentRect = offsetParent.getBoundingClientRect();
							var parentTop = parentRect.top + scrollTop;

							if (fixedTop >= dockedTop) {
								setImportantStyle(element, 'position', 'absolute');
								setImportantStyle(element, 'top', (dockedTop - parentTop) + 'px');
								setImportantStyle(element, 'bottom', 'auto');
							} else {
								setImportantStyle(element, 'position', 'fixed');
								element.style.removeProperty('top');
								element.style.removeProperty('bottom');
							}
						});
					}

					function requestUpdate() {
						if (!ticking) {
							ticking = true;
							window.requestAnimationFrame(update);
						}
					}

					update();
					window.addEventListener('scroll', requestUpdate, { passive: true });
					window.addEventListener('resize', requestUpdate);
				}

				if (document.readyState === 'loading') {
					document.addEventListener('DOMContentLoaded', initDocking);
				} else {
					initDocking();
				}
			})();
		</script>
	</body>
</html>
