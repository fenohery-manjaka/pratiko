<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Support\Toast;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ContactMessageController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/messages/Index', [
            'messages' => ContactMessage::query()->orderByRaw('handled_at is not null')->latest()->paginate(30)
                ->through(fn (ContactMessage $message): array => [
                    'id' => $message->id,
                    'name' => $message->name,
                    'email' => $message->email,
                    'message' => $message->message,
                    'createdAt' => $message->created_at?->toIso8601String(),
                    'handled' => $message->handled_at !== null,
                ]),
            'retentionDays' => config('pratiko.contact_retention_days'),
        ]);
    }

    public function update(Request $request, ContactMessage $message): RedirectResponse
    {
        $handled = $request->validate(['handled' => ['required', 'boolean']])['handled'];
        $message->forceFill(['handled_at' => $handled ? now() : null])->save();

        return back();
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        Toast::success('Message supprimé.');

        return back();
    }
}
