<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PostStatus;
use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\ToolUsage;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user = $request->user('web');
        $posts = Post::query()->when(! $user->isAdmin(), fn ($query) => $query->where('author_id', $user->id));

        return Inertia::render('admin/Dashboard', [
            'stats' => [
                'published' => (clone $posts)->where('status', PostStatus::Published)->count(),
                'drafts' => (clone $posts)->where('status', PostStatus::Draft)->count(),
                'calculations30d' => (int) ToolUsage::query()->where('day', '>=', today()->subDays(29))->sum('count'),
                'unreadMessages' => $user->isAdmin() ? ContactMessage::query()->whereNull('handled_at')->count() : null,
            ],
            'recentPosts' => (clone $posts)->with('category:id,name')->latest('updated_at')->limit(8)
                ->get(['id', 'title', 'status', 'category_id', 'updated_at'])
                ->map(fn (Post $post): array => [
                    'id' => $post->id,
                    'title' => $post->title,
                    'status' => $post->status->value,
                    'statusLabel' => $post->status->label(),
                    'category' => $post->category->name,
                    'updatedAt' => $post->updated_at?->toIso8601String(),
                ]),
        ]);
    }
}
