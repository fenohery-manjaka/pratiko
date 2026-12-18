<?php

namespace Database\Seeders;

use App\Models\Tool;
use Illuminate\Database\Seeder;

/**
 * Premier outil : le calcul d'escalier droit, avec son texte et sa FAQ.
 * Créé en brouillon : il se publie depuis le CMS après relecture.
 * Relancer le seeder ne remplace pas un outil déjà présent.
 */
class ToolSeeder extends Seeder
{
    public function run(): void
    {
        $tool = Tool::query()->firstOrCreate(['slug' => 'escalier'], [
            'name' => 'Calcul d\'escalier droit',
            'component_key' => 'escalier',
            'summary' => 'Nombre de marches, hauteur, giron, reculement et échappée de ton escalier droit, avec le dessin à l\'échelle et un PDF.',
            'seo_title' => 'Calcul d\'escalier droit : marches, giron, Blondel',
            'seo_description' => 'Calcule ton escalier droit en 1 minute : nombre et hauteur des marches, giron, formule de Blondel, reculement, échappée. Dessin et PDF gratuits.',
            'intro_html' => $this->intro(),
            'howto_html' => $this->howto(),
            'is_published' => false,
            'position' => 1,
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
<h2>À quoi sert ce calculateur</h2>
<p>Un escalier agréable tient à quelques centimètres. Une marche trop haute fatigue, un giron trop court fait rater le pied, une trémie trop courte fait se cogner la tête. Ce calculateur part de la seule mesure indispensable, la hauteur à monter, et donne en direct le nombre de marches, la hauteur exacte de chacune, le giron, l'encombrement au sol et la pente. Il vérifie chaque résultat avec les repères de confort habituels et propose une correction quand un chiffre en sort.</p>

<h2>Bien mesurer la hauteur à monter</h2>
<p>La hauteur à monter se mesure <strong>de sol fini à sol fini</strong> : du dessus du revêtement en bas (carrelage, parquet) jusqu'au dessus du revêtement en haut. Si les sols ne sont pas encore posés, ajoute leur épaisseur prévue. Mesure à l'endroit exact où l'escalier arrivera, au mètre ruban tendu bien vertical ou avec un niveau laser. Une erreur d'un centimètre ici se répartit sur toutes les marches ; une erreur sur l'épaisseur des sols, elle, se retrouve entière sur la première ou la dernière marche.</p>

<h2>La formule de Blondel, simplement</h2>
<p>Au XVII<sup>e</sup> siècle, l'architecte François Blondel a observé qu'un pas confortable sur un escalier vaut à peu près 63 cm, en comptant deux fois la hauteur de marche (on lève le pied) plus une fois le giron (on avance). D'où la règle : <strong>2 × hauteur + giron</strong> doit tomber entre 60 et 64 cm. Une marche de 17,5 cm demande donc un giron d'environ 28 cm (2 × 17,5 + 28 = 63). Le calculateur applique cette règle quand tu ne donnes pas de longueur au sol, et la contrôle quand tu en imposes une.</p>

<h2>Un exemple chiffré</h2>
<p>Pour une hauteur à monter de 280 cm, le calculateur choisit 16 marches de 17,5 cm. Le giron qui respecte Blondel est de 28 cm. Avec 15 girons (la dernière marche est le palier d'arrivée), l'escalier occupe 4,20 m au sol, pour une pente de 32°, confortable pour un escalier principal. Le limon, la pièce qui porte les marches sur le côté, mesure environ 5,05 m avant coupes. Si tu n'as que 3,50 m de long, le giron tombe à 23,3 cm et Blondel à 58 cm : le calculateur le signale et indique qu'il faudrait environ 4,20 m.</p>

<h2>Les repères de confort utilisés</h2>
<ul>
<li><strong>Hauteur de marche</strong> : entre 16 et 18 cm, 17 cm étant un bon compromis.</li>
<li><strong>Blondel</strong> : 2 × hauteur + giron entre 60 et 64 cm.</li>
<li><strong>Pente</strong> : jusqu'à 37° c'est confortable, jusqu'à 45° c'est raide, au-delà on se rapproche de l'échelle de meunier.</li>
<li><strong>Échappée</strong> : au moins 190 cm de hauteur libre au-dessus des marches, mesurée à l'aplomb du nez de marche.</li>
<li><strong>Largeur</strong> : 70 cm au minimum, 80 à 90 cm pour un escalier principal.</li>
</ul>
<p>Ces repères sont des usages courants, pas une réglementation. Un logement neuf, un établissement recevant du public ou un escalier extérieur peuvent avoir des règles plus strictes : vérifie celles qui s'appliquent à ton projet et, pour un ouvrage porteur, fais valider les dimensions par un professionnel.</p>
HTML;
    }

    private function howto(): string
    {
        return <<<'HTML'
<ol>
<li><strong>Saisis la hauteur à monter</strong>, de sol fini à sol fini. Les résultats et le dessin apparaissent aussitôt.</li>
<li><strong>Ouvre « Plus d'options » si tu as une contrainte</strong> : la longueur au sol disponible (reculement), la largeur, une hauteur de marche souhaitée ou l'épaisseur des marches.</li>
<li><strong>Ajoute la trémie</strong> (l'ouverture dans le plancher du haut, mesurée depuis l'arrivée) et l'épaisseur du plancher pour vérifier l'échappée.</li>
<li><strong>Lis les voyants</strong> : vert, la valeur est dans le repère ; orange ou rouge, un encadré explique le problème et propose une correction.</li>
<li><strong>Garde ton calcul</strong> : télécharge le PDF avec le dessin, copie les résultats, ou copie le lien qui redonne exactement ce calcul.</li>
</ol>
HTML;
    }

    /**
     * @return list<array{0: string, 1: string}>
     */
    private function faqs(): array
    {
        return [
            ['Quelle est la hauteur de marche idéale ?', '<p>Entre 16 et 18 cm pour un escalier de maison, 17 cm étant un bon compromis entre confort et encombrement. En dessous de 15 cm, le pas devient hésitant ; au-dessus de 19 cm, la montée fatigue vite.</p>'],
            ['Comment calculer le nombre de marches ?', '<p>Divise la hauteur à monter par la hauteur de marche visée, puis arrondis au nombre entier le plus proche. Exemple : 280 ÷ 17 = 16,5, donc 16 marches, et chaque marche fait exactement 280 ÷ 16 = 17,5 cm.</p>'],
            ['Pourquoi y a-t-il une marche de moins en giron qu\'en hauteur ?', '<p>La dernière hauteur arrive directement sur le plancher du haut, qui sert de palier : il n\'y a pas de giron à prévoir pour elle. Un escalier de 16 hauteurs compte donc 15 girons.</p>'],
            ['Qu\'est-ce que l\'échappée et combien faut-il ?', '<p>C\'est la hauteur libre entre le nez d\'une marche et le plafond ou le bord de la trémie au-dessus. On vise au moins 190 cm, 200 cm pour plus de confort. Si elle est trop faible, il faut allonger la trémie ou changer l\'emplacement de l\'escalier.</p>'],
            ['Que faire si je manque de place au sol ?', '<p>Réduire le giron rend l\'escalier raide. Mieux vaut envisager un escalier quart tournant ou demi-tournant, qui occupe moins de longueur, ou, pour un accès rare (comble, mezzanine), un escalier à pas japonais ou une échelle de meunier.</p>'],
            ['Le calcul tient-il compte de l\'épaisseur des sols ?', '<p>Oui, si tu mesures de sol fini à sol fini. Si les revêtements ne sont pas posés, ajoute leur épaisseur à ta mesure : sinon la première ou la dernière marche ne sera pas à la même hauteur que les autres.</p>'],
            ['Mes mesures sont-elles enregistrées ?', '<p>Non. Le calcul se fait entièrement dans ton navigateur. Le site compte seulement le nombre de calculs lancés chaque jour, sans aucune donnée sur toi ni sur tes mesures.</p>'],
        ];
    }
}
