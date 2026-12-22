# Architecture du micro-framework PHP

## 1. Cycle de vie d'une requête HTTP

Le framework a un seul point d'entrée, le front controller, dans `public/index.php`.

1. **Réception** : le serveur web envoie chaque requête HTTP à `public/index.php`.
2. **Bootstrap** :
   - Chargement de l'autoloader PSR-4 (`vendor/autoload.php`), qui inclut `src/helpers.php`.
   - Création du `Container` et enregistrement des services (`View`, `ContactRepository`, `HomeController`, `ContactController`).
   - Instanciation du `Router` avec le conteneur, puis chargement des routes depuis `config/routes.php`.
   - Instanciation de `Application`.
3. **Encapsulation de la requête** : `Application::run()` appelle `Request::fromGlobals()`, qui range `$_GET`, `$_POST` et `$_SERVER` dans un objet `Request`.
4. **Routage** : `Application::handle($request)` délègue à `Router::resolve($request)`. Le routeur compare la méthode HTTP et le chemin aux expressions régulières compilées (routes statiques et dynamiques comme `/contacts/{id}`).
   - Chemin inconnu : réponse `404 Not Found`.
   - Chemin existant mais mauvaise méthode HTTP : réponse `405 Method Not Allowed` avec l'en-tête `Allow`.
5. **Dispatch** : quand une route correspond, le routeur récupère le contrôleur via le `Container` et appelle la méthode cible avec `($request, $params)`.
6. **Traitement MVC et rendu** : le contrôleur passe par `ContactRepository` pour lire ou modifier les contacts, puis appelle `View::renderWithLayout()` pour injecter la vue dans la variable `$content` du layout `views/layouts/main.php`.
7. **Réponse** : le contrôleur retourne une `Response` (HTML ou redirection). `Application::run()` appelle ensuite `$response->send()`.

## 2. Rôle de chaque classe et interactions

- `public/index.php` : point d'entrée unique. Il configure le conteneur et le routeur, puis lance `Application::run()`.
- `App\Application` : l'équivalent simplifié du `Kernel` Symfony. Il coordonne le `Container`, le `Router`, la `Request` et la `Response`.
- `App\Request` : encapsule les superglobales PHP (`$_GET`, `$_POST`, `$_SERVER`) et normalise le chemin HTTP.
- `App\Response` : représente la réponse HTTP (statut, en-têtes, contenu). Elle gère les redirections avec `redirect()` et l'envoi avec `send()`.
- `App\Router` : enregistre les routes (`get()`, `post()`), extrait les paramètres dynamiques (`{param}`), appelle les contrôleurs via le `Container` et retourne les erreurs `404` ou `405`.
- `App\Container` : registre central. Deux tableaux (`$factories` et `$instances`), trois méthodes (`set()`, `has()`, `get()`).
- `App\View` : moteur de templates PHP natif. Il utilise `extract($data, EXTR_SKIP)`, la capture de sortie (`ob_start()` / `ob_get_clean()`) et `renderWithLayout()`.
- `src/helpers.php` : fournit la fonction `e()`, qui applique `htmlspecialchars()` pour prévenir les failles XSS.
- `Models\ContactRepository` : gère la lecture, la recherche, la validation, la création et la suppression des contacts, avec une persistance JSON dans `data/contacts.json`, initialisée depuis `config/contacts.php`.
- `Controllers\HomeController` et `Controllers\ContactController` : orchestrent les actions entre `Request`, `ContactRepository` et `View`.

## 3. Comment l'injection de dépendances réduit le couplage

Sans injection de dépendances, chaque contrôleur instancierait ses outils en dur. Changer le chemin des vues ou la source de données obligerait à modifier chaque contrôleur.

Avec le `Container` :

- Les contrôleurs déclarent uniquement leurs dépendances dans leur constructeur.
- L'instanciation et la configuration sont centralisées dans `public/index.php`.
- Les instances sont mises en cache dans `$instances`, ce qui évite les créations redondantes pendant une même requête.
