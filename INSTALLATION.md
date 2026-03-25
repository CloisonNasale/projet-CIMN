# Instructions d'Installation - Application CIMN

## Problème

L'application ne fonctionne pas car le driver de base de données n'est pas disponible.

## Solutions Possibles

### Option 1 : Installer le driver SQLite (RECOMMANDÉ)

```bash
sudo apt-get install php8.2-sqlite3
symfony server:stop
symfony server:start
```

### Option 2 : Utiliser MySQL (si SQLite ne fonctionne pas)

1. **Créer la base de données MySQL** :

```bash
sudo mysql < schema.sql
```

OU manuellement :

```bash
sudo mysql
```

Puis dans MySQL :

```sql
source /home/etud/Documents/LP\ INFO/GESTION/PROJET/code/schema.sql
```

2. **Redémarrer le serveur** :

```bash
symfony server:stop
symfony server:start
```

3. **Accéder à l'application** :

```
http://127.0.0.1:8000/mission/
```

## Vérification

Pour vérifier que tout fonctionne :

```bash
curl http://127.0.0.1:8000/mission/
```

Si vous voyez du HTML (et non une erreur), l'application fonctionne !

## Fichiers Importants

- `schema.sql` : Script de création de la base de données
- `.env` : Configuration de la connexion (actuellement configuré pour MySQL)
- `src/Controller/MissionController.php` : Contrôleur principal
- `templates/mission/` : Templates avec CSS vert

## Besoin d'Aide ?

Si aucune des solutions ne fonctionne, vérifiez :

1. Que MySQL est démarré : `sudo systemctl status mysql`
2. Les logs Symfony : `tail -f var/log/dev.log`
3. Les logs du serveur : `symfony server:log`
