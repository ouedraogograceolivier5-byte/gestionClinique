1.Suppression de base de donnees

php artisan migrate:fresh
```

---

Cette commande **supprime toutes les tables** et **réexécute toutes les migrations** depuis zéro.

---

## Différence entre les commandes

| Commande | Action |
|---|---|
| `migrate:fresh` | Supprime tout et recrée tout ✅ |
| `migrate:rollback` | Annule uniquement la dernière migration |
| `migrate:reset` | Annule toutes les migrations une par une |
| `migrate:refresh` | Reset + migrate (plus lent que fresh) |

---

## ⚠️ Attention
```
migrate:fresh supprime TOUTES les données existantes.
Ne jamais utiliser en production !
C'est parfait pour le développement comme votre cas.

