# ListenMyMood 🎵🎧

## Description

**ListenMyMood** est une application web qui permet de découvrir et d’écouter des playlists Spotify en fonction de votre humeur. Vous pouvez naviguer parmi des playlists, consulter les musiques qu’elles contiennent et interagir avec des emojis pour refléter votre état d’esprit.

L’objectif du projet est de créer une interface simple et interactive pour naviguer dans l’univers musical Spotify en associant l’humeur à la musique.

## Fonctionnalités

-   Choisir un emoji pour définir son humeur.
-   Affichage dynamique des playlists Spotify correspondantes.
-   Consultation des titres et artistes contenus dans chaque playlist.
-   Accès direct aux musiques et albums via Spotify.
-   Effets interactifs sur le front, comme un vinyle qui tourne au survol.

## Tech Stack

-   **Backend** : Symfony (PHP) pour la gestion des requêtes API et le rendu côté serveur.
-   **API** : [Spotify Web API](https://developer.spotify.com/documentation/web-api/) pour récupérer playlists et musiques.
-   **Frontend** :
    -   **jQuery** pour la manipulation du DOM et les requêtes **AJAX**.
    -   **HTML5/Twig** / **CSS3** pour la structure et le design.
    -   [Emoji Picker de Google](https://github.com/joeattardi/picmo) pour la sélection d’emojis.
-   **Autres** :
    -   Gestion des animations CSS pour le vinyle, loader, etc.
    -   Utilisation de JSON pour la communication entre backend et frontend.

## Installation

1. Cloner le dépôt :
    ```bash
    git clone https://github.com/alvin-crn/ListenMyMood.git
    ```
2. Installer les dépendances Symfony :
    ```bash
    composer install
    ```
3. Configurer le .env avec tes clés Spotify API :
    ```dotenv
    SPOTIFY_CLIENT_ID=xxxx
    SPOTIFY_CLIENT_SECRET=xxxx
    ```
4. Lancer le serveur Symfony :
    ```bash
    symfony server:start
    ```
5. Accéder à l’application depuis http://127.0.0.1:8000.

## Usage

1. Sélectionne un emoji représentant ton humeur.
2. Clique sur une playlist pour afficher ses musiques.
3. Clique sur _Ouvrir dans Spotify_ pour accéder directement à la playlist dans Spotify.
