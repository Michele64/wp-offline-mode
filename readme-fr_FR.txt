=== Mode hors ligne ===
Contributors: Michele64
Tags: offline, maintenance
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Met le site hors ligne : message dans la barre d'administration, image d'arrière-plan au choix et texte libre avec lien e-mail masqué.

== Description ==

Mode hors ligne simple : les visiteurs voient une page hors ligne (HTTP 503), les administrateurs voient le site normalement. Un message rouge apparaît dans la barre d'administration tant que le mode est actif.

* Image d'arrière-plan issue de la médiathèque
* Texte libre avec lien e-mail masqué : [email]nom@exemple.fr[/email] ou [email=nom@exemple.fr]Texte du lien[/email]
* Mises à jour automatiques via GitHub

== Installation ==

1. Téléversez le dossier `wp-offline-mode` dans `wp-content/plugins/`.
2. Activez le plugin.
3. Configurez-le sous Réglages → Mode hors ligne.

== Changelog ==

= 1.3.0 =
* Nouveau : lien direct — un code secret dans les réglages produit un lien qui permet à un client de voir le site sans se connecter. La visite pose un cookie HttpOnly et le code secret ne reste pas dans la barre d’adresse. Validité en jours, 0 = jusqu’à la fermeture du navigateur.
* Le cookie ne contient qu’un hachage du code, jamais le code lui-même ; changer le code invalide les liens existants.

= 1.2.5 =
* Le bloc de texte s’élargit désormais avec le titre : au moins 620 px de large, plus large seulement si le titre a besoin de plus de place sur une ligne. Le texte libre garde une longueur lisible (60ch).
* Un bloc haut n’est plus coupé : la page défile lorsque le bloc est plus haut que la fenêtre.

= 1.2.4 =
* Nouveau : le bloc de texte de la page hors ligne peut être dimensionné en largeur et en hauteur (champs « Largeur » et « Hauteur » en px ; vide = automatique : 620 px de large, aussi haut que le texte).
* Page de réglages : le champ de texte revient dans la colonne d’étiquettes habituelle (annule la modification de 1.2.3).

= 1.2.3 =
* Page de réglages : le champ de texte occupe désormais toute la largeur (comme le titre de la page) et sa hauteur peut être étirée et est mémorisée.

= 1.2.2 =
* En-tête du plugin : ajout de `Update URI` (identique à l’URI du plugin), afin que les mises à jour proviennent du dépôt GitHub.

= 1.2.1 =
* Page de réglages : les libellés sont désormais alignés avec leurs champs.

= 1.2.0 =
* Nouveau : honeypot. La page hors ligne contient un lien e-mail leurre caché que seuls les robots de spam lisent (activé par défaut ; adresse leurre personnalisable, par défaut spam-trap@votre-domaine).

= 1.1.5 =
* Le bouton e-mail de l'éditeur affiche désormais une icône d'enveloppe au lieu d'un « @ ».

= 1.1.4 =
* Le bouton e-mail de l'éditeur ne dépend plus du chargement par WordPress d'un fichier de plugin TinyMCE externe (ce qui n'avait pas lieu sur certaines installations) ; il est désormais ajouté directement par le script de la page de réglages, dans les onglets Visuel et Texte.

= 1.1.3 =
* Le bouton e-mail de l'éditeur est désormais toujours visible (un « @ » en texte au lieu d'une icône dépendant de la police d'icônes) et un bouton « @ email » est ajouté dans l'onglet Texte de l'éditeur.

= 1.1.2 =
* Ajout de traductions : espagnol, portugais (Brésil), néerlandais, polonais, japonais et chinois (simplifié) ; « Tested up to » passé à WordPress 7.2.

= 1.1.1 =
* Correction : « Testé jusqu'à » passé à 7.1 (supprime l'avertissement de compatibilité dans les détails de l'extension). La fenêtre de détails affiche désormais le readme-<locale>.txt localisé. La recherche de mises à jour ne s'exécute que dans l'administration et via cron (Plugin Update Checker 6.0) ; constante facultative OFFLINE_MODE_GITHUB_TOKEN.

= 1.1.0 =
* Nouveau : bouton dans la barre de l'éditeur pour insérer un lien e-mail masqué (adresse et texte du lien facultatif).

= 1.0.2 =
* Slug de l'extension renommé en wp-offline-mode (dossier, fichier principal, text domain, dépôt GitHub).

= 1.0.1 =
* La langue source est désormais l'anglais ; le français est fourni comme traduction.

= 1.0.0 =
* Première version.
