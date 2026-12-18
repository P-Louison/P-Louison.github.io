# Portfolio de Perrier Louison

Le portfolio est écrit en PHP avec des sections séparées dans `includes/`. GitHub Pages ne pouvant pas exécuter PHP, le script de génération produit le site HTML statique dans `dist/` et un `index.html` à la racine.

## Tester ou générer le site

Depuis le dossier `Portfolio`, lancez :

```powershell
php scripts/build.php
```

Le site prêt à être publié est créé dans `dist/`.

## Publication sur GitHub Pages

Le dépôt `P-Louison.github.io` doit d'abord être créé sur GitHub, idéalement public et vide. Placez les fichiers de ce dossier à la racine de ce dépôt, puis poussez-les sur la branche `main` ou `master`.

Dans **Settings → Pages**, choisissez **GitHub Actions** comme source de publication. Le workflow `.github/workflows/deploy-pages.yml` générera et déploiera ensuite le site automatiquement.

L'adresse du site sera : <https://P-Louison.github.io/>.
