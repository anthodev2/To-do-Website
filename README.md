# 📜 Todo

Ce projet sert à simuler une to-do list.
Il est possible de créer, modifier, ou supprimer des tâches, et également les valider.

L'utilisateur peut réordonner les tâches.


## 📂 Installation

Installer le projet à l'aide de Git
```text
git clone https://github.com/anthodev2/To-do-Website.git
```

Démarrer le service Web à l'aide de [CodeIgniter 4](https://www.codeigniter.com/)
```text
php spark serve
```

Démarrer le serveur pour les mails [Maildev](https://github.com/maildev/maildev)
```text
maildev
```


## 🗂️ Base de données

### Diagramme de classes

![Diagramme de classes](diagramme%20de%20classes.png)

### Générer la base de données

Les commandes suivantes, **dans le même ordre**, permettent de créer et remplir la base de données :

Créer la base de données :
```text
php spark db:create dbTodo
```

Faire les migrations pour créer la table :
```text
php spark migrate
```

Ajouter des données dans les tables en guise d'exemple :
```text
php spark db:seed TodoSeeder
```


## Diagramme de cas d'utilisation

![Diagramme de cas d'utilisation](diagramme%20de%20cas%20d'utilisation.png)

### Comptes utilisateur test par défaut

| Adresse mail        | Nom d'utilisateur            | Mot de passe             |
| :------------------------ | :------------------------------ | :----------------------------- |
| `user@sio.com`        | `user`                | siojjr1234                   |
| `user2@sio.com`       | `user2`                     | siojjr1234                   |

## 🛣️ Routes

Liste des routes permettant d'accéder aux différentes pages du site web :

| Route               | Description                                          |
| :------------------ | :-------------------------------------------------- |
| `/` | Afficher la liste des tâches |
| `/creer` | Créer une nouvelle tâche |
| `/reorder` | Réorganiser les tâches |
| `/clear` | Supprimer toutes les tâches |
| `/modifier/(:num)` | Modifier une tâche existante (remplacer `(:num)` par l'id de la tâche, accessible via l'index `/`) |
| `/done/(:num)` | Marquer une tâche comme terminée (remplacer `(:num)` par l'id de la tâche, accessible via l'index `/`) |

Liste des tâches :

![](todoIndex.png)

Réordonner les tâches :

![](reorderIndex.png)