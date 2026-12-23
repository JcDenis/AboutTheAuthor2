# AboutTheAuthor2 : guide d'utilisation

AboutTheAuthor2 ajoute un bloc « A propos de l'auteur » à la fin des billets et des commentaires. Ce bloc affiche la signature de l'auteur, et, si vous le souhaitez, son nombre de billets et de commentaires.

## Sommaire

* [Avant de commencer](#avant-de-commencer)
* [Régler le plugin pour le blog](#régler-le-plugin-pour-le-blog)
* [Écrire sa signature](#écrire-sa-signature)
* [Modifier sa signature depuis le blog public](#modifier-sa-signature-depuis-le-blog-public)
* [Ce que voient les visiteurs](#ce-que-voient-les-visiteurs)
* [Le widget](#le-widget)
* [À savoir](#à-savoir)

## Avant de commencer

AboutTheAuthor2 a besoin du plugin **commentsWikibar** 9.3 ou plus récent (la Wikibarre). Sans lui, aucune signature n'est affichée ni modifiable, et un avertissement le rappelle dans les réglages du plugin (*Paramètres du blog*). Le reste (widget, nombre de billets et de commentaires) fonctionne quand même.

Installez-le, puis allez dans le menu *Plugins*, cliquez sur *Wikibarre* et cochez *Activer la Wikibarre*.

Le plugin **FrontendSession** est facultatif (version 0.46 ou plus s'il est installé). Il permet aux auteurs de modifier leur signature depuis le blog public.

## Régler le plugin pour le blog

Allez dans *Paramètres du blog*, ouvrez la section *Paramètres des plugins pour ce blog*, puis le bloc *A propos de l'auteur*.

![Réglages du blog](img/reglages-blog.png)

Les options :

* *Activer les signatures d'utilisateurs à la fin des billets*.
* *Activer les signatures d'utilisateurs à la fin des commentaires*.
* *Activer la feuille de style par default* : une mise en forme simple, utilisée seulement avec les thèmes du jeu de templates « dotty ».
* *Afficher le nombre de billets de l'auteur*.
* *Afficher le nombre de commentaires de l'auteur*.

Enregistrez avec le bouton en bas de la page.

## Écrire sa signature

Chaque utilisateur écrit sa propre signature.

Cliquez sur *Préférences* en haut à droite, puis sur l'onglet *Mes options*. Dans le bloc *A propos de l'auteur*, écrivez votre texte dans *Bloc de signature*.

![Signature dans les préférences](img/preferences-signature.png)

La barre d'outils vous aide à mettre en forme le texte. Enregistrez avec le bouton en bas de la page.

Un super administrateur peut aussi écrire la signature d'un autre utilisateur, depuis la page de modification de cet utilisateur.

## Modifier sa signature depuis le blog public

Si FrontendSession est activé, un auteur connecté sur le blog public peut modifier son profil. Il voit, dans le bloc *Profil* ajouté par AboutTheAuthor2 sur la page de son compte :

* *URL de votre site* ;
* *Bloc de signature* : 250 caractères au maximum.

![Profil sur le blog public](img/profil-public.png)

Le pseudonyme, le prénom et le nom se modifient dans l'autre bloc *Profil*, celui de FrontendSession (voir le [guide de FrontendSession](https://github.com/JcDenis/FrontendSession/blob/master/docs/fr/utilisation.md)).

## Ce que voient les visiteurs

Le bloc est affiché à la fin du billet, sur la page du billet :

![Signature d'un billet](img/public-signature-billet.png)

Il est aussi affiché sous chaque commentaire écrit par un auteur du blog :

![Signature d'un commentaire](img/public-signature-commentaire.png)

Le blog retrouve l'auteur d'un billet ou d'un commentaire par son adresse e-mail. Les commentaires des visiteurs qui ne sont pas des auteurs n'ont pas de signature.

Si vous avez coché les options de comptage, le bloc ajoute le nombre de billets et de commentaires de l'auteur :

![Signature avec les nombres](img/public-compteurs.png)

Le bloc n'est pas affiché si l'auteur n'a pas de signature et que les nombres sont masqués.

## Le widget

Le plugin fournit aussi un widget. Il affiche le bloc de l'auteur du billet affiché, dans un volet de votre thème.

Allez dans la page *Widgets* et ajoutez *A propos de l'auteur* au volet de votre choix. Ses réglages :

* *Titre (optionnel)* ;
* *Afficher le nombre de billets de l'auteur* ;
* *Afficher le nombre de commentaires de l'auteur* ;
* *Afficher la signature de l'auteur* ;
* *Contenu seul (sans boîte englobante)*, *Classe CSS supplémentaire* et *Hors ligne*, comme pour les autres widgets.

![Réglages du widget](img/widget-reglages.png)

Le widget n'apparaît que sur les pages qui affichent un billet, et seulement s'il a quelque chose à montrer : la signature de l'auteur ou un des deux nombres.

![Le widget](img/public-widget.png)

## À savoir

* La signature est mise en forme avec la syntaxe wiki, ou avec Markdown si votre blog utilise Markdown pour les commentaires. Pour profiter de toute la syntaxe wiki, cochez *Autoriser la syntaxe wiki pour les commentaires* dans les paramètres du blog. Sinon, seule la syntaxe wiki simple est comprise.
* Les nombres de billets et de commentaires sont ceux du blog courant, comptés par adresse e-mail. Seuls les billets et les commentaires publiés sont comptés.
* Les rétroliens (trackbacks) n'affichent jamais de signature.
