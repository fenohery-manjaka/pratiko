<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

/**
 * Premier jet des pages fixes. Les passages entre crochets sont à compléter,
 * et les textes légaux sont à faire relire avant la mise en ligne.
 * Relancer le seeder ne remplace pas une page déjà modifiée dans le CMS.
 */
class PageSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->pages() as $page) {
            Page::query()->firstOrCreate(['slug' => $page['slug']], $page);
        }
    }

    /**
     * @return list<array{slug: string, title: string, seo_title: string, seo_description: string, body_html: string}>
     */
    private function pages(): array
    {
        return [
            [
                'slug' => Page::SLUG_ABOUT,
                'title' => 'À propos',
                'seo_title' => 'À propos : qui fait ce site et comment',
                'seo_description' => 'Qui écrit les guides et construit les calculateurs, pourquoi ce site existe et comment chaque contenu est préparé et vérifié.',
                'body_html' => <<<'HTML'
<p>Ce site rassemble des calculateurs gratuits et des guides pratiques pour celles et ceux qui construisent ou rénovent : particuliers qui se lancent, artisans qui veulent vérifier un chiffre vite, sur le chantier, depuis leur téléphone.</p>
<h2>Qui est derrière le site</h2>
<p>[Présente-toi ici : ton parcours, ton lien avec le bâtiment ou le bricolage, ce qui t'a donné envie de créer ces outils.] Le site est édité par MJ Stack, qui publie aussi des vidéos sur YouTube.</p>
<h2>Pourquoi ce site</h2>
<p>Une question précise (quelle hauteur de marche, combien de marches, quelle échappée) mérite une réponse précise, tout de suite, sans inscription. Chaque calculateur donne un résultat en moins d'une minute, avec un schéma et les repères de confort pour savoir si le résultat est bon.</p>
<h2>Comment les contenus sont faits</h2>
<ul>
<li>Les guides sont préparés avec l'aide d'un outil d'intelligence artificielle, puis relus, corrigés et complétés à la main : exemples calculés avec nos propres outils, captures, remarques tirées de l'expérience.</li>
<li>Les chiffres et règles techniques citent leur source. Les normes varient selon le pays et le type de bâtiment : les repères donnés sont indicatifs et ne remplacent pas l'avis d'un professionnel.</li>
<li>Chaque guide affiche sa date de mise à jour et il est relu au moins une fois par an.</li>
</ul>
<h2>Une erreur, une idée ?</h2>
<p>Si un calcul te semble faux ou s'il manque un outil, écris-nous depuis la page Contact : chaque message est lu.</p>
HTML,
            ],
            [
                'slug' => Page::SLUG_LEGAL,
                'title' => 'Mentions légales',
                'seo_title' => 'Mentions légales',
                'seo_description' => 'Éditeur du site, hébergeur et moyen de contact.',
                'body_html' => <<<'HTML'
<h2>Éditeur du site</h2>
<p>[Nom et prénom de l'éditeur], [adresse postale], Madagascar.<br>Nom commercial : MJ Stack.<br>Directeur de la publication : [nom et prénom].<br>Contact : par le formulaire de la page Contact.</p>
<h2>Hébergeur</h2>
<p>OVH SAS, 2 rue Kellermann, 59100 Roubaix, France. Site : ovhcloud.com.</p>
<h2>Propriété intellectuelle</h2>
<p>Les textes, schémas, calculateurs et images de ce site sont protégés. Toute reproduction sans autorisation écrite est interdite, sauf courte citation avec un lien vers la page d'origine.</p>
<h2>Responsabilité</h2>
<p>Les résultats des calculateurs et les conseils des guides sont donnés à titre indicatif. Ils ne remplacent pas l'étude d'un professionnel ni le respect des règles applicables à ton projet.</p>
HTML,
            ],
            [
                'slug' => Page::SLUG_PRIVACY,
                'title' => 'Confidentialité et cookies',
                'seo_title' => 'Confidentialité et cookies',
                'seo_description' => 'Quelles données le site collecte, pourquoi, combien de temps, les partenaires publicitaires et tes droits.',
                'body_html' => <<<'HTML'
<p>Cette page explique quelles données ce site collecte, pourquoi, combien de temps elles sont gardées et comment exercer tes droits.</p>
<h2>Les calculateurs</h2>
<p>Les valeurs que tu saisis dans un calculateur restent dans ton navigateur : elles ne sont pas envoyées au serveur. Le site compte seulement le nombre de calculs lancés par jour, sans aucune donnée personnelle.</p>
<h2>Le formulaire de contact</h2>
<p>Ton nom, ton adresse e-mail et ton message servent uniquement à te répondre. Ils sont effacés automatiquement au bout de 12 mois.</p>
<h2>La liste d'e-mails</h2>
<p>Si tu t'inscris, ton adresse e-mail sert uniquement à t'envoyer les nouveautés du site. L'inscription est confirmée par un e-mail (double confirmation). Chaque e-mail contient un lien de désinscription en un clic ; ton adresse est alors retirée des envois. Les e-mails sont envoyés par un prestataire spécialisé, Brevo (Sendinblue SAS, France).</p>
<h2>Mesure d'audience</h2>
<p>Le site mesure sa fréquentation avec un outil qui ne dépose aucun cookie et ne collecte aucune donnée permettant de t'identifier.</p>
<h2 id="cookies">Publicité et cookies</h2>
<p>Le site est financé par la publicité Google AdSense. Avec ton accord, Google et ses partenaires peuvent déposer des cookies pour afficher des annonces adaptées à tes centres d'intérêt et mesurer leur efficacité. Sans ton accord, seules des annonces non personnalisées sont affichées. Tu peux changer d'avis à tout moment avec le lien « Gérer mes cookies » en bas de chaque page.</p>
<p>Pour en savoir plus sur l'utilisation des données par Google : <a href="https://policies.google.com/technologies/partner-sites?hl=fr" rel="noopener">policies.google.com/technologies/partner-sites</a>.</p>
<h2>Tes droits</h2>
<p>Tu peux demander à accéder à tes données, les corriger ou les faire effacer, en écrivant depuis la page Contact. Tu peux aussi adresser une réclamation à l'autorité de protection des données de ton pays (en France, la CNIL).</p>
<p>Dernière mise à jour : [date de relecture].</p>
HTML,
            ],
        ];
    }
}
