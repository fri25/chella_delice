# Les Délices De Chella — site catalogue

Site catalogue avec commande en ligne et acompte Mobile Money pour la pâtisserie Les Délices De Chella (Akassato, Bénin).

- Cahier des charges : [Cahier des charges – Site catalogue Les Délices De Chella.md](Cahier%20des%20charges%20–%20Site%20catalogue%20Les%20Délices%20De%20Chella.md)
- Architecture : [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md)

## Démarrage local (XAMPP)

```bash
composer install
npm install && npm run build
cp .env.example .env && php artisan key:generate
# Démarrer MySQL dans XAMPP, puis :
mysql -uroot -e "CREATE DATABASE chella_delice CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
php artisan migrate --seed        # affiche le mot de passe du compte admin créé
php artisan storage:link
php artisan serve                 # http://127.0.0.1:8000 — back-office : /gestion
```

En développement, `PAYMENT_PROVIDER=fake` simule un paiement réussi et `WHATSAPP_DRIVER=log` écrit les alertes WhatsApp dans `storage/logs/laravel.log`.

## Tests

```bash
php artisan test
```

## Production

Voir [docs/DEPLOIEMENT.md](docs/DEPLOIEMENT.md) : prérequis, `.env`, cron unique, FedaPay, sauvegardes, vérifications après mise en ligne.
