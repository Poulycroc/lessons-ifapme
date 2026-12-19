# Créer son repo GitHub

Un repo (dépôt) est un dossier de projet dont on garde tout l'historique.

- **Git** : le programme, sur votre ordinateur. Il enregistre les versions.
- **GitHub** : le site, sur internet. Il garde une copie et permet de la partager.

```
votre dossier  -- add -->  préparé  -- commit -->  historique local  -- push -->  GitHub
```

## 1. Une seule fois : préparer son ordinateur

1. Créez un compte sur https://github.com
2. Installez Git : https://git-scm.com/downloads (choix par défaut partout).
3. Dans VS Code, ouvrez un terminal (**Terminal > Nouveau terminal**) et vérifiez :

```bash
git --version
```

Si la commande est introuvable, fermez et rouvrez VS Code.

4. Dites à Git qui vous êtes, avec **votre** nom et l'adresse mail de votre compte GitHub :

```bash
git config --global user.name "Prénom Nom"
git config --global user.email "vous@exemple.be"
```

Cette adresse est visible dans l'historique d'un repo public. Pour la cacher, GitHub en propose une autre
dans **Settings > Emails**.

## 2. Créer le repo sur GitHub

1. Sur GitHub, cliquez sur **+** en haut à droite, puis **New repository**.
2. **Repository name** : `lpb-exercices` (pas d'espace, pas d'accent).
3. **Public** : tout le monde peut le voir. **Private** : vous et les personnes invitées.
4. Ne cochez rien d'autre : pas de README, pas de `.gitignore`, pas de licence.
5. Cliquez sur **Create repository** et gardez la page ouverte.

## 3. Envoyer son dossier

Dans VS Code, ouvrez le dossier du projet, par exemple `htdocs/lpb`. Puis, dans le terminal :

```bash
git init -b main
git add .
git commit -m "Premier envoi"
git remote add origin https://github.com/VOTRE-PSEUDO/lpb-exercices.git
git push -u origin main
```

| Commande | Ce qu'elle fait |
|---|---|
| `git init -b main` | ce dossier devient un repo, sa branche s'appelle `main` |
| `git add .` | prépare tous les fichiers |
| `git commit -m "..."` | enregistre une version, avec un message |
| `git remote add origin ...` | donne l'adresse du repo GitHub |
| `git push -u origin main` | envoie sur GitHub |

Au premier `push`, une fenêtre demande de se connecter : choisissez le navigateur.
Rechargez la page GitHub : vos fichiers sont là.

## 4. Tous les jours : 3 commandes

```bash
git add .
git commit -m "Ajout de l'exercice 2"
git push
```

Avant chaque `add`, `git status` montre ce qui a changé. Prenez l'habitude de le lire.

Un bon message dit ce qui a changé : « Corrige le calcul de la TVA », pas « modif » ou « test 3 ».

## Sans terminal : avec VS Code

1. Ouvrez le dossier, puis l'icône **Contrôle de code source** à gauche (trois points reliés).
2. Cliquez sur **Publier sur GitHub** et connectez-vous.
3. Choisissez public ou privé. VS Code crée le repo et envoie les fichiers.
4. Ensuite : écrire un message, **Commit**, puis **Synchroniser les modifications**.

Choisissez une méthode, pas les deux sur le même projet : avec celle-ci, on saute les étapes 2 et 3.

## Ne jamais envoyer

Mots de passe, clés d'API, données de vrais clients. Un fichier supprimé reste visible dans l'historique.

Pour qu'un fichier ne parte jamais, créez un fichier `.gitignore` **avant** le premier `git add` :

```
.env
.DS_Store
node_modules/
```

## Ça ne marche pas ?

| Message | Solution |
|---|---|
| `Please tell me who you are` | Faire les deux `git config` de l'étape 1 |
| `remote origin already exists` | `git remote set-url origin https://github.com/VOTRE-PSEUDO/lpb-exercices.git` |
| `src refspec main does not match any` | Pas encore de commit : `git add .` puis `git commit -m "..."` |
| `nothing to commit` | Rien n'a changé, ou le fichier n'est pas enregistré dans VS Code |
| `rejected ... fetch first` | GitHub a des fichiers que vous n'avez pas : `git pull --rebase origin main`, puis `git push` |
| `Password authentication is not supported` | GitHub refuse le mot de passe : se connecter par le navigateur, ou utiliser VS Code |
| `Repository not found` | Adresse mal tapée, ou mauvais compte : `git remote -v` pour vérifier |
