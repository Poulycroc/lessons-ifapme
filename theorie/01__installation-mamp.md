# Installer son environnement : MAMP et VS Code

Les captures viennent de MAMP 6 : votre version peut être un peu différente.
Vous avez déjà WAMP ou XAMPP qui fonctionne ? Gardez-le, le code du cours est le même.

MAMP installe d'un coup tout ce qu'il faut pour faire tourner PHP sur votre machine :
un serveur web (Apache), PHP et une base de données (MySQL).

## 1. Installer MAMP

1. Aller sur https://www.mamp.info/en/downloads/
2. Télécharger **MAMP & MAMP PRO** pour votre système (macOS ou Windows).

![Page de téléchargement](screenshots/mamp-telechargement.png)
3. Lancer l'installateur et garder les choix par défaut.
4. Deux applications sont installées : **MAMP** (gratuite) et MAMP PRO (payante). On utilise uniquement **MAMP**.

## 2. Démarrer les serveurs

1. Ouvrir l'application **MAMP**.
2. Cliquer sur **Start**.
3. Les voyants passent au vert : le serveur tourne.

![MAMP sur Mac](screenshots/mamp-mac.png)

![MAMP sur Windows](screenshots/mamp-windows.png)
4. La page d'accueil de MAMP s'ouvre dans le navigateur. Sinon, ouvrir http://localhost:8888

![Page d'accueil MAMP](screenshots/mamp-accueil.png)

## 3. Où mettre ses fichiers

Tout ce qui se trouve dans le dossier `htdocs` est servi par le serveur.

| Système | Dossier |
|---|---|
| macOS | `/Applications/MAMP/htdocs` |
| Windows | `C:\MAMP\htdocs` |

Pas sûr de l'endroit ? Dans MAMP : Preferences > Server, le dossier est indiqué.

![Réglage du dossier](screenshots/mamp-serveur.png)

Créer dans `htdocs` un dossier `lpb`. Un fichier `htdocs/lpb/bonjour.php` s'ouvre à l'adresse
http://localhost:8888/lpb/bonjour.php

> Le port `8888` peut être différent chez vous, surtout sur Windows. Il est indiqué dans Preferences > Ports.
> Si c'est `80`, l'adresse devient http://localhost/lpb/bonjour.php

## 4. Installer VS Code

1. Télécharger sur https://code.visualstudio.com
2. Installer, puis **Fichier > Ouvrir le dossier** et choisir `htdocs/lpb`.

## 5. Vérifier que tout marche

Créer `htdocs/lpb/bonjour.php` :

```php
<?php
echo 'Bonjour IFAPME';
```

Ouvrir http://localhost:8888/lpb/bonjour.php : la phrase s'affiche.

## Ça ne marche pas ?

- **La page ne répond pas** : MAMP est-il ouvert, avec les voyants verts ?
- **Le code PHP s'affiche tel quel** : le fichier a été ouvert par double-clic. Il faut passer par `http://localhost:8888/...`
- **Le fichier s'appelle `bonjour.php.txt`** : afficher les extensions de fichiers dans l'Explorateur ou le Finder, puis renommer.
- **Page blanche** : erreur dans le code. Vérifier le `<?php` au début et les `;` en fin de ligne.
- **Le port est déjà utilisé** (Windows surtout, à cause de Skype ou IIS) : dans MAMP, Preferences > Ports, remettre les ports MAMP par défaut.

![Réglage des ports](screenshots/mamp-ports.png)

## La base de données

- phpMyAdmin : lien sur la page d'accueil de MAMP.
- Identifiants MySQL par défaut : utilisateur `root`, mot de passe `root`.
- Port MySQL : indiqué dans Preferences > Ports (`8889` ou `3306`).
- La suite : [le CRUD en PHP et MySQL](02__crud-php-mysql.md).
