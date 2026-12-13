# Mise en production — Les Délices De Chella

Guide pas à pas pour un hébergement mutualisé ou un petit VPS (cPanel, o2switch, Hostinger, etc.).

## 1. Prérequis de l’hébergement

- PHP **8.4** avec les extensions `gd` (avec WebP), `intl`, `zip`, `pdo_mysql`, `mbstring`, `fileinfo`, `openssl`, `curl`.
- MySQL 8 ou MariaDB 10.6+, base en `utf8mb4`.
- Accès SSH, Composer, et une **tâche cron** à la minute.
- `mysqldump` disponible (sauvegardes). Sinon, renseigner `DB_DUMP_BINARY_PATH`.
- Certificat HTTPS (Let’s Encrypt, souvent gratuit chez l’hébergeur).
- La **racine web du domaine doit pointer sur le dossier `public/`**, jamais sur la racine du projet.

## 2. Première installation

```bash
# Sur le poste de développement : compiler les assets (Node n'est pas nécessaire sur le serveur)
npm ci && npm run build          # produit public/build/

# Envoyer le projet sur le serveur (sans vendor/, node_modules/, .env, storage/app/backups)
# puis, en SSH, dans le dossier du site :
composer install --no-dev --optimize-autoloader
cp .env.example .env             # puis compléter (§3)
php artisan key:generate
php artisan migrate --force
php artisan db:seed --class=ReferenceDataSeeder --force
php artisan db:seed --class=AdminUserSeeder --force   # affiche le mot de passe admin : le noter puis le changer
php artisan storage:link
php artisan optimize
```

Ne **pas** lancer `DemoCatalogSeeder` en production : il crée des produits fictifs.

## 3. Fichier `.env` de production

| Clé | Valeur |
| --- | --- |
| `APP_ENV` / `APP_DEBUG` | `production` / `false` |
| `APP_URL` | `https://<domaine>` (avec https) |
| `ADMIN_PATH` | chemin non évident, ex. `atelier-7k2q` (le back-office sera sur `/<ADMIN_PATH>`) |
| `DB_*` | identifiants de la base |
| `MAIL_*` | SMTP de l’hébergeur ou service transactionnel (Brevo, Resend…) ; `MAIL_FROM_ADDRESS` sur le domaine |
| `SHOP_PHONE`, `SHOP_WHATSAPP`, `SHOP_EMAIL`, `SHOP_FACEBOOK_URL`, `SHOP_MAPS_EMBED_URL` | coordonnées de la boutique |
| `PAYMENT_PROVIDER` | `fedapay` |
| `FEDAPAY_ENV` | `live` (après les essais en `sandbox`) |
| `FEDAPAY_SECRET_KEY`, `FEDAPAY_WEBHOOK_SECRET` | depuis le tableau de bord FedaPay |
| `WHATSAPP_DRIVER` | `log` tant qu’aucune API WhatsApp n’est choisie, sinon `cloud_api` + jetons |
| `ANALYTICS_PROVIDER`, `ANALYTICS_ID` | `plausible` + domaine, ou `ga4` + `G-XXXXXXX` ; vide = désactivé |
| `DATA_RETENTION_MONTHS` | durée de conservation des données clients (défaut 24) |
| `BACKUP_DISKS` | `backups` (local) ; ajouter un disque distant, ex. `backups,s3` |
| `BACKUP_NOTIFY_EMAIL` | adresse alertée si une sauvegarde échoue |
| `BACKUP_ARCHIVE_PASSWORD` | mot de passe des archives (conseillé : elles contiennent des données clients) |
| `QUEUE_CONNECTION` | `database` (traitée par le cron) |

## 4. Cron (une seule ligne)

```
* * * * * cd /chemin/du/site && php artisan schedule:run >> /dev/null 2>&1
```

Il déclenche automatiquement :

| Tâche | Fréquence |
| --- | --- |
| Envoi des notifications (file d’attente) | chaque minute |
| Annulation des commandes dont l’acompte n’a pas été payé | toutes les heures |
| Sauvegarde base + photos (`backup:run`), nettoyage, contrôle | chaque nuit (01:30, 02:00, 08:00) |
| Anonymisation des données clients anciennes (`privacy:purge`) | le 1er du mois à 03:00 |

Vérifier avec `php artisan schedule:list`.

## 5. FedaPay

1. Dans le tableau de bord FedaPay, déclarer le webhook : `https://<domaine>/webhooks/paiement/fedapay`.
2. Copier le secret du webhook dans `FEDAPAY_WEBHOOK_SECRET`.
3. Passer une commande test en **sandbox** jusqu’au retour sur la page de confirmation, et vérifier dans le back-office (menu Paiements) que la transaction passe à « Payé ». Voir les points à confirmer dans `ARCHITECTURE.md` §13.
4. Passer `FEDAPAY_ENV=live`, mettre les clés live, puis `php artisan optimize`.

## 6. Sauvegardes

- Les archives (base de données + `storage/app/public` + `storage/app/private`) sont créées chaque nuit dans `storage/app/backups/`. Elles sont gardées 7 jours en totalité, puis une par jour pendant 30 jours, une par semaine pendant 8 semaines, une par mois pendant 4 mois.
- **Une sauvegarde qui reste sur le même serveur ne protège pas d’une panne de l’hébergeur.** Ajouter un disque distant (S3, Backblaze B2, ou un FTP) dans `config/filesystems.php` puis l’inscrire dans `BACKUP_DISKS`.
- Tester une restauration au moins une fois : décompresser l’archive, importer `db-dumps/*.sql` dans une base vide, recopier les dossiers `public/` et `private/`.
- Commandes utiles : `php artisan backup:run`, `php artisan backup:list`, `php artisan backup:monitor`.

## 7. Vérifications après mise en ligne

- [ ] `https://<domaine>` répond, `http://` redirige vers `https://`.
- [ ] `/<ADMIN_PATH>` affiche la connexion ; mot de passe admin changé (menu Profil).
- [ ] Une commande « payer au retrait » arrive : e-mail reçu par la boutique, cloche du back-office, e-mail de récapitulatif au client.
- [ ] Une commande avec acompte FedaPay passe à « Reçue » après paiement.
- [ ] Une adresse inexistante affiche la page 404 de la boutique.
- [ ] Partager un lien produit sur WhatsApp affiche bien la photo et le titre.
- [ ] `php artisan backup:list` montre la sauvegarde de la nuit.
- [ ] Site déclaré dans Google Search Console avec `https://<domaine>/sitemap.xml` ; fiche Google Business mise à jour avec le lien du site.

## 8. Mises à jour

```bash
php artisan down --render="errors.503"   # page « Nous revenons très vite »
# envoyer les fichiers modifiés (et public/build/ recompilé)
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize
php artisan up
```

## 9. Images de remplacement

- `public/images/og-default.jpg` est une image de partage **provisoire** générée par `php database/tools/make-og-image.php`. La remplacer par une vraie photo avec le logo, au format 1200 × 630.
