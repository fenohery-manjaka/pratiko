---
titre: Débité trois fois
type: enqueter
techno: Laravel
version: 13
mecanisme: Action répétée
niveau: Avancé
---

## Contexte

Mardi, le serveur d'e-mails est tombé pendant une heure. Mercredi, des clients se plaignent : leur carte a été débitée trois fois pour une seule commande.

## Étape : choisir

Ce travail passe par la file d'attente. Quelle est la cause ?

```php app/Jobs/PayerCommande.php
public $tries = 3;

public function handle(Banque $banque): void
{
    $banque->debiter($this->commande->carte, $this->commande->total);

    $this->commande->update(['payee_le' => now()]);

    Mail::to($this->commande->email)
        ->send(new Recu($this->commande));
}
```

### [x] L'e-mail échoue, et la file relance tout le travail depuis le début, débit compris

### [ ] Les clients ont cliqué trois fois sur « Payer »

> Le lien avec la panne d'e-mails serait un sacré hasard.

### [ ] La banque a reçu trois fois la même demande à cause du réseau

> Les trois demandes viennent bien de l'application.

### [ ] `update` n'a pas enregistré `payee_le`

> La commande est bien marquée payée. Mais personne ne relit cette date avant de débiter.

## Étape : choisir

Quelle correction est la plus sûre ?

### [x] Ne débiter que si la commande n'est pas déjà payée, et envoyer le reçu dans un travail à part

### [ ] Mettre `$tries` à 1

> Plus de triple débit, mais une petite panne et la commande n'est jamais traitée.

### [ ] Mettre l'e-mail avant le débit

> Le client recevrait un reçu pour un paiement qui peut encore échouer.

## Explication

Une file d'attente relance un travail **entier**, pas l'étape qui a échoué. Tout travail relancé doit donc pouvoir s'exécuter deux fois sans rien refaire.

Il reste un cas : l'application s'arrête juste entre le débit et l'enregistrement. C'est pour lui qu'on donne à la banque une clé unique par commande : elle reconnaît une demande déjà traitée.

## Correction

```php app/Jobs/PayerCommande.php
public $tries = 3;

public function handle(Banque $banque): void
{
    if ($this->commande->payee_le === null) {
        $banque->debiter(
            $this->commande->carte,
            $this->commande->total,
            cle: "commande-{$this->commande->id}",
        );

        $this->commande->update(['payee_le' => now()]);
    }

    Mail::to($this->commande->email)
        ->queue(new Recu($this->commande));
}
```

## À retenir

Un travail relancé recommence du début : il doit pouvoir passer deux fois.

## Preuve

Exécuté sur Laravel 13 avec une vraie file d'attente et un serveur d'e-mails en panne. Code proposé : 3 débits. Correction : 1 débit.
