<?php

namespace App\Services;

use App\Models\Post;
use App\Support\ArticleSchema;
use App\Support\Seo;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;

/**
 * Page publique d'un article, partagée par le blog et l'aperçu du CMS.
 */
class PostPageRenderer
{
    public function render(Post $post, bool $preview = false): View
    {
        $post->loadMissing(['category', 'tool', 'cover', 'author.avatar']);

        $related = Post::query()->published()
            ->where('category_id', $post->category_id)
            ->whereKeyNot($post->id)
            ->with(['category', 'cover'])
            ->latest('published_at')
            ->limit(3)
            ->get();

        [$firstPart, $secondPart] = self::splitAfterFirstThird($post->body_html);

        return view('site.blog.post', [
            'post' => $post,
            'tool' => $post->tool?->isPublished() ? $post->tool : null,
            'firstPart' => $firstPart,
            'secondPart' => $secondPart,
            'related' => $related,
            'preview' => $preview,
            'seo' => new Seo(
                title: $post->seo_title ?: $post->title,
                description: $post->seo_description ?: ($post->excerpt ?: self::textExcerpt($post->body_html)),
                canonical: $post->canonical_url ?: $post->url(),
                image: $post->cover?->url(),
                imageWidth: $post->cover?->width,
                imageHeight: $post->cover?->height,
                type: 'article',
                noindex: $preview || $post->noindex,
                analytics: ! $preview,
                breadcrumbs: [
                    ['name' => 'Accueil', 'url' => route('home')],
                    ['name' => 'Blog', 'url' => route('blog.index')],
                    ['name' => $post->category->name, 'url' => $post->category->url()],
                    ['name' => $post->title, 'url' => $post->url()],
                ],
                schemas: [ArticleSchema::for($post)],
            ),
        ]);
    }

    /**
     * Coupe le HTML après le bloc de premier niveau qui termine le premier tiers,
     * pour placer l'encadré « Calcule-le directement ».
     *
     * @return array{0: string, 1: string}
     */
    public static function splitAfterFirstThird(string $html): array
    {
        $blockEnds = self::topLevelBlockEnds($html);
        $count = count($blockEnds);

        if ($count < 3) {
            return [$html, ''];
        }

        $cut = $blockEnds[(int) ceil($count / 3) - 1];

        return [substr($html, 0, $cut), substr($html, $cut)];
    }

    /**
     * Positions de fin des blocs de premier niveau (listes imbriquées comprises).
     *
     * @return list<int>
     */
    private static function topLevelBlockEnds(string $html): array
    {
        preg_match_all('#<(/?)([a-z][a-z0-9]*)\b[^>]*?(/?)>#i', $html, $tags, PREG_SET_ORDER | PREG_OFFSET_CAPTURE);
        $voidTags = ['br', 'img', 'hr', 'col', 'source', 'wbr'];
        $depth = 0;
        $ends = [];

        foreach ($tags as $tag) {
            $name = strtolower($tag[2][0]);

            if (in_array($name, $voidTags, true) || $tag[3][0] === '/') {
                continue;
            }

            if ($tag[1][0] === '') {
                $depth++;

                continue;
            }

            $depth = max(0, $depth - 1);

            if ($depth === 0) {
                $ends[] = $tag[0][1] + strlen($tag[0][0]);
            }
        }

        return $ends;
    }

    /**
     * Description de secours : le début du texte de l'article.
     */
    private static function textExcerpt(string $html): string
    {
        $text = Str::squish(html_entity_decode(strip_tags(str_replace('<', ' <', $html)), ENT_QUOTES | ENT_HTML5));

        return Str::limit($text, Seo::DESCRIPTION_MAX - 1, '…', preserveWords: true);
    }
}
