<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingsRequest;
use App\Services\SiteSettings;
use App\Support\Toast;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class SettingsController extends Controller
{
    public function edit(SiteSettings $settings): Response
    {
        return Inertia::render('admin/settings/Edit', [
            'settings' => $settings->all(),
            'slots' => [
                ['key' => 'post_intro', 'label' => 'Article : après l\'introduction'],
                ['key' => 'post_middle', 'label' => 'Article : au milieu'],
                ['key' => 'post_end', 'label' => 'Article : en fin d\'article'],
                ['key' => 'tool_below', 'label' => 'Outil : sous le calculateur'],
                ['key' => 'tool_text', 'label' => 'Outil : dans le texte explicatif'],
            ],
        ]);
    }

    public function update(SettingsRequest $request, SiteSettings $settings): RedirectResponse
    {
        $settings->save($request->validated());

        Toast::success('Réglages enregistrés.');

        return back();
    }
}
