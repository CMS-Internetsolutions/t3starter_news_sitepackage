# T3Starter News Sitepackage

This sitepackage overrides the Fluid output of the `NewsPage` content element from `t3starter_news`. While the sitepackage is active, the frontend displays instructions in German and English instead of the news list. The news records themselves are not rendered.

## Installation

Install the package in your TYPO3 project with Composer:

```bash
composer require t3starter/t3starter-news-sitepackage
```

The package declares `t3starter_news` as both a Composer dependency and a TYPO3 extension dependency. The sitepackage automatically registers its template and partial paths; there is no need to include a static TypoScript template manually. Flush the TYPO3 cache after installation.

## Customizing the output

The files in the package source directory `packages/extensions/t3starter_news_sitepackage` are:

| Purpose | Path |
| --- | --- |
| NewsPage Fluid template | `Resources/Private/Templates/NewsPage.html` |
| Explanatory HTML partial | `Resources/Private/Partials/Sitepackage/NewsInstructions.html` |
| CSS for the frontend output | `Resources/Public/Css/NewsPage.css` |

The template intentionally renders only the explanatory notice. Customize the HTML in the partial and the styling in the CSS file; the template includes both files. Flush the TYPO3 caches after making changes.

The sitepackage registers its paths with priority `150`, giving them precedence over the `t3starter_news` paths with priority `140`. Only the output of the `NewsPage` content element is overridden.