# mini-api (API Covoiturage)

## Description

`mini-api` est une API REST développée avec **Laravel 13** pour la gestion d'une plateforme de covoiturage. Elle propose une consultation publique optimisée (ressources JSON, filtrage par ville et préférences, protection contre le problème N+1) ainsi qu'un espace d'écriture sécurisé par des jetons **Laravel Sanctum** et un contrôle d'accès strict via **Policy**.

## Les quatre rôles

| Rôle | Modèle | Description |
|---|---|---|
| **1. Propriétaire** | `User` | Conducteur authentifié par jeton Bearer Sanctum, propriétaire des trajets qu'il publie. |
| **2. Parente** | `Ville` | Ville de départ/regroupement (`nom`, `slug` unique). |
| **3. Étiquette** | `Preference` | Critère transversal (`nom`, `slug` unique) relié en n-à-n via `preference_trajet`. |
| **4. Ressource principale** | `Trajet` | Entité centrale contenant 7 colonnes métier (`titre`, `description`, `point_rdv`, `prix_place`, `places_disponibles`, `date_depart`, `disponible`). |

## Installation

```bash
git clone https://github.com/Knefzi29/mini-api.git
cd mini-api
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test
php artisan serve
```

## Comptes de test

- **Conducteur 1** : `koussay@example.com` / `password`
- **Conducteur 2** : `conducteur@example.com` / `password`

## Les 9 Endpoints

| # | Méthode | URI | Protection | Description |
|---|---|---|---|---|
| 1 | `POST` | `/api/login` | Public | Authentification et génération du jeton Sanctum |
| 2 | `POST` | `/api/logout` | `auth:sanctum` | Révocation du jeton courant (`204 No Content`) |
| 3 | `GET` | `/api/villes` | Public | Liste des villes avec `trajets_count` |
| 4 | `GET` | `/api/preferences` | Public | Liste des préférences avec `trajets_count` |
| 5 | `GET` | `/api/trajets` | Public | Liste paginée des trajets disponibles (`?ville=slug`, `?preference=slug`, `?per_page=`) |
| 6 | `GET` | `/api/trajets/{trajet}` | Public | Consultation d'un trajet |
| 7 | `POST` | `/api/trajets` | `auth:sanctum` | Création d'un trajet (`201 Created`) |
| 8 | `PUT/PATCH` | `/api/trajets/{trajet}` | `auth:sanctum` | Modification d'un trajet (réservée au propriétaire) |
| 9 | `DELETE` | `/api/trajets/{trajet}` | `auth:sanctum` | Suppression d'un trajet (réservée au propriétaire) |

## Collection Postman

Une collection Postman prête à l'emploi est disponible dans :
`docs/postman/api-covoiturage.postman_collection.json`
