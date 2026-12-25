---
titre: Le profil trop ouvert
type: relire-une-modification
techno: Laravel
version: 13
mecanisme: Données du visiteur
niveau: Intermédiaire
---

## Contexte

L'IA a « simplifié » l'enregistrement d'un profil. `User` accepte tous les champs (`$guarded = []`), et la table a une colonne `is_admin`.

## Étape : lignes

Relis la modification. Touche chaque problème.

```diff app/Http/Controllers/ProfilController.php
 public function update(Request $request, User $user)
 {
-    Gate::authorize('update', $user);
-
-    $user->update($request->validate([
-        'name' => ['required', 'max:80'],
-    ]));
+    $user->update($request->all());
 
     return back();
 }
```

Attendu : 3-4, 5-8

## Explication

Deux protections ont disparu :

- **le droit** : n'importe quel compte connecté peut modifier n'importe quel profil, en changeant le numéro dans l'adresse ;
- **la liste des champs** : `$request->all()` prend tout ce que le visiteur envoie. Il lui suffit d'ajouter `is_admin=1` au formulaire pour devenir administrateur.

Le code est plus court, et il fait toujours « la même chose » quand on l'essaie normalement. C'est pour cela qu'on relit aussi les lignes supprimées.

## Correction

```php app/Http/Controllers/ProfilController.php
public function update(Request $request, User $user)
{
    Gate::authorize('update', $user);

    $user->update($request->validate([
        'name' => ['required', 'max:80'],
    ]));

    return back();
}
```

## À retenir

Dans une modification, relis d'abord ce qui a été enlevé.

## Preuve

Exécuté sur Laravel 13. Après la modification, le client 10 renomme le client 20 et se rend administrateur avec `is_admin=1`. Avec le code d'origine : 403 dans le premier cas, champ ignoré dans le second.
