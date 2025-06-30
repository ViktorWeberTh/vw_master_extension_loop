<?php

use MediaWiki\Extension\Translate\PageTranslation\TranslatablePage;

if (!defined('MEDIAWIKI')) die ("This file cannot be run standalone.\n");

class TranslationInfoHelper
{
	public TranslatablePage $translationInfo;
	public Title $originalPage;

	function __construct($page)
	{
		try {
			$this->originalPage = $page;
			$this->translationInfo = TranslatablePage::newFromTitle($page);
		} catch (Exception $e) {
			echo $e;
		}
	}

	public function getTranslations($pageLangCode): TranslationLanguages
	{
		$langCodesWithPercentages = array();
		$langCodesWithDisplayLanguages = array();
		$langCodesWithDisplayLanguagesNatural = array();
		$langCodesWithDisplayLanguagesForBrowser = array();
		$langCodesWithPageUrl = array();
		foreach ($this->translationInfo->getTranslationPercentages() as $langCode => $translationPercentage) {
			if (strcmp($langCode, $this->translationInfo->getSourceLanguageCode()) !== 0) {
				$langCodesWithPercentages[$langCode] = $translationPercentage;
			}
			$langCodesWithDisplayLanguages[$langCode] = TranslateUtils::getLanguageName($langCode);
			$langCodesWithDisplayLanguagesNatural[$langCode] = TranslateUtils::getLanguageName($langCode, $langCode);
			$langCodesWithDisplayLanguagesForBrowser[$langCode] = TranslateUtils::getLanguageName($langCode, $pageLangCode);
		}
		if ($this->translationInfo->hasPageDisplayTitle()) {
			foreach ($this->translationInfo->getTranslationPages() as $title) {
				$langCode = TranslatablePage::newFromTitle($title)->getSourceLanguageCode();
				$langCodesWithPageUrl[$langCode] = $title->getCanonicalURL();
			}
		} else {
			$langCodesWithPageUrl[$this->translationInfo->getSourceLanguageCode()] = $this->originalPage->getCanonicalURL();
		}
		$result = new TranslationLanguages();
		$result->langCodesWithPercentages = $langCodesWithPercentages;
		$result->langCodesWithDisplayLanguages = $langCodesWithDisplayLanguages;
		$result->langCodesWithDisplayLanguagesNatural = $langCodesWithDisplayLanguagesNatural;
		$result->sourceLanguage = TranslateUtils::getLanguageName($this->translationInfo->getSourceLanguageCode());
		$result->sourceLanguageUrl = $this->originalPage->getCanonicalURL();
		$result->sourceLanguageNatural = TranslateUtils::getLanguageName($this->translationInfo->getSourceLanguageCode(), $pageLangCode);
		$result->sourceLanguageCode = $this->translationInfo->getSourceLanguageCode();
		$result->langCodesWithPageUrl = $langCodesWithPageUrl;
		$result->langCodesWithDisplayLanguagesForBrowser = $langCodesWithDisplayLanguagesForBrowser;
		return $result;
	}
}
