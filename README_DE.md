# T3Starter News Sitepackage

Dieses Sitepackage überschreibt die Fluid-Ausgabe des Inhaltselements `NewsPage` aus `t3starter_news`. Solange das Sitepackage aktiv ist, zeigt das Frontend anstelle der News-Liste eine Anleitung auf Deutsch und Englisch an. Die News-Datensätze selbst werden nicht ausgegeben.

## Installation

Installiere das Package mit Composer in deinem TYPO3-Projekt:

```bash
composer require t3starter/t3starter-news-sitepackage
```

Das Package definiert `t3starter_news` sowohl als Composer-Abhängigkeit als auch als TYPO3-Extension-Abhängigkeit. Das Sitepackage registriert seine Template- und Partial-Pfade automatisch; ein statisches TypoScript-Template muss nicht manuell eingebunden werden. Leere nach der Installation den TYPO3-Cache.

## Ausgabe anpassen

Die Dateien im Package-Quellverzeichnis `packages/extensions/t3starter_news_sitepackage` sind:

| Zweck | Pfad |
| --- | --- |
| Fluid-Template für NewsPage | `Resources/Private/Templates/NewsPage.html` |
| Erklärender HTML-Partial | `Resources/Private/Partials/Sitepackage/NewsInstructions.html` |
| CSS für die Frontend-Ausgabe | `Resources/Public/Css/NewsPage.css` |

Das Template rendert absichtlich nur den Erklärungshinweis. Passe den HTML-Inhalt im Partial und das Styling in der CSS-Datei an; das Template bindet beide Dateien ein. Leere nach Änderungen die TYPO3-Caches.

Das Sitepackage registriert seine Pfade mit der Priorität `150`. Dadurch haben sie Vorrang vor den `t3starter_news`-Pfaden mit der Priorität `140`. Nur die Ausgabe des Inhaltselements `NewsPage` wird überschrieben.