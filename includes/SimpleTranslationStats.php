<?php

class SimpleTranslationStats
{
	public array $translationPercentagePerLanguage = array();
	public array $langCodesWithDisplayLanguages = array();
	public array $langCodesWithDisplayLanguagesNatural = array();
	public array $langCodesWithDisplayLanguagesForBrowser = array();
	public array $langCodesWithPageUrl = array();

	public function getTranslationPercentagePerLanguageAsStr(): string
	{
		$result = "";
		foreach ($this->translationPercentagePerLanguage as $langCode => $translatedPercentage) {
			$result .= $langCode . ":" . $translatedPercentage . "|";
		}
		return $result;
	}

	public function getLangCodesWithDisplayLanguagesAsStr(): string
	{
		$result = "";
		foreach ($this->langCodesWithDisplayLanguages as $langCode => $displayLanguageEn) {
			$result .= $langCode . ":" . $displayLanguageEn . "|";
		}
		return $result;
	}

	public function getLangCodesWithNaturalDisplayLanguagesAsStr(): string
	{
		$result = "";
		foreach ($this->langCodesWithDisplayLanguagesNatural as $langCode => $displayLanguageNatural) {
			$result .= $langCode . ":" . $displayLanguageNatural . "|";
		}
		return $result;
	}

	public function getLangCodesWithNaturalDisplayLanguagesForBrowserAsStr(): string
	{
		$result = "";
		foreach ($this->langCodesWithDisplayLanguagesForBrowser as $langCode => $displayLanguageNatural) {
			$result .= $langCode . ":" . $displayLanguageNatural . "|";
		}
		return $result;
	}

	public function getLangCodesWithUrlAsStr(): string
	{
		$result = "";
		foreach ($this->langCodesWithPageUrl as $langCode => $url) {
			$result .= $langCode . "!!" . $url . "|";
		}
		return $result;
	}
}
