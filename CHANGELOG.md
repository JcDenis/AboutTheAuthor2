AboutTheAuthor2 0.16 - 2026.12.23
===========================================================
* [fix] Widget follows its signature option, only published entries and comments are counted
* [refactor] Apply Rector suggestions

AboutTheAuthor2 0.15 - 2026.12.23
===========================================================
* [fix] Cut signatures at 250 characters instead of 250 bytes (#5)
* [change] Declare commentsWikibar 9.3+ as optional dependency, and warn in blog settings when signatures are not available (#4)

AboutTheAuthor2 0.14 - 2026.12.14
===========================================================
* [fix] Do not load commentsWikibar scripts twice, add fields with its behavior commentsWikibarFields (9.3+)

AboutTheAuthor2 0.13 - 2026.11.29
===========================================================
* [change] Display name is changed by plugin FrontendSession only (optional, 0.46+ if installed)
* [docs] Display name and FrontendSession requirement in user guide
* [refactor] Apply Rector suggestions

AboutTheAuthor2 0.12 - 2026.11.15
===========================================================
* [fix] Setting "Disable user to change his displayname" was never saved
* [fix] Counters with no entry or no comment
* [fix] Widget ID
* [lang] Fix typos and missing translations
* [docs] Add a user guide in French, with screenshots

AboutTheAuthor2 0.11 - 2026.11.08
===========================================================
* Add Claude to contributors
* move html tags to definition list
* Add Philippe to contributors
* add proper color (fake hx)

AboutTheAuthor2 0.10 - 2026.11.04
===========================================================
* Fix deprecated user option (editor)

AboutTheAuthor2 0.9 - 2026.08.12
===========================================================
* Bump Dotclear from 2.36 to 2.39 (url type, metarecord methods)
* Code review (phpstan max)

AboutTheAuthor2 0.8 - 2026.06.07
===========================================================
* Update locale fr

AboutTheAuthor2 0.7 - 2025.12.25
===========================================================
* Add user displayname to user profil
* Various fixes

AboutTheAuthor2 0.6 - 2025.09.08
===========================================================
* Bump Dotclear from 2.34 to 2.36
* use TraitProcess

AboutTheAuthor2 0.5 - 2025.06.26
===========================================================
* Add icon
* Standardize backend blocs

AboutTheAuthor2 0.4 - 2025.06.15
===========================================================
* Add author posts and comments count

AboutTheAuthor2 0.3 - 2025.06.15
===========================================================
* Use plugins commentsWikibar and legacyMarkdown settings

AboutTheAuthor2 0.2 - 2025.06.12
===========================================================
* Fix backend script

AboutTheAuthor2 0.1 - 2025.06.08
===========================================================
* Require Dotclear 2.34
* Require PHP 8.1+
* Can use plugin commentWikiBar
* Can use plugin FrontendSession
* Add option to add signature after post content
* Add option to add signature on widget on post page
* Add option to add signtaure after comment content
* Add option to disable defaut CSS
* Add form to blog preferences page
* Add form to user preferences page
* Add form to plugin FrontendSession page
* Add behavior to support more public pages (default to post)
