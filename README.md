# Biloki — Application de gestion (Test technique)

Panel administrateur Laravel pour la **gestion de produits, de leur stock et des clients**.
(La partie commandes n'est volontairement pas gérée, conformément à l'énoncé.)

## Stack technique

- **Laravel 13** (backend, API web)
- **Inertia 2 + Vue 3** (SPA sans API séparée)
- **Tailwind CSS** + composants Laravel Breeze
- **SQLite** (zéro configuration de base de données)
- **Authentification** : Laravel Breeze (panel admin protégé)

## Fonctionnalités

### Produits
- CRUD complet (création, édition, suppression, fiche détaillée)
- Recherche (nom / SKU), filtre par catégorie, filtre « stock bas »
- Seuil d'alerte de stock configurable + indicateur visuel ⚠️
- Pagination

### Stock
- Ajustement entrée / sortie via une modale depuis la fiche produit
- **Historique complet et tracé** des mouvements (`stock_movements`)
- Opérations transactionnelles : une sortie ne peut pas rendre le stock négatif
- Chaque mouvement enregistre le stock résultant et l'utilisateur auteur

### Catégories
- CRUD, slug généré automatiquement
- Suppression protégée si la catégorie contient des produits

### Clients
- CRUD, recherche (nom / email / société)

### Sécurité & périmètre
- **Panel administrateur uniquement** : l'inscription publique est désactivée
  (route `/register` retirée) et la racine `/` redirige vers la connexion.
- **Soft-deletes** sur produits, catégories et clients : les suppressions sont
  réversibles (les données ne sont pas effacées physiquement).

### Tableau de bord
- KPIs : nombre de produits, **valeur totale du stock**, clients, **alertes de stock bas**
- Liste des produits à réapprovisionner + derniers mouvements de stock

## Installation

```bash
# Dépendances
composer install
npm install

# Environnement
php artisan key:generate

# Base de données (SQLite) + données de démo
php artisan migrate:fresh --seed

# Lancer (deux terminaux)
php artisan serve
npm run dev
```

## Compte de démonstration

| Email             | Mot de passe |
| ----------------- | ------------ |
| `admin@biloki.fr` | `password`   |

> `password` est le mot de passe par défaut de la `UserFactory` de Breeze.

## Données de démo

Le seeder génère : 6 catégories, ~48 produits (dont une dizaine sous le seuil d'alerte),
25 clients et un historique de mouvements de stock cohérent.

## Tests

```bash
php artisan test
```

Couverture des cas métier clés : CRUD produit, unicité du SKU, filtre stock bas,
mouvements de stock (entrée / sortie / refus de stock négatif), slug automatique
et protection de suppression des catégories.

## Architecture / choix techniques

- **Form Requests** dédiés pour toute la validation (séparation des responsabilités).
- **Scopes Eloquent** réutilisables (`search`, `ofCategory`, `lowStock`) pour garder
  les contrôleurs minces.
- **Composants Vue partagés** (`ProductForm`, `CategoryForm`, `CustomerForm`,
  `Pagination`, `FlashMessages`, `StatusBadge`) pour éviter la duplication.
- **Transaction** sur les mouvements de stock pour garantir la cohérence entre le
  stock du produit et son historique.
