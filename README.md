# GSB - Gestion du parc automobile

Application Symfony pour la gestion du parc automobile de GSB.

## Prerequis

- PHP 8.2 ou superieur, avec les extensions `pdo_mysql`, `ctype` et `iconv`
- Composer
- MySQL 8

## Installation locale

```shell
composer install
```

Configurer la connexion dans `.env.local` :

```dotenv
DATABASE_URL="mysql://app:mot_de_passe@127.0.0.1:3306/gsb_parc?serverVersion=8.0.32&charset=utf8mb4"
```

Puis initialiser le schema et les types d'entretien :

```shell
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load --append
```

Creer le premier compte gestionnaire (le mot de passe est saisi de maniere masquee) :

```shell
php bin/console app:user:create gestionnaire@gsb.fr ROLE_GESTIONNAIRE
```

Demarrer le serveur de developpement :

```shell
symfony server:start
```

Sans Symfony CLI, utiliser le serveur PHP integre :

```shell
php -S 127.0.0.1:8000 -t public
```

La connexion se fait sur `/login`. Les comptes doivent etre crees par le gestionnaire
du projet ou via la commande console ; aucune inscription publique n'est exposee.

## Tickets couverts

- **AS-7 / BL-01** : authentification par e-mail/mot de passe et acces controle par roles
  (`ROLE_GESTIONNAIRE`, `ROLE_VISITEUR`).
- **AS-8 / BL-02** : entites utilisateurs, visiteurs, vehicules, attributions,
  entretiens, types d'entretien et pieces jointes, avec migration et referentiels.

Le schema reprend le MCD et le diagramme de classes du dossier `Doc`. Les statuts de
vehicule sont limites a `DISPONIBLE`, `EN_PRET` et `EN_ENTRETIEN`.
