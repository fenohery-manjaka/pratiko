---
titre: Le test qui voit la fuite
type: choisir-le-test
techno: Laravel
version: 13
mecanisme: Droits d'accès
niveau: Débutant
---

## Contexte

Un client connecté peut ouvrir la facture d'un autre en changeant le numéro dans l'adresse. Tous les tests étaient pourtant verts.

`$aina` a la facture `$factureAina`, `$bruno` a la facture `$factureBruno`.

```php app/Http/Controllers/FactureController.php
public function show(Facture $facture)
{
    return view('factures.show', compact('facture'));
}
```

## Étape : choisir

Quel test aurait attrapé le problème ?

### [ ] Un client voit sa facture

```php
$this->actingAs($aina)
    ->get("/factures/{$factureAina->id}")
    ->assertOk();
```

> Il passe, et il a raison de passer. Il ne dit rien des factures des autres.

### [ ] Un visiteur non connecté est renvoyé

```php
$this->get("/factures/{$factureAina->id}")
    ->assertRedirect();
```

> Il teste la connexion, pas le droit.

### [x] Un client n'ouvre pas la facture d'un autre

```php
$this->actingAs($aina)
    ->get("/factures/{$factureBruno->id}")
    ->assertForbidden();
```

### [ ] Une facture qui n'existe pas répond 404

```php
$this->actingAs($aina)
    ->get('/factures/999')
    ->assertNotFound();
```

> Utile, mais sans rapport avec le problème.

## Explication

Trois de ces tests vérifient que l'application fait ce qu'elle doit. Un seul vérifie qu'elle **refuse** ce qu'elle doit refuser, avec deux personnes différentes.

Quand l'IA écrit des tests, elle suit souvent le code : elle teste ce qui marche. C'est à toi de demander : « et si ce n'est pas la bonne personne ? ».

## À retenir

Un droit se teste avec deux personnes, dont une qui n'a pas le droit.

## Preuve

Exécuté sur Laravel 13. Contre ce contrôleur, seul le troisième test échoue. Avec le contrôle d'accès ajouté, les quatre passent.
