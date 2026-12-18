<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Http\Resources\Admin\MediaResource;
use App\Models\Media;
use App\Models\User;
use App\Services\RedirectManager;
use App\Support\Options;
use App\Support\Toast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Comptes du CMS et profils d'auteur. L'inscription publique est fermée :
 * un compte est créé ici, puis reçoit un lien pour choisir son mot de passe.
 */
class UserController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('admin/users/Index', [
            'users' => User::query()->withCount('posts')->orderBy('name')->get()->map(fn (User $user): array => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role->label(),
                'twoFactor' => $user->hasTwoFactorEnabled(),
                'postsCount' => $user->posts_count,
                'isMe' => $user->is($request->user()),
            ]),
        ]);
    }

    public function create(): Response
    {
        return $this->form((new User)->forceFill(['role' => Role::Editor]));
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $user = new User;
        $user->forceFill([
            ...$request->validated(),
            'password' => Str::password(40),
            'email_verified_at' => now(),
        ])->save();

        Password::sendResetLink(['email' => $user->email]);

        Toast::success('Compte créé : un lien pour choisir le mot de passe a été envoyé.');

        return to_route('admin.users.index');
    }

    public function edit(User $user): Response
    {
        return $this->form($user);
    }

    public function update(UserRequest $request, User $user, RedirectManager $redirects): RedirectResponse
    {
        $data = $request->validated();

        if ($user->is($request->user()) && $data['role'] !== Role::Admin->value) {
            Toast::error('Tu ne peux pas retirer ton propre rôle d\'administrateur.');

            return back();
        }

        $oldSlug = $user->slug;
        $user->forceFill($data)->save();

        if ($oldSlug !== null && $oldSlug !== $user->slug) {
            $redirects->record('/auteur/'.$oldSlug, '/auteur/'.$user->slug);
        }

        Toast::success('Compte enregistré.');

        return to_route('admin.users.index');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            Toast::error('Tu ne peux pas supprimer ton propre compte ici.');

            return back();
        }

        if ($user->posts()->exists()) {
            Toast::error('Ce compte a écrit des articles : attribue-les à un autre auteur avant de le supprimer.');

            return back();
        }

        $user->delete();

        Toast::success('Compte supprimé.');

        return to_route('admin.users.index');
    }

    private function form(User $user): Response
    {
        return Inertia::render('admin/users/Form', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name ?? '',
                'slug' => $user->slug ?? '',
                'email' => $user->email ?? '',
                'role' => $user->role->value,
                'bio' => $user->bio ?? '',
                'avatar_media_id' => $user->avatar_media_id,
                'links' => $user->links ?? [],
                'url' => $user->exists && $user->slug ? route('authors.show', $user) : null,
            ],
            'roles' => Options::fromEnum(Role::cases()),
            'media' => MediaResource::collection(Media::query()->latest()->limit(60)->get())->resolve(),
        ]);
    }
}
