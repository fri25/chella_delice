# Cahier des charges – Site catalogue Les Délices De Chella

Dec 11, 2026 · @mel

## Contexte

Les Délices De Chella veut un site catalogue où ses clients choisissent un produit et passent commande en ligne, sans dépendre uniquement de WhatsApp.

| Élément | Situation actuelle |
| --- | --- |
| Activité | Pâtisserie : gâteaux d'anniversaire, de mariage, de baptême, de communion, de confirmation et de baby shower ; viennoiseries et snacks (brioches, croissants, chocolatines, friands, mini-pizzas, sandwichs) ; petits fours, mignardises et service traiteur |
| Adresse | Carrefour Gouhoue, Adjagbo, Akassato (Ouémé, Bénin) |
| Contact | 01 53 98 91 41 (appels et WhatsApp), michellealidasekotoagbessi@gmail.com |
| Présence en ligne | Profil Facebook personnel (667 abonnés, 1 avis), compte TikTok @les.delices.de.chella |
| Prise de commande | Uniquement par WhatsApp, appel ou Messenger |
| Tarifs | Grille tarifaire publiée en image sur Facebook |

Aujourd'hui, chaque commande demande un échange manuel pour présenter les modèles, les prix et noter les détails (date, nombre de parts, thème). Les informations se perdent dans les conversations, et le catalogue n'existe que sous forme de photos sur Facebook.

## Objectifs du projet

Le site doit permettre à un client de trouver le bon produit, de le personnaliser et d'envoyer une commande complète en moins de 5 minutes.

1. Présenter tout le catalogue avec photos, descriptions et prix, classé par catégorie et par événement.
2. Recevoir des commandes complètes (produit, date, quantité, personnalisation, mode de retrait) sans aller-retour sur WhatsApp.
3. Sécuriser les commandes sur mesure avec un acompte payé par Mobile Money.
4. Donner à la pâtisserie un tableau de bord simple pour suivre les commandes et mettre à jour le catalogue elle-même.
5. Renforcer la crédibilité de la marque : site à son nom, avis clients, lien partageable sur Facebook, TikTok et WhatsApp.

## Utilisateurs cibles

Le site sert trois profils, et la quasi-totalité des visiteurs arrivera sur mobile depuis Facebook, TikTok ou WhatsApp.

| Profil | Besoin principal | Ce que le site doit lui offrir |
| --- | --- | --- |
| Particulier qui prépare un événement (anniversaire, mariage, baptême, baby shower) | Commander un gâteau personnalisé pour une date précise | Galerie par événement, formulaire de personnalisation, choix de date, acompte |
| Client du quotidien | Acheter viennoiseries et snacks rapidement | Catalogue simple, panier, retrait ou livraison |
| Entreprise, église ou association | Commander du traiteur, des petits fours ou de grandes quantités | Demande de devis avec nombre de personnes et budget |
| La pâtissière (administratrice) | Suivre les commandes et gérer son catalogue | Tableau de bord sur téléphone, notifications WhatsApp et e-mail |

## Arborescence du site

&#91;embedded content: arborescence du site · 6 pages, parcours de commande en 5 étapes\]

Toutes les pages publiques partent de l'accueil ; le catalogue ouvre le parcours de commande. L'espace administrateur est accessible par un lien privé séparé.

## Fonctionnalités côté client

Le parcours client tient en quatre étapes : je choisis, je personnalise, je commande, je paie l'acompte.

### Catalogue

- Catégories : gâteaux d'événement, viennoiseries, snacks, petits fours et mignardises, traiteur.
- Filtre par événement (anniversaire, mariage, baptême, communion, baby shower) et par fourchette de prix.
- Fiche produit : plusieurs photos, description, tailles ou nombre de parts avec prix, délai minimum de commande, mention « sur commande » ou « disponible ».
- Recherche par mot-clé.
- Section « Nos réalisations » : galerie de gâteaux déjà livrés, pour inspirer les clients.

### Personnalisation d'un gâteau

- Choix du nombre de parts ou de la taille, du parfum et de la garniture.
- Texte à écrire sur le gâteau et thème ou couleurs souhaités.
- Envoi d'une photo d'inspiration (modèle vu ailleurs).
- Le prix se met à jour selon les options choisies.

### Panier et commande

- Panier avec plusieurs produits.
- Choix de la date et de l'heure de retrait ou de livraison ; les dates trop proches (délai minimum non respecté) sont bloquées.
- Mode de récupération : retrait à la boutique d'Akassato ou livraison, avec frais selon la zone.
- Formulaire client : nom, téléphone WhatsApp, quartier, remarques. Pas de création de compte obligatoire.
- Récapitulatif avant validation.

### Paiement

- Acompte en ligne par Mobile Money (MTN MoMo, Moov Money) via un agrégateur comme FedaPay ou KkiaPay ; pourcentage fixé par la pâtisserie (par exemple 50 %).
- Option « payer à la livraison ou au retrait » pour les petites commandes du quotidien.

### Après la commande

- Page de confirmation avec numéro de commande.
- Récapitulatif envoyé par WhatsApp (lien pré-rempli) et par e-mail si fourni.
- Suivi du statut : reçue, confirmée, en préparation, prête, livrée.

### Autres pages et éléments

- Accueil : bannière, produits phares, offres du moment (Noël, Nouvel An, fête des mères).
- Demande de devis pour le traiteur et les grandes quantités.
- Avis clients avec note, publiés après validation.
- Bouton WhatsApp flottant sur toutes les pages.
- À propos, contact avec carte Google Maps, horaires, liens Facebook et TikTok.

## Fonctionnalités d'administration

La pâtissière gère tout depuis son téléphone, sans compétence technique.

| Module | Fonctions |
| --- | --- |
| Tableau de bord | Commandes du jour et de la semaine, chiffre d'affaires, acomptes reçus, produits les plus vendus |
| Commandes | Liste filtrable par date et statut, détail complet (options, photo d'inspiration, client), changement de statut, impression ou export |
| Calendrier | Vue des commandes par date de retrait ou livraison ; blocage des jours complets ou de fermeture |
| Catalogue | Ajout, modification et masquage des produits, photos, prix, options de personnalisation, délai minimum |
| Catégories et événements | Gestion des catégories et des filtres d'événement |
| Livraison | Zones (Akassato, Abomey-Calavi, Cotonou…) et frais par zone |
| Paiements | Historique des acomptes Mobile Money, réglage du pourcentage d'acompte |
| Avis clients | Validation ou refus avant publication |
| Promotions | Codes promo et mise en avant d'offres saisonnières |
| Notifications | Alerte WhatsApp et e-mail à chaque nouvelle commande ou paiement |

## Exigences techniques et non fonctionnelles

- **Mobile d'abord** : conçu pour smartphone, testé sur Android d'entrée de gamme.
- **Rapidité** : pages chargées en moins de 3 secondes en 3G/4G ; images compressées (WebP) et chargement progressif.
- **Nom de domaine** : par exemple lesdelicesdechella.com ou .bj, avec certificat SSL (HTTPS).
- **Hébergement** fiable avec sauvegarde automatique quotidienne.
- **Paiement** : intégration d'un agrégateur Mobile Money béninois (FedaPay ou KkiaPay) ; aucune donnée de paiement stockée sur le site.
- **Sécurité** : accès administrateur protégé par mot de passe fort, protection anti-spam des formulaires.
- **Référencement** : titres et descriptions optimisés (« gâteau d'anniversaire Akassato », « pâtisserie Abomey-Calavi »), fiche Google Business liée.
- **Partage** : aperçu soigné (image et titre) quand un lien est partagé sur WhatsApp et Facebook.
- **Langue** : français ; prix en FCFA.
- **Mesure d'audience** : statistiques de visites et de commandes.
- **Données personnelles** : mentions légales et politique de confidentialité conformes au Code du numérique du Bénin.

## Contenus à fournir par la cliente

Le site peut être mis en ligne dès que ces éléments sont réunis :

- [ ] Logo en bonne qualité
- [ ] Liste des produits avec prix, tailles ou nombre de parts, parfums et options
- [ ] Photos des produits et des réalisations (au moins 3 par catégorie)
- [ ] Délai minimum de commande pour chaque type de gâteau
- [ ] Pourcentage d'acompte et règles d'annulation
- [ ] Zones de livraison et frais
- [ ] Horaires d'ouverture
- [ ] Compte Mobile Money et pièces demandées par l'agrégateur de paiement (FedaPay ou KkiaPay)
- [ ] Court texte de présentation de la pâtisserie
- [ ] Choix du nom de domaine

## Livrables, étapes et maintenance

Le projet se déroule en cinq étapes, sur environ 4 à 6 semaines après réception des contenus (estimation à confirmer).

1. **Cadrage** : validation de ce cahier des charges, collecte des contenus.
2. **Maquette** : design des pages principales sur mobile, validé par la cliente.
3. **Développement** : catalogue, commande, paiement, back-office.
4. **Tests et mise en ligne** : commandes et paiements de test, corrections, mise en ligne sur le nom de domaine.
5. **Formation** : prise en main du back-office par la pâtissière (une séance), avec un guide d'utilisation.

**Livrables** : site en ligne, accès administrateur, guide d'utilisation, codes d'accès (domaine, hébergement, paiement) remis à la cliente.

**Maintenance** (en option, au mois) : mises à jour de sécurité, sauvegardes, petites modifications, ajout de produits si la cliente le souhaite.

## Hors périmètre et évolutions possibles

Ces éléments ne sont pas inclus dans cette première version, mais peuvent être ajoutés plus tard :

- Application mobile Android ou iOS
- Programme de fidélité (points, réductions pour clients réguliers)
- Comptes clients avec historique de commandes
- Shooting photo professionnel des produits
- Gestion des réseaux sociaux et campagnes publicitaires Facebook et TikTok
- Gestion de stock des ingrédients
