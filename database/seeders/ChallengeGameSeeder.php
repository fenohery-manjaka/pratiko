<?php

namespace Database\Seeders;

use App\Models\Tool;
use Illuminate\Database\Seeder;

/**
 * La page du jeu de défis « Reste le boss de ton code », avec son texte et sa FAQ.
 * Créée en brouillon ; les défis viennent de `php artisan pratiko:import-challenges`.
 * Relancer le seeder ne remplace pas une page déjà présente.
 */
class ChallengeGameSeeder extends Seeder
{
    public function run(): void
    {
        $tool = Tool::query()->firstOrCreate(['slug' => 'defis-code-ia'], [
            'name' => 'Reste le boss de ton code',
            'component_key' => 'defis',
            'summary' => 'L\'IA écrit le code. Toi, tu décides s\'il passe. Des défis courts pour garder l\'œil, en PHP, Laravel, JavaScript, Vue et SQL.',
            'seo_title' => 'Reste le boss de ton code : défis sur le code de l\'IA',
            'seo_description' => 'Un jeu gratuit pour développeurs : repère ce qui casse dans le code écrit par une IA. PHP, Laravel, JavaScript, Vue, SQL. Sans inscription.',
            'intro_html' => $this->intro(),
            'howto_html' => $this->howto(),
            'is_published' => false,
            'position' => 2,
        ]);

        if ($tool->faqs()->exists()) {
            return;
        }

        foreach ($this->faqs() as $position => [$question, $answer]) {
            $tool->faqs()->create(['question' => $question, 'answer_html' => $answer, 'position' => $position]);
        }
    }

    private function intro(): string
    {
        return <<<'HTML'
<h2>Pourquoi s'entraîner à relire du code</h2>
<p>Une IA écrit en dix secondes un code propre, bien nommé, qui marche au premier essai. C'est justement ce qui le rend difficile à relire : rien n'accroche l'œil. Le problème est ailleurs, dans ce que le code ne dit pas. Que se passe-t-il si deux clients cliquent en même temps ? Si la colonne est vide ? Si la réponse arrive en retard ? Si le visiteur change le numéro dans l'adresse ?</p>
<p>À force de valider sans vérifier, on perd l'habitude de se poser ces questions. Ce jeu sert à la garder. Chaque défi prend une à trois minutes et porte sur <strong>un seul mécanisme</strong>, que tu retrouveras dans tes vrais projets.</p>

<h2>Quatre réflexes, dix façons de jouer</h2>
<p>Dire « c'est bon » ou « c'est faux » ne suffit pas pour diriger une IA. Le jeu entraîne quatre réflexes différents :</p>
<ul>
<li><strong>Comprendre</strong> : prédire ce que le code va vraiment faire, ou remettre les étapes dans l'ordre où elles se passent.</li>
<li><strong>Repérer</strong> : valider ou refuser, trouver la ligne fautive, enquêter à partir d'une panne, relire une modification.</li>
<li><strong>Corriger</strong> : choisir la correction qui tient, compléter le morceau qui manque.</li>
<li><strong>Piloter l'IA</strong> : choisir le test qui aurait attrapé le bug, trouver la phrase qui manquait dans la demande.</li>
</ul>
<p>Certains codes sont justes. Sinon, il suffirait de toujours refuser, et savoir dire « ça, c'est bon » compte autant dans une relecture.</p>

<h2>Un exemple</h2>
<p>Une page montre une facture. L'adresse est <code>/factures/12</code>, et le code vérifie que le visiteur est connecté. L'IA annonce : « Chaque client ne voit que ses propres factures. » Tu valides ?</p>
<p>Le code est court, lisible, et la connexion est bien vérifiée. Mais personne ne demande <em>à qui</em> est la facture 12. Un client connecté remplace 12 par 13 et lit celle d'un autre. Être connecté ne veut pas dire avoir le droit : c'est le mécanisme à retenir, et il existe dans tous les langages.</p>

<h2>Comment les défis sont préparés</h2>
<p>Les défis sont écrits avec l'aide d'une IA, puis relus. Tout code montré est <strong>exécuté</strong> avant publication : le code fautif, pour prouver que le problème existe, et la correction, pour prouver qu'elle tient. Les défis sur les accès simultanés sont essayés avec plusieurs processus en même temps, ceux sur les bases de données sur MySQL et sur MariaDB. Le résultat de cet essai est donné à la fin de chaque défi, sous « Comment on l'a vérifié ».</p>
<p>Le jeu, lui, n'exécute rien : il affiche le code et corrige ta réponse dans ton navigateur.</p>

<h2>Ce que tu rates revient</h2>
<p>Lire une bonne explication donne l'impression d'avoir compris. Le vrai test, c'est de revoir le même piège sous une autre forme quelques jours plus tard. Un mécanisme raté revient donc le lendemain, puis après 3, 7 et 21 jours, si possible avec un autre défi. Quand tu l'as réussi à chaque fois, il sort de ta liste. Les séries commencent aussi par ton réflexe le plus faible.</p>

<h2>S'en servir au travail</h2>
<p>Garde les questions, pas les réponses. Avant d'accepter le code d'une IA, demande-toi : qui a le droit ? Et si c'est vide ? Et si ça arrive deux fois ? Et avec cent mille lignes ? Et pile sur la limite ? Cinq questions, une minute, et la plupart des pièges de ce jeu se voient.</p>
HTML;
    }

    private function howto(): string
    {
        return <<<'HTML'
<ol>
<li><strong>Lance une série</strong> de cinq défis mélangés, ou joue seulement le défi du jour.</li>
<li><strong>Lis le contexte avant le code</strong> : il contient souvent l'indice qui compte.</li>
<li><strong>Réponds</strong> : choisis une réponse, touche les lignes fautives, ou remets les étapes dans l'ordre avec les flèches.</li>
<li><strong>Lis l'explication, même quand tu as bon</strong> : on peut trouver la bonne réponse pour une mauvaise raison.</li>
<li><strong>Choisis ton entraînement</strong> si tu veux travailler une techno, un type de défi, un mécanisme ou une difficulté.</li>
<li><strong>Envoie un défi à un collègue</strong> avec son lien : il s'ouvre directement dessus.</li>
</ol>
HTML;
    }

    /**
     * @return list<array{0: string, 1: string}>
     */
    private function faqs(): array
    {
        return [
            ['Faut-il créer un compte pour jouer ?', '<p>Non. Tout le jeu marche sans compte, et ta progression reste dans ton navigateur. Un compte gratuit sert seulement à la retrouver sur tes autres appareils. Il n\'y a pas de mot de passe : tu reçois un lien par e-mail.</p>'],
            ['Quel niveau faut-il ?', '<p>Il suffit de savoir lire du code. Les défis vont de débutant à avancé, et tu peux choisir la difficulté. Chaque explication part du début, sans supposer que tu connais déjà le piège.</p>'],
            ['Pourquoi le code proposé est-il parfois correct ?', '<p>Parce que c\'est le cas dans la vraie vie. Refuser un bon code fait perdre autant de temps que d\'en laisser passer un mauvais. Reconnaître un code qui tient, et savoir dire pourquoi, fait partie du métier.</p>'],
            ['Je pense qu\'un défi est faux. Que faire ?', '<p>Utilise « Signaler un problème dans ce défi », sous l\'explication. Le signalement est anonyme et chaque défi signalé est relu. Le comportement peut aussi changer d\'une version à l\'autre : celle du défi est indiquée quand elle compte.</p>'],
            ['Quelles technos sont proposées ?', '<p>PHP avec Laravel, JavaScript avec Vue, et SQL avec MySQL et MariaDB. D\'autres viendront. Les mécanismes, eux, dépassent la techno : un droit oublié ou un accès simultané se retrouvent partout.</p>'],
            ['Qu\'est-ce qui est enregistré quand je joue ?', '<p>Le site compte, pour chaque défi, le nombre de réussites et d\'échecs du jour, sans savoir qui a répondu. Cela sert à repérer les défis trop durs ou mal écrits. Ta progression n\'est envoyée au serveur que si tu as un compte.</p>'],
        ];
    }
}
