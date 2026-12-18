<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\User;
use App\Support\Seo;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;

class AuthorController extends Controller
{
    public function show(User $user): View
    {
        $posts = Post::query()->published()->where('author_id', $user->id)->with(['category', 'cover'])->latest('published_at')->paginate(12);

        abort_if($posts->total() === 0 && ! $user->isAdmin(), 404);
        $user->loadMissing('avatar');

        return view('site.author', [
            'author' => $user,
            'posts' => $posts,
            'seo' => new Seo(
                title: $user->name.', auteur',
                description: $user->bio ? Str::limit($user->bio, 150) : "Les guides écrits par {$user->name}.",
                canonical: route('authors.show', $user),
                type: 'profile',
                noindex: $posts->currentPage() > 1,
                breadcrumbs: [
                    ['name' => 'Accueil', 'url' => route('home')],
                    ['name' => $user->name, 'url' => route('authors.show', $user)],
                ],
                schemas: [array_filter([
                    '@type' => 'ProfilePage',
                    'url' => route('authors.show', $user),
                    'mainEntity' => array_filter([
                        '@type' => 'Person',
                        'name' => $user->name,
                        'description' => $user->bio,
                        'image' => $user->avatar?->url(),
                        'sameAs' => array_column($user->links ?? [], 'url') ?: null,
                    ]),
                ])],
            ),
        ]);
    }
}
