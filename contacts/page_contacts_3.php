<?$bUseFeedback = CNext::GetFrontParametrValue('CONTACTS_USE_FEEDBACK', SITE_ID) != 'N';?>
<?$APPLICATION->ShowViewContent('yandex_map');?>
<style>
	.contacts-redesign-cell td.icon {
		display: flex !important;
		align-items: center;
		justify-content: center;
		width: 44px !important;
		height: 44px;
		margin-bottom: 14px;
		border: 0 !important;
		border-radius: 50%;
		background: #282b2f !important;
	}
	.contacts-redesign-cell .fa.big-icon {
		display: block !important;
		width: 23px !important;
		height: 23px !important;
		margin: 0 !important;
		color: transparent !important;
		background-color: transparent !important;
		background-position: center center !important;
		background-repeat: no-repeat !important;
		background-size: contain !important;
		font-size: 0 !important;
		line-height: 1 !important;
	}
	.contacts-redesign-cell .fa.big-icon:before {
		content: "" !important;
		display: none !important;
	}
	.contacts-redesign-cell .fa-map-marker {
		background-image: url("data:image/svg+xml,%3Csvg width='23' height='23' viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath fill='%23fff' d='M12 2.25A7.25 7.25 0 0 0 4.75 9.5c0 5.15 6.55 11.78 6.83 12.06a.6.6 0 0 0 .84 0c.28-.28 6.83-6.91 6.83-12.06A7.25 7.25 0 0 0 12 2.25Zm0 10.15a2.9 2.9 0 1 1 0-5.8 2.9 2.9 0 0 1 0 5.8Z'/%3E%3C/svg%3E") !important;
	}
	.contacts-redesign-cell .fa-phone {
		background-image: url("data:image/svg+xml,%3Csvg width='23' height='23' viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath fill='%23fff' d='M19.67 15.38c-1.19 0-2.34-.19-3.41-.55a1.55 1.55 0 0 0-1.55.36l-1.5 1.5a13.62 13.62 0 0 1-5.9-5.9l1.5-1.5c.42-.42.56-1.03.36-1.55a11.18 11.18 0 0 1-.55-3.41c0-.86-.7-1.56-1.56-1.56H4.56C3.7 2.77 3 3.47 3 4.33A16.67 16.67 0 0 0 19.67 21c.86 0 1.56-.7 1.56-1.56v-2.5c0-.86-.7-1.56-1.56-1.56Z'/%3E%3C/svg%3E") !important;
	}
	.contacts-redesign-cell .fa-envelope {
		background-image: url("data:image/svg+xml,%3Csvg width='23' height='23' viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath fill='%23fff' d='M4 5h16c.83 0 1.5.67 1.5 1.5v11c0 .83-.67 1.5-1.5 1.5H4c-.83 0-1.5-.67-1.5-1.5v-11C2.5 5.67 3.17 5 4 5Zm8 7.35L4.42 7.1v9.98h15.16V7.1L12 12.35Zm0-1.92L18.2 6.5H5.8L12 10.43Z'/%3E%3C/svg%3E") !important;
	}
</style>
<div itemscope itemtype="http://schema.org/Organization">
	<div class="contacts contacts-page-map-inline contacts-redesign maxwidth-theme">
		<div class="contacts-wrapper">
			<div class="contacts-redesign-layout">
				<div class="contacts-redesign-main">
					<div class="contacts-redesign-head">
						<div class="contacts-redesign-kicker">Контактная информация</div>
						<div class="contacts-redesign-title">Свяжитесь с нами удобным способом</div>
					</div>
					<div class="contacts-redesign-grid">
						<div class="contacts-redesign-cell">
							<?CNext::showContactAddr('Центральный офис');?>
						</div>
						<div class="contacts-redesign-cell">
							<?CNext::showContactPhones('Справочная служба');?>
						</div>
						<div class="contacts-redesign-cell">
							<?CNext::showContactEmail('E-mail');?>
						</div>
					</div>
				</div>
				<?if($bUseFeedback):?>
					<div class="contacts-redesign-action">
						<div class="contacts-redesign-action-title">Нужна консультация?</div>
						<div class="contacts-redesign-action-text">Оставьте вопрос, и специалист свяжется с вами.</div>
						<button data-event="jqm" data-param-form_id="ASK" data-name="order_services" class="btn btn-default btn-block"><span>Задать вопрос</span></button>
					</div>
				<?endif;?>
			</div>

			<?//hidden text for validate microdata?>
			<div class="hidden">
				<?global $arSite;?>
				<span itemprop="name"><?=$arSite["NAME"];?></span>
			</div>
		</div>
	</div>

	<div class="contacts maxwidth-theme contacts-stores-heading">
		<div class="row">
			<div class="col-md-12" itemprop="description">
				<?$APPLICATION->IncludeFile(SITE_DIR."include/contacts-regions-title.php", Array(), Array("MODE" => "html", "NAME" => "Regions"));?>
			</div>
		</div>
	</div>
</div>


<?$APPLICATION->IncludeComponent(
	"bitrix:news", 
	"contacts", 
	array(
		"IBLOCK_TYPE" => "aspro_next_content",
		"IBLOCK_ID" => "10",
		"NEWS_COUNT" => "20",
		"USE_SEARCH" => "N",
		"USE_RSS" => "Y",
		"USE_RATING" => "N",
		"USE_CATEGORIES" => "N",
		"USE_FILTER" => "Y",
		"SORT_BY1" => "ACTIVE_FROM",
		"SORT_ORDER1" => "DESC",
		"SORT_BY2" => "SORT",
		"SORT_ORDER2" => "ASC",
		"CHECK_DATES" => "Y",
		"SEF_MODE" => "Y",
		"SEF_FOLDER" => "/contacts/",
		"AJAX_MODE" => "N",
		"AJAX_OPTION_JUMP" => "N",
		"AJAX_OPTION_STYLE" => "Y",
		"AJAX_OPTION_HISTORY" => "N",
		"CACHE_TYPE" => "A",
		"CACHE_TIME" => "100000",
		"CACHE_FILTER" => "N",
		"CACHE_GROUPS" => "N",
		"SET_TITLE" => "Y",
		"SET_STATUS_404" => "N",
		"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
		"ADD_SECTIONS_CHAIN" => "N",
		"USE_PERMISSIONS" => "N",
		"PREVIEW_TRUNCATE_LEN" => "",
		"LIST_ACTIVE_DATE_FORMAT" => "j F Y",
		"LIST_FIELD_CODE" => array(
			0 => "NAME",
			1 => "PREVIEW_TEXT",
			2 => "PREVIEW_PICTURE",
			3 => "DATE_ACTIVE_FROM",
			4 => "",
		),
		"LIST_PROPERTY_CODE" => array(
			0 => "",
			1 => "PERIOD",
			2 => "REDIRECT",
			3 => "",
		),
		"HIDE_LINK_WHEN_NO_DETAIL" => "N",
		"DISPLAY_NAME" => "N",
		"META_KEYWORDS" => "-",
		"META_DESCRIPTION" => "-",
		"BROWSER_TITLE" => "-",
		"DETAIL_ACTIVE_DATE_FORMAT" => "j F Y",
		"DETAIL_FIELD_CODE" => array(
			0 => "PREVIEW_TEXT",
			1 => "DETAIL_TEXT",
			2 => "DETAIL_PICTURE",
			3 => "DATE_ACTIVE_FROM",
			4 => "",
		),
		"DETAIL_PROPERTY_CODE" => array(
			0 => "EMAIL",
			1 => "ADDRESS",
			2 => "MAP",
			3 => "METRO",
			4 => "SCHEDULE",
			5 => "PHONE",
			6 => "MORE_PHOTOS",
			7 => "PHOTOS",
			8 => "DOCUMENTS",
			9 => "",
		),
		"DETAIL_DISPLAY_TOP_PAGER" => "N",
		"DETAIL_DISPLAY_BOTTOM_PAGER" => "Y",
		"DETAIL_PAGER_TITLE" => "Страница",
		"DETAIL_PAGER_TEMPLATE" => "",
		"DETAIL_PAGER_SHOW_ALL" => "Y",
		"PAGER_TEMPLATE" => ".default",
		"DISPLAY_TOP_PAGER" => "N",
		"DISPLAY_BOTTOM_PAGER" => "Y",
		"PAGER_TITLE" => "Новости",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_DESC_NUMBERING" => "N",
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
		"PAGER_SHOW_ALL" => "N",
		"IMAGE_POSITION" => "left",
		"USE_SHARE" => "Y",
		"AJAX_OPTION_ADDITIONAL" => "",
		"USE_REVIEW" => "N",
		"ADD_ELEMENT_CHAIN" => "Y",
		"SHOW_DETAIL_LINK" => "Y",
		"S_ASK_QUESTION" => "",
		"S_ORDER_SERVISE" => "",
		"T_GALLERY" => "",
		"T_DOCS" => "",
		"T_GOODS" => "",
		"T_SERVICES" => "",
		"T_STUDY" => "",
		"COMPONENT_TEMPLATE" => "contacts",
		"SET_LAST_MODIFIED" => "N",
		"T_VIDEO" => "",
		"DETAIL_SET_CANONICAL_URL" => "N",
		"PAGER_BASE_LINK_ENABLE" => "N",
		"SHOW_404" => "N",
		"MESSAGE_404" => "",
		"NUM_NEWS" => "20",
		"NUM_DAYS" => "30",
		"YANDEX" => "N",
		"COMPOSITE_FRAME_MODE" => "A",
		"COMPOSITE_FRAME_TYPE" => "AUTO",
		"SECTIONS_TYPE_VIEW" => "sections_1",
		"SECTION_TYPE_VIEW" => "section_1",
		"SECTION_ELEMENTS_TYPE_VIEW" => "list_elements_2",
		"ELEMENT_TYPE_VIEW" => "element_1",
		"S_ORDER_SERVICE" => "",
		"T_PROJECTS" => "",
		"T_REVIEWS" => "",
		"T_STAFF" => "",
		"IMAGE_CATALOG_POSITION" => "left",
		"SHOW_SECTION_PREVIEW_DESCRIPTION" => "Y",
		"SHOW_SECTION_DESCRIPTION" => "Y",
		"LINE_ELEMENT_COUNT" => "3",
		"LINE_ELEMENT_COUNT_LIST" => "3",
		"SHOW_CHILD_SECTIONS" => "N",
		"GALLERY_TYPE" => "small",
		"INCLUDE_SUBSECTIONS" => "Y",
		"FORM_ID_ORDER_SERVISE" => "",
		"T_NEXT_LINK" => "",
		"T_PREV_LINK" => "",
		"SHOW_NEXT_ELEMENT" => "N",
		"IMAGE_WIDE" => "N",
		"SHOW_FILTER_DATE" => "Y",
		"FILTER_NAME" => "arFilterNews",
		"FILTER_FIELD_CODE" => array(
			0 => "",
			1 => "",
		),
		"FILTER_PROPERTY_CODE" => array(
			0 => "",
			1 => "",
		),
		"DETAIL_STRICT_SECTION_CHECK" => "N",
		"VIEW_TYPE" => "list",
		"SHOW_TABS" => "Y",
		"SHOW_ASK_QUESTION_BLOCK" => "Y",
		"SHOW_TOP_MAP" => "Y",
		"STRICT_SECTION_CHECK" => "N",
		"SEF_URL_TEMPLATES" => array(
			"news" => "",
			"section" => "",
			"detail" => "stores/#ELEMENT_ID#/",
			"rss" => "rss/",
			"rss_section" => "#SECTION_ID#/rss/",
		)
	),
	false
);?>
