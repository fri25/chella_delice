# Architecture – Les Délices De Chella

Document de référence technique, dérivé du [cahier des charges](../Cahier%20des%20charges%20–%20Site%20catalogue%20Les%20Délices%20De%20Chella.md).

## 1. Choix techniques

| Couche | Choix | Pourquoi |
| --- | --- | --- |
| Langage / framework | PHP 8.4, **Laravel 13** | Hébergeable partout (mutualisé au Bénin), écosystème complet : files d'attente, mails, planificateur, validation |
| Base de données | **MySQL 8 / MariaDB** (XAMPP en local) | Standard chez les hébergeurs |
| Front public | **Blade + Tailwind CSS 4 + Alpine.js** (Vite) | Rendu serveur : SEO, aperçus WhatsApp/Facebook (Open Graph), pages légères en 3G. Pas de SPA |
| Back-office | **Filament 5** (sous un chemin privé, `ADMIN_PATH`) | Interface d'administration responsive prête à l'emploi : la pâtissière gère tout depuis son téléphone |
| Images | `intervention/image` → conversion **WebP** + 3 tailles (thumb 400, medium 800, large 1600), `loading="lazy"` | Exigence < 3 s en 3G |
| Paiement | **FedaPay** (par défaut) ou **KkiaPay**, derrière une interface `PaymentGateway` | Changer d'agrégateur sans toucher au métier ; aucune donnée de paiement stockée |
| Notifications | Notifications Laravel en file d'attente : **e-mail** (SMTP) + **WhatsApp** (canal dédié, API configurable) | Alerte admin à chaque commande / paiement |
| Anti-spam | Honeypot + limitation de débit (`RateLimiter`) sur tous les formulaires | Pas de captcha pénible sur mobile |
| SEO | Composant `<x-seo>` (title, description, OG, Twitter), `sitemap.xml`, données structurées `Bakery` / `Product` | Référencement local « gâteau d'anniversaire Akassato » |
| Sauvegardes | `spatie/laravel-backup` quotidien (BDD + `storage/app/public`) | Exigence de sauvegarde quotidienne |
| Files / cron | Driver `database` ; cron unique `schedule:run` qui lance aussi `queue:work --stop-when-empty` | Compatible hébergement mutualisé |

## 2. Vue d'ensemble

```
            Facebook / TikTok / WhatsApp (mobile)
                            │
                            ▼
 ┌───────────────────────── Laravel ──────────────────────────┐
 │  Front public (Blade)          Back-office (Filament)      │
 │  Controllers ──► Services ◄── Resources / Pages / Widgets  │
 │                     │                                       │
 │   CartService  PriceCalculator  AvailabilityService         │
 │   OrderService  PaymentManager ──► FedaPay | KkiaPay        │
 │   Events ──► Listeners ──► Notifications (mail, WhatsApp)   │
 │                     │                                       │
 │                  Eloquent ──► MySQL                         │
 └─────────────────────────────────────────────────────────────┘
        ▲ webhook paiement (source de vérité)
```

Règle d'or : **la logique métier vit dans `app/Services`**, jamais dans les contrôleurs ni dans Filament. Le front et le back-office appellent les mêmes services (ex. changement de statut → `OrderService::transition()`).

## 3. Modèle de données

```
categories 1─* products *─* events (occasions)
products 1─* product_images
products 1─* product_variants          (tailles / nombre de parts + prix)
products *─* option_groups 1─* options (parfum, garniture… + supplément)
orders 1─* order_items                 (instantané nom/prix/options au moment de la commande)
orders 1─* payments
orders 1─* order_status_histories
orders *─1 delivery_zones
orders *─1 promo_codes
reviews *─1 products (optionnel)
gallery_items *─1 events               (« Nos réalisations »)
quote_requests, offers, blocked_dates, settings, users
```

| Table | Rôle | Champs clés |
| --- | --- | --- |
| `categories` | Gâteaux d'événement, viennoiseries, snacks, petits fours, traiteur | `slug`, `position`, `is_visible` |
| `events` | Filtres d'occasion : anniversaire, mariage, baptême… | `slug`, `position` |
| `products` | Fiche produit | `availability` (`on_order` / `available`), `base_price`, `min_lead_hours`, `is_customizable`, `is_featured`, `is_visible`, `seo_*` |
| `product_variants` | Tailles ou nombre de parts | `label`, `servings`, `price` |
| `option_groups` / `options` | Options de personnalisation réutilisables | `selection` (`single`/`multiple`), `is_required` ; `price_delta` |
| `orders` | Commande | `number` (CHD-2026-00042), `tracking_token`, client (nom, téléphone, e-mail, quartier), `fulfillment` (`pickup`/`delivery`), `scheduled_at`, montants (`subtotal`, `delivery_fee`, `discount`, `total`, `deposit_amount`, `amount_paid`), `payment_mode`, `status`, `payment_status` |
| `order_items` | Lignes | snapshots `product_name`, `variant_label`, `unit_price`, `customization` (JSON : parfum, garniture, texte, thème, couleurs), `inspiration_photo` |
| `payments` | Transactions Mobile Money | `provider`, `provider_reference`, `kind` (`deposit`/`balance`), `amount`, `status`, `payload` |
| `order_status_histories` | Journal des statuts | `from`, `to`, `note`, `user_id` |
| `delivery_zones` | Akassato, Abomey-Calavi, Cotonou… | `fee`, `is_active` |
| `blocked_dates` | Jours complets ou de fermeture | `date`, `reason` |
| `reviews` | Avis clients | `rating` 1–5, `status` (`pending`/`approved`/`rejected`) |
| `quote_requests` | Devis traiteur / grandes quantités | `guests`, `budget`, `event_date`, `status` |
| `promo_codes` | Codes promo | `type` (`percent`/`fixed`), `value`, période, `max_uses` |
| `offers` | Mises en avant saisonnières (Noël, fête des mères) | image, lien, période |
| `gallery_items` | Réalisations | image, `event_id` |
| `settings` | Réglages clé/valeur éditables | taux d'acompte, seuil « payer au retrait », horaires, WhatsApp, réseaux, capacité journalière |

Tous les montants sont des **entiers en FCFA** (pas de centimes).

## 4. Enums métier (`app/Enums`)

- `OrderStatus` : `pending_payment` → `received` → `confirmed` → `in_preparation` → `ready` → `delivered` ; `cancelled` depuis tout statut non final. Les transitions autorisées sont définies dans l'enum.
- `PaymentStatus` : `unpaid`, `deposit_paid`, `paid`, `refunded`.
- `PaymentMode` : `deposit_online`, `full_online`, `on_pickup` (payer au retrait / à la livraison).
- `FulfillmentType` : `pickup`, `delivery`.
- `ProductAvailability`, `ReviewStatus`, `QuoteStatus`, `PaymentProvider`.

## 5. Services (`app/Services`)

| Service | Responsabilité |
| --- | --- |
| `Cart\CartService` | Panier en session (aucun compte) : ajout, modification, retrait, lignes avec personnalisation |
| `Pricing\PriceCalculator` | Prix d'une ligne (variante + options), totaux, frais de zone, code promo, acompte. **Recalcul côté serveur à chaque étape** ; Alpine.js n'affiche qu'une estimation |
| `Scheduling\AvailabilityService` | Première date possible = maintenant + max(`min_lead_hours`) du panier ; exclut `blocked_dates`, jours de fermeture, jours ayant atteint la capacité |
| `Orders\OrderService` | Création de la commande (transaction BDD), numérotation, transitions de statut + historique, déclenchement des événements |
| `Orders\OrderNumberGenerator` | `CHD-{année}-{séquence sur 5 chiffres}` |
| `Payments\PaymentGateway` (interface) | `initiate(Payment, returnUrl): PaymentIntent`, `parseWebhook(Request): ?PaymentResult`, `fetch(reference): PaymentResult` |
| `Payments\Gateways\*` | `FedaPayGateway`, `KkiaPayGateway`, `FakeGateway` (dev/tests) ; choisie par `PAYMENT_PROVIDER` |
| `Payments\PaymentManager` | Résout la passerelle, enregistre `payments`, applique le résultat à la commande (idempotent) |
| `WhatsApp\WhatsAppLink` | Liens `wa.me` pré-remplis (récapitulatif client, bouton flottant, fiche produit) |
| `WhatsApp\WhatsAppNotifier` (interface) | Envoi automatique à l'admin ; pilote configurable (`log` en dev, API WhatsApp Cloud ou passerelle en prod) |
| `Settings\Settings` | Lecture des réglages en cache, écriture depuis Filament |

## 6. Parcours de commande

```
Catalogue → Fiche produit ──(personnalisation, prix live)──► Panier
   → Livraison & date (dates bloquées grisées) → Coordonnées → Récapitulatif
   → POST /commande ── OrderService::place()
        ├─ mode on_pickup (petite commande sans sur-mesure) → status=received
        └─ mode deposit_online → status=pending_payment
               → PaymentManager::initiate() → redirection FedaPay/KkiaPay
               → retour client /paiement/retour (affichage seulement)
               → webhook /webhooks/paiement/{provider} (source de vérité)
                    → payment approved → status=received, payment_status=deposit_paid
   → Page confirmation (numéro, lien WhatsApp pré-rempli, lien de suivi)
   → Événement OrderPlaced / PaymentSucceeded → notifications admin (WhatsApp + e-mail) et client (e-mail si fourni)
```

Règles :
- « Payer au retrait » n'est proposé que si aucun article n'est sur mesure **et** total ≤ `settings.pay_on_pickup_max`.
- Une commande `pending_payment` non payée après 24 h est annulée par une tâche planifiée (`orders:expire-unpaid`).
- Suivi : `/suivi/{number}?t={tracking_token}` (jeton non devinable, pas de compte).

## 7. Routes publiques

| Méthode | URL | Contrôleur |
| --- | --- | --- |
| GET | `/` | `HomeController` |
| GET | `/catalogue` (`?categorie=&occasion=&prix_min=&prix_max=&q=`) | `CatalogController@index` |
| GET | `/catalogue/{category}` | `CatalogController@category` |
| GET | `/occasions/{event}` | `CatalogController@event` |
| GET | `/produit/{product}` | `ProductController@show` |
| GET | `/realisations` | `GalleryController` |
| GET/POST/PATCH/DELETE | `/panier…` | `CartController` |
| GET/POST | `/commande` , `/commande/recapitulatif` | `CheckoutController` |
| GET | `/commande/{order}/confirmation` | `OrderController@confirmation` |
| GET | `/suivi`, `/suivi/{order}` | `OrderController@track` |
| GET | `/paiement/retour/{order}` | `PaymentController@return` |
| POST | `/webhooks/paiement/{provider}` (hors CSRF) | `Webhooks\PaymentWebhookController` |
| GET/POST | `/devis` | `QuoteController` |
| GET/POST | `/avis` | `ReviewController` |
| GET | `/a-propos`, `/contact`, `/mentions-legales`, `/confidentialite` | `PageController` |
| GET | `/sitemap.xml` | `SitemapController` |

Les URL sont en français (SEO local). Back-office : `/{ADMIN_PATH}` (valeur non évidente définie dans `.env`).

## 8. Back-office (Filament)

| Module du CDC | Implémentation |
| --- | --- |
| Tableau de bord | Widgets : commandes du jour / semaine, CA, acomptes reçus, top produits |
| Commandes | `OrderResource` : filtres date/statut, détail complet (photo d'inspiration), actions de statut (via `OrderService`), impression, export CSV |
| Calendrier | Page `OrderCalendar` (vue par date de retrait) + `BlockedDateResource` |
| Catalogue | `ProductResource` (variantes, images, options en relation), `OptionGroupResource` |
| Catégories et événements | `CategoryResource`, `EventResource` |
| Livraison | `DeliveryZoneResource` |
| Paiements | `PaymentResource` (lecture seule) + taux d'acompte dans la page Réglages |
| Avis | `ReviewResource` avec actions Approuver / Refuser |
| Promotions | `PromoCodeResource`, `OfferResource` |
| Devis | `QuoteRequestResource` |
| Réalisations | `GalleryItemResource` |
| Réglages | Page `ManageSettings` (horaires, acompte, seuils, contacts, réseaux) |

## 9. Arborescence du code

```
app/
  Console/Commands/          PurgePersonalData (privacy:purge)
  Enums/                     statuts et types métier
  Events/ Listeners/         OrderPlaced, PaymentSucceeded, OrderStatusChanged
  Filament/                  Resources, Pages, Widgets du back-office
  Http/
    Controllers/             contrôleurs publics (minces)
    Controllers/Webhooks/    webhooks paiement
    Requests/                validation (CheckoutRequest, QuoteRequest…)
    Middleware/              SecurityHeaders
  Models/
  Notifications/             NewOrderForAdmin, OrderReceivedForCustomer…
  Services/                  Cart, Pricing, Scheduling, Orders, Payments, WhatsApp, Settings, Media
config/shop.php              réglages par défaut (devise, acompte, admin path, paiement)
database/migrations, seeders (catégories, occasions, zones, réglages, admin)
resources/views/
  layouts/app.blade.php      en-tête, pied, bouton WhatsApp flottant
  components/                product-card, price, seo, whatsapp-button…
  pages/                     home, catalog, product, gallery, cart, checkout, order, quote, reviews, static
routes/web.php, routes/console.php
docs/                        ce document, DEPLOIEMENT.md, guide d'utilisation (à venir)
```

## 10. Non fonctionnel

- **Performance** : images converties en WebP (grande version 1600 px + miniature 600 px pour les grilles), lazy-loading, polices système, CSS public ≈ 8 Ko et JS ≈ 20 Ko compressés (le back-office a son propre thème), `php artisan optimize` en prod. Cache des requêtes catalogue à ajouter si besoin après mesure.
- **Sécurité** : HTTPS forcé en prod, en-têtes de sécurité (`SecurityHeaders` : nosniff, SAMEORIGIN, Referrer-Policy, Permissions-Policy, HSTS en prod), admin sur chemin privé + mot de passe fort + limitation des tentatives, webhooks vérifiés par signature, uploads limités (images, 5 Mo, revalidées), honeypot + rate limit. Pages d’erreur 403/404/419/429/500/503 en français, autonomes (s’affichent même si la base est en panne).
- **Sauvegardes** : `spatie/laravel-backup`, chaque nuit, base + fichiers envoyés, alerte e-mail en cas d’échec ; copie distante via `BACKUP_DISKS`.
- **Données personnelles** : seules les données nécessaires à la commande ; pages mentions légales / confidentialité (Code du numérique du Bénin) ; `privacy:purge` (mensuel) anonymise les commandes terminées après `DATA_RETENTION_MONTHS` (24 par défaut : nom, téléphone, e-mail, adresse, message sur le gâteau, photo d’inspiration, réponse brute de l’agrégateur) en gardant montants et articles pour les statistiques, et supprime les vieilles demandes de devis.
- **Mesure d'audience** : Plausible ou Google Analytics 4 activable par `ANALYTICS_PROVIDER` / `ANALYTICS_ID` (désactivé par défaut) + statistiques de commandes dans le tableau de bord.
- **Tests** : PHPUnit — tests unitaires des services (prix, disponibilité, transitions) et tests de fonctionnalité du parcours de commande avec passerelle simulée (`FakeGateway`) et réponses FedaPay simulées (`Http::fake`).

## 11. État d’avancement (13/12/2026)

| Élément | État |
| --- | --- |
| Socle : Laravel 13, MySQL, modèle de données, enums, services | ✅ |
| Site public complet : accueil, catalogue (filtres, recherche), fiche produit (prix live), réalisations, panier, commande en 4 blocs, récapitulatif, confirmation, suivi (lien secret ou numéro + téléphone), devis, avis, contact, à propos, pages légales | ✅ style provisoire, en attente de maquette / logo |
| Règles métier : délai minimum, jours bloqués, capacité journalière, jours de fermeture, créneaux horaires, acompte, « payer au retrait » limité | ✅ revérifiées côté serveur au récapitulatif et à la validation |
| Paiement FedaPay (création, redirection, retour, webhook signé + relecture API, idempotence) | ✅ à valider en sandbox (voir §13) |
| KkiaPay | ⏳ interface prête, non implémentée (FedaPay suffit pour la V1) |
| Back-office : tableau de bord, commandes (onglets, filtres, fiche, actions de statut, impression, export CSV), calendrier, catalogue (photos, tailles, options), catégories, occasions, réalisations, zones, jours bloqués, avis (modération), codes promo, offres, devis, paiements (lecture seule), réglages | ✅ |
| Photos : conversion WebP + miniature automatiques ; photos d’inspiration client sur disque privé | ✅ |
| Notifications : nouvelle commande / devis → e-mail + cloche back-office + WhatsApp ; récapitulatif e-mail au client | ✅ WhatsApp en pilote `log` tant qu’aucune API n’est configurée |
| Préparation production : pages d’erreur, en-têtes de sécurité, sauvegardes quotidiennes, anonymisation planifiée, mesure d’audience, image de partage provisoire, guide `docs/DEPLOIEMENT.md` | ✅ |
| Tests | ✅ 29 tests de fonctionnalité |

## 13. Reste à faire avant la mise en ligne

1. **FedaPay sandbox** : créer le compte, renseigner `FEDAPAY_*`, passer une vraie transaction de test. Points à confirmer (non documentés dans le SDK) : champs exacts du corps de création, présence de `url` dans la réponse token, nom de l’en-tête de signature du webhook (`FEDAPAY_WEBHOOK_HEADER`). Déclarer l’URL de webhook `https://<domaine>/webhooks/paiement/fedapay`.
2. **Contenus cliente** : logo, photos, grille tarifaire réelle, délais, zones et frais, horaires, texte « À propos », mentions légales (IFU/RCCM, hébergeur), durée de conservation des données.
3. **Maquette** : valider la charte (couleurs provisoires dans `resources/css/app.css`) et remplacer l’image de partage provisoire `public/images/og-default.jpg` (1200 × 630, photo + logo).
4. **WhatsApp automatique** pour la pâtissière : choisir un fournisseur (WhatsApp Cloud API ou passerelle) ; sinon l’alerte reste par e-mail + back-office.
5. **Hébergement** : choisir l’hébergeur puis suivre `docs/DEPLOIEMENT.md` (SMTP, cron, HTTPS, `ADMIN_PATH`, disque de sauvegarde distant, Search Console, fiche Google Business).

## 14. Ordre de développement suivi

1. Socle : migrations, modèles, seeders, mise en page mobile, composants.
2. Catalogue public (liste, filtres, recherche, fiche produit, réalisations).
3. Personnalisation + panier + `PriceCalculator`.
4. Checkout + `AvailabilityService` + `OrderService` + pages confirmation / suivi.
5. Paiement FedaPay (sandbox) + webhooks.
6. Back-office Filament (commandes, catalogue, calendrier, réglages).
7. Notifications, devis, avis, promotions.
8. SEO, performance, sauvegardes, pages légales, tests de bout en bout, mise en ligne.
