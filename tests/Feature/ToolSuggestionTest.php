<?php

use App\Models\Member;
use App\Models\Post;
use App\Models\Tool;
use App\Models\ToolSuggestion;
use App\Models\User;

test('une page d\'outil propose l\'étape suivante, seulement si sa cible est publiée', function () {
    $tool = Tool::factory()->create();
    ToolSuggestion::factory()->for($tool)->create(['phrase' => 'Calcule ton tarif', 'target_tool_id' => Tool::factory()]);
    ToolSuggestion::factory()->for($tool)->create(['phrase' => 'Cible en brouillon', 'target_tool_id' => Tool::factory()->draft()]);
    ToolSuggestion::factory()->for($tool)->create(['phrase' => 'Suggestion coupée', 'target_tool_id' => Tool::factory(), 'is_active' => false]);

    $this->get(route('tools.show', $tool))->assertOk()
        ->assertSee('Calcule ton tarif')->assertDontSee('Cible en brouillon')->assertDontSee('Suggestion coupée');
});

test('un clic est compté sans rien garder sur le visiteur', function () {
    $suggestion = ToolSuggestion::factory()->create();

    $this->postJson(route('suggestions.click', $suggestion))->assertNoContent();
    $this->postJson(route('suggestions.click', $suggestion))->assertNoContent();

    expect($suggestion->fresh()->clicks)->toBe(2);
});

test('Mon espace propose une seule suggestion, et une suggestion masquée ne revient pas', function () {
    $tool = Tool::factory()->create();
    [$first, $second] = [
        ToolSuggestion::factory()->for($tool)->create(['phrase' => 'Première idée', 'position' => 1]),
        ToolSuggestion::factory()->for($tool)->create(['phrase' => 'Deuxième idée', 'position' => 2, 'target_tool_id' => null, 'target_post_id' => Post::factory()]),
    ];
    $this->actingAs(Member::factory()->create(), 'members')
        ->putJson(route('members.data.update', $tool), ['revision' => 0, 'donnees' => ['a' => 1]]);

    $this->get(route('members.space'))->assertSee('Première idée')->assertDontSee('Deuxième idée');
    $this->post(route('members.suggestions.hide', $first))->assertRedirect(route('members.space'));
    $this->get(route('members.space'))->assertDontSee('Première idée')->assertSee('Deuxième idée');
    $this->post(route('members.suggestions.hide', $second));
    $this->get(route('members.space'))->assertOk()->assertDontSee('Deuxième idée');
});

test('l\'administrateur gère les suggestions, le rédacteur non', function () {
    [$tool, $target] = Tool::factory()->count(2)->create();
    $data = ['tool_id' => $tool->id, 'mechanism' => null, 'phrase' => 'Fais un devis', 'target_tool_id' => $target->id, 'target_post_id' => null, 'position' => 1, 'is_active' => true];

    $this->actingAs(User::factory()->create())->post(route('admin.suggestions.store'), $data)->assertForbidden();

    $this->actingAs(User::factory()->admin()->create());
    $this->post(route('admin.suggestions.store'), $data)->assertSessionHasNoErrors();
    $this->post(route('admin.suggestions.store'), [...$data, 'target_tool_id' => null])->assertSessionHasErrors('target_tool_id');
    $this->post(route('admin.suggestions.store'), [...$data, 'target_tool_id' => $tool->id])->assertSessionHasErrors('target_tool_id');

    expect(ToolSuggestion::query()->sole()->phrase)->toBe('Fais un devis');
});
