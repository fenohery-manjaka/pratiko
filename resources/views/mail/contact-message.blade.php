Nouveau message depuis la page Contact.

Nom : {{ $contactMessage->name }}
E-mail : {{ $contactMessage->email }}
Reçu le : {{ $contactMessage->created_at?->format('d/m/Y H:i') }}

{{ $contactMessage->message }}
