# Player Manager - Gestionnaire Audio Centralisé

## 📋 Vue d'ensemble

Le **Player Manager** est un contrôleur central qui gère l'ensemble des lecteurs audio de l'application. Il garantit qu'un seul lecteur est actif à la fois et arrête automatiquement l'ancien lecteur avant d'en lancer un nouveau.

## 🎯 Fonctionnalités principales

✅ **Gestion centralisée** - Un seul point de contrôle pour tous les lecteurs
✅ **Exclusivité** - Un seul lecteur actif à la fois
✅ **Arrêt automatique** - L'ancien lecteur s'arrête avant le nouveau
✅ **Suivi d'état** - État toujours à jour du lecteur actif
✅ **Événements personnalisés** - Écouteurs pour chaque action
✅ **API simple** - Méthodes claires et intuitives

## 🛠️ Architecture

```
PlayerManager (Singleton)
├── activePlayer          // Référence au lecteur actif
├── playerState           // État: 'playing', 'paused', 'stopped'
├── allPlayers            // Liste de tous les lecteurs
└── listeners             // Écouteurs d'événements

Méthodes publiques:
├── play(target)          // Lancer la lecture
├── pause()               // Mettre en pause
├── stop()                // Arrêter complètement
├── getState()            // Récupérer l'état
├── on(event, callback)   // Ajouter un écouteur
└── registerPlayer()      // Enregistrer un lecteur [AUTO]
```

## 📖 Utilisation

### Instance globale

Le `PlayerManager` est créé automatiquement au chargement de la page et accessible globalement :

```javascript
// Le PlayerManager est déjà disponible globalement
console.log(playerManager.getState());
```

### Méthodes principales

#### 1. **play(target)** - Lancer la lecture

```javascript
// Lancer le lecteur à l'index 0
playerManager.play(0);

// Ou avec l'élément audio directement
const audioElement = document.querySelector('audio');
playerManager.play(audioElement);

// Utilisation dans un event listener
document.getElementById('playBtn').addEventListener('click', () => {
    playerManager.play(0);
});
```

#### 2. **pause()** - Mettre en pause

```javascript
// Met en pause le lecteur actif
playerManager.pause();
```

#### 3. **stop()** - Arrêter complètement

```javascript
// Arrête et réinitialise le lecteur actif
playerManager.stop();
```

#### 4. **getState()** - Récupérer l'état

```javascript
const state = playerManager.getState();
console.log({
    isPlaying: state.isPlaying,      // true/false
    isPaused: state.isPaused,        // true/false
    isStopped: state.isStopped,      // true/false
    activePlayer: state.activePlayer, // HTMLAudioElement ou null
    totalPlayers: state.totalPlayers // nombre de lecteurs
});
```

#### 5. **on(event, callback)** - Ajouter des écouteurs

```javascript
// Écouteur de démarrage
playerManager.on('play', (data) => {
    console.log('Lecture lancée:', data.player.src);
});

// Écouteur de pause
playerManager.on('pause', (data) => {
    console.log('Lecture mise en pause');
});

// Écouteur de fin
playerManager.on('ended', (data) => {
    console.log('Lecture terminée');
});

// Écouteur d'arrêt
playerManager.on('stop', (data) => {
    console.log('Tous les lecteurs arrêtés');
});
```

## 💡 Exemples pratiques

### Exemple 1 : Contrôles simples

```html
<button id="playBtn">Lire</button>
<button id="pauseBtn">Pause</button>
<button id="stopBtn">Arrêter</button>

<script>
document.getElementById('playBtn').addEventListener('click', () => {
    playerManager.play(0);
});

document.getElementById('pauseBtn').addEventListener('click', () => {
    playerManager.pause();
});

document.getElementById('stopBtn').addEventListener('click', () => {
    playerManager.stop();
});
</script>
```

### Exemple 2 : Afficher l'état

```javascript
playerManager.on('play', () => {
    document.getElementById('status').textContent = '🎵 En cours de lecture...';
});

playerManager.on('pause', () => {
    document.getElementById('status').textContent = '⏸️ Mise en pause';
});

playerManager.on('stopped', () => {
    document.getElementById('status').textContent = '⏹️ Arrêté';
});
```

### Exemple 3 : Gestion des boutons de contrôle

```javascript
// Les boutons natifs d'HTML5 audio fonctionnent automatiquement
// Mais vous pouvez aussi ajouter une logique personnalisée

playerManager.on('play', () => {
    // Mettre à jour l'interface
    document.querySelectorAll('.play-btn').forEach(btn => {
        btn.classList.add('active');
    });
});

playerManager.on('pause', () => {
    document.querySelectorAll('.play-btn').forEach(btn => {
        btn.classList.remove('active');
    });
});
```

### Exemple 4 : Vérifier l'état avant d'agir

```javascript
const state = playerManager.getState();

if (state.isPlaying) {
    // Mettre en pause à la place de lire
    playerManager.pause();
} else {
    // Lancer la lecture
    playerManager.play(0);
}
```

## 🔄 Flux de fonctionnement

### Quand on clique sur le bouton Play d'un lecteur audio

```
1. L'utilisateur clique sur Play
        ↓
2. L'événement 'play' natif est déclenché
        ↓
3. PlayerManager.handlePlayerPlay() est appelé
        ↓
4. Si un autre lecteur est actif → Il est arrêté
        ↓
5. Le nouveau lecteur devient 'activePlayer'
        ↓
6. playerState passe à 'playing'
        ↓
7. Les écouteurs sont notifiés (événement 'play')
```

## 📊 États possibles

| État | Valeur | Signification |
|------|--------|---------------|
| `playing` | ▶️ | Un lecteur est en train de jouer |
| `paused` | ⏸️ | Un lecteur est en pause |
| `stopped` | ⏹️ | Aucun lecteur actif |

## ⚠️ Points importants

1. **Un seul lecteur actif** - Le PlayerManager s'assure que seul le lecteur en focus reste actif
2. **Arrêt automatique** - Pas besoin de gérer l'arrêt des anciens lecteurs manuellement
3. **Événements asynchrones** - Les écouteurs sont appelés après l'action
4. **Accès global** - L'instance est disponible en tant que variable globale `playerManager`

## 🧪 Tests

Pour vérifier que le PlayerManager fonctionne correctement :

```javascript
// Ouvrir la console du navigateur et exécuter:

// 1. Vérifier que le PlayerManager est initialisé
console.log(playerManager);

// 2. Vérifier l'état initial
console.log(playerManager.getState());

// 3. Lancer un lecteur
playerManager.play(0);

// 4. Vérifier l'état
console.log(playerManager.getState());

// 5. Mettre en pause
playerManager.pause();

// 6. Vérifier l'état
console.log(playerManager.getState());

// 7. Arrêter
playerManager.stop();

// 8. Vérifier l'état
console.log(playerManager.getState());
```

## 📝 Notes de développement

- Le PlayerManager est un **singleton** (une seule instance)
- Tous les événements sont loggés dans la console pour le débogage
- Les écouteurs personnalisés permettent une extensibilité facile
- Aucune dépendance externe requise (JavaScript pur)

---

**Créé pour:** techno-portfolio
**Version:** 1.0
**Date:** 2026-02-04
