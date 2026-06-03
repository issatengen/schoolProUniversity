This folder contains guidance and templates for providing seed data for the application.

How to use

- If you use `doctrine/doctrine-fixtures-bundle`, place fixtures in `src/DataFixtures/` (examples provided).
- To load fixtures:

```bash
# install the fixtures bundle if not already present
composer require --dev orm-fixtures

# then load fixtures (this will purge the DB by default)
php bin/console doctrine:fixtures:load
```

Notes
- Edit `src/DataFixtures/AppFixtures.php` to create real entities matching your project (namespace `App\Entity`).
- If you prefer SQL seeds, add `.sql` files here and import them with `mysql`/`psql` client or via Doctrine DBAL.
