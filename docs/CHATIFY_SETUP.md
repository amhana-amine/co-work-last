# 💬 Chatify - Système de Chat Intégré

## Vue d'ensemble

Chatify est un système de chat en temps réel intégré à l'application CoWork Space. Il permet aux utilisateurs de communiquer entre eux directement dans l'application.

## Configuration

### Installation
Chatify est déjà installé et configuré dans l'application.

### Configuration actuelle
- **Nom** : "CoWork Space Chat"
- **Middleware** : `web`, `auth` (authentification requise)
- **Mode** : Développement (sans Pusher en temps réel)
- **Base de données** : Tables `ch_messages` et `ch_favorites`

## Fonctionnalités

### 🔐 Accès et Sécurité
- **Authentification requise** : Seuls les utilisateurs connectés peuvent accéder au chat
- **Rôles supportés** : Tous les utilisateurs (admin et member)
- **URL d'accès** : `/chatify`

### 💬 Fonctionnalités de Chat
- **Messages privés** : Communication 1-à-1 entre utilisateurs
- **Recherche d'utilisateurs** : Trouver et démarrer des conversations
- **Historique des messages** : Sauvegarde de tous les messages
- **Interface responsive** : Fonctionne sur desktop et mobile

### 🎨 Interface Utilisateur
- **Design moderne** : Interface clean et intuitive
- **Navigation intégrée** : Lien "💬 Chat" dans le menu principal
- **Mode développement** : Indicateur visuel en mode dev

## Architecture Technique

### Routes
- **Principal** : `/chatify` - Interface principale
- **API** : `/chatify/api/*` - Endpoints pour les fonctionnalités
- **Redirection** : `/chat` → `/chatify`

### Base de Données
```sql
-- Table des messages
ch_messages (
    id, type, from_id, to_id, body, attachment, seen, created_at, updated_at
)

-- Table des favoris
ch_favorites (
    id, user_id, favorite_id, created_at, updated_at
)
```

### Configuration sans Pusher
Pour le développement local, Chatify fonctionne sans WebSockets :
- **Pusher désactivé** : `CHATIFY_PUSHER_ENABLED=false`
- **Rafraîchissement automatique** : Toutes les 10 secondes
- **Mode mock** : Simulation des événements Pusher

## Utilisation

### Pour les Utilisateurs
1. **Accéder au chat** : Cliquer sur "💬 Chat" dans la navigation
2. **Démarrer une conversation** : Rechercher un utilisateur et cliquer dessus
3. **Envoyer des messages** : Taper et appuyer sur Entrée
4. **Voir l'historique** : Tous les messages sont sauvegardés

### Pour les Administrateurs
- **Accès identique** : Même interface que les membres
- **Pas de modération** : Pas de fonctionnalités admin spécifiques
- **Surveillance** : Messages visibles dans la base de données

## Tests

### Tests Automatisés
- ✅ **Accès authentifié** : Vérification de l'accès pour les utilisateurs connectés
- ✅ **Sécurité** : Redirection des invités vers la connexion
- ✅ **Navigation** : Présence du lien dans le menu
- ✅ **API** : Endpoints fonctionnels
- ✅ **Base de données** : Tables créées correctement

### Commande de test
```bash
php artisan test tests/Feature/ChatifyTest.php
```

## Configuration Avancée

### Variables d'Environnement
```env
# Configuration Chatify
CHATIFY_NAME="CoWork Space Chat"
CHATIFY_ROUTES_MIDDLEWARE=web,auth
CHATIFY_PUSHER_ENABLED=false

# Configuration Pusher (pour production)
PUSHER_APP_ID=your_app_id
PUSHER_APP_KEY=your_app_key
PUSHER_APP_SECRET=your_app_secret
PUSHER_APP_CLUSTER=mt1
```

### Activation du Temps Réel (Production)
Pour activer les messages en temps réel en production :

1. **Configurer Pusher** :
   ```env
   CHATIFY_PUSHER_ENABLED=true
   PUSHER_APP_ID=your_pusher_app_id
   PUSHER_APP_KEY=your_pusher_app_key
   PUSHER_APP_SECRET=your_pusher_app_secret
   ```

2. **Modifier la configuration** :
   ```php
   // config/chatify.php
   'pusher' => [
       'enabled' => true,
       // ... autres options
   ]
   ```

## Personnalisation

### Thème et Style
Les vues Chatify sont publiées dans `resources/views/vendor/Chatify/` et peuvent être personnalisées.

### JavaScript Personnalisé
Le fichier `public/js/chatify/custom.js` contient des améliorations pour le mode développement.

### Middleware Personnalisé
Le `ChatifyServiceProvider` gère la configuration sans Pusher pour le développement.

## Dépannage

### Problèmes Courants

1. **Erreur 404 sur /chatify**
   ```bash
   php artisan config:clear
   php artisan route:clear
   ```

2. **Messages ne s'affichent pas**
   - Vérifier que les tables existent : `php artisan migrate:status`
   - Vérifier les permissions utilisateur

3. **Erreurs JavaScript**
   - Vérifier que `custom.js` est chargé
   - Ouvrir la console du navigateur pour les erreurs

### Logs
Les événements Chatify sont loggés dans `storage/logs/laravel.log` en mode développement.

## Évolutions Futures

### Fonctionnalités Possibles
- [ ] **Chat de groupe** : Conversations à plusieurs
- [ ] **Partage de fichiers** : Upload d'images et documents
- [ ] **Notifications** : Alertes pour nouveaux messages
- [ ] **Statut en ligne** : Voir qui est connecté
- [ ] **Modération admin** : Outils de gestion des conversations
- [ ] **Intégration booking** : Chat lié aux réservations d'espaces

### Améliorations Techniques
- [ ] **WebSockets locaux** : Alternative à Pusher
- [ ] **Cache Redis** : Amélioration des performances
- [ ] **API REST** : Endpoints pour applications mobiles
- [ ] **Chiffrement** : Messages chiffrés de bout en bout

## Support

### Ressources
- **Documentation officielle** : [Chatify GitHub](https://github.com/munafio/chatify)
- **Tests** : `tests/Feature/ChatifyTest.php`
- **Configuration** : `config/chatify.php`

### Maintenance
- **Nettoyage des messages** : Pas de purge automatique configurée
- **Sauvegarde** : Inclure les tables `ch_*` dans les sauvegardes
- **Monitoring** : Surveiller la taille de la table `ch_messages`
