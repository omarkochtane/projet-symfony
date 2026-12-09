# Projet Symfony — Gestion étudiants / enseignants

> Application web Symfony 4.4 (squelette de TP) avec deux contrôleurs : `StudentController` et `TeacherController`, des vues Twig et une base PostgreSQL via Doctrine.

## Technologies

- PHP >= 7.1.3
- Symfony 4.4 (Flex, Twig, Security, Form, Validator)
- Doctrine ORM + Migrations
- PostgreSQL

## Installation

```bash
composer install
copy .env.example .env        # puis renseigner DATABASE_URL et APP_SECRET
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

## Lancement

```bash
php bin/console server:run
# puis ouvrir http://127.0.0.1:8000
```

## Notes

- Le dossier `src/Entity` est vide dans cette version : les entités sont à (re)créer avec `php bin/console make:entity`.

## Auteur

**Omar Kochtane** — ISET Kélibia
