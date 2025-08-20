# 🏷️ Système de Features pour les Espaces

## Vue d'ensemble

Le système de features permet d'associer des caractéristiques spécifiques aux espaces de coworking. Chaque feature a un nom, une description et une icône pour une meilleure expérience utilisateur.

## Architecture

### Modèles

#### Feature
- **Champs** : `name`, `description`, `icon`
- **Relations** : Many-to-Many avec Space via `space_features`

#### Space
- **Relations** : Many-to-Many avec Feature via `space_features`

### Table de liaison
- **space_features** : `space_id`, `feature_id`

## Fonctionnalités

### 🔧 Administration des Features

#### Accès
- URL : `/admin/features`
- Permissions : Rôle `admin` requis

#### Actions disponibles
1. **Lister les features** - Vue d'ensemble avec compteur d'utilisation
2. **Créer une feature** - Formulaire avec sélection d'icône
3. **Modifier une feature** - Édition avec aperçu en temps réel
4. **Voir les détails** - Statistiques et espaces utilisant la feature
5. **Supprimer une feature** - Uniquement si non utilisée

### 🏢 Gestion des Features dans les Espaces

#### Création/Édition d'espace
- Interface avec cartes visuelles pour sélectionner les features
- Aperçu avec icônes et descriptions
- Validation automatique

#### Affichage public
- Filtrage par features dans la liste des espaces
- Affichage des features avec icônes dans les cartes d'espaces
- Vue détaillée avec toutes les features de l'espace

## Icônes Disponibles

| Icône | Code | Description |
|-------|------|-------------|
| 📶 | `wifi` | WiFi / Internet |
| ☕ | `coffee` | Machine à café |
| 📽️ | `projector` | Projecteur |
| 🚗 | `parking` | Parking |
| 🖨️ | `printer` | Imprimante |
| 📞 | `phone` | Téléphone |
| 📋 | `whiteboard` | Tableau blanc |
| ❄️ | `snowflake` | Climatisation |
| ☀️ | `sun` | Lumière naturelle |
| 🔊 | `speaker` | Système audio |
| ⭐ | `star` | Premium |
| 🛡️ | `shield` | Sécurité |
| 🕐 | `clock` | Accès 24/7 |
| 📷 | `camera` | Vidéoconférence |
| 🍽️ | `kitchen` | Cuisine |
| 📺 | `tv` | Écran TV |
| 🎤 | `microphone` | Microphone |
| 💻 | `computer` | Ordinateur |
| 🪑 | `chair` | Chaises ergonomiques |
| 🌱 | `plant` | Plantes |

## API et Contrôleurs

### FeatureController (Admin)
- `index()` - Liste paginée avec compteurs
- `create()` - Formulaire de création
- `store()` - Validation et création
- `show()` - Détails avec espaces associés
- `edit()` - Formulaire d'édition
- `update()` - Validation et mise à jour
- `destroy()` - Suppression (si non utilisée)

### SpaceController
- Filtrage par features dans `index()`
- Affichage des features dans `show()`

## Validation

### Règles de validation
- `name` : requis, unique, max 255 caractères
- `description` : requis, max 500 caractères
- `icon` : requis, max 50 caractères

### Contraintes métier
- Une feature ne peut être supprimée si elle est utilisée par des espaces
- Les noms de features doivent être uniques
- Les icônes doivent correspondre aux codes prédéfinis

## Composants Blade

### feature-icon
Composant réutilisable pour afficher les icônes de features :

```blade
<x-feature-icon :icon="$feature->icon" size="text-2xl" />
```

## Tests

### Tests automatisés
- Création, modification, suppression de features
- Validation des données
- Contraintes de suppression
- Filtrage des espaces par features
- Permissions d'accès

### Commandes de test
```bash
php artisan test tests/Feature/FeatureManagementTest.php
```

## Seeders

### FeatureSeeder
Crée les features de base :
```bash
php artisan db:seed --class=FeatureSeeder
```

### SpaceSeeder
Crée des espaces avec features associées :
```bash
php artisan db:seed --class=SpaceSeeder
```

## Utilisation

### Pour les administrateurs
1. Accéder à `/admin/features`
2. Créer les features nécessaires
3. Associer les features aux espaces lors de leur création/édition

### Pour les utilisateurs
1. Filtrer les espaces par features sur `/spaces`
2. Voir les features dans les détails d'un espace
3. Utiliser les features comme critères de sélection

## Évolutions possibles

### Fonctionnalités futures
- [ ] Catégories de features
- [ ] Features payantes/gratuites
- [ ] Notation des features par les utilisateurs
- [ ] Suggestions automatiques de features
- [ ] Import/export de features
- [ ] API REST pour les features
- [ ] Traductions des features
- [ ] Features temporaires (événements)

### Améliorations techniques
- [ ] Cache des features populaires
- [ ] Optimisation des requêtes N+1
- [ ] Indexation pour les recherches
- [ ] Compression des icônes
- [ ] Lazy loading des features

## Support

Pour toute question ou problème avec le système de features :
1. Vérifier les logs Laravel
2. Exécuter les tests automatisés
3. Consulter la documentation des modèles
4. Vérifier les permissions utilisateur
