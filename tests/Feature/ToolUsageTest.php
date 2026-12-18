<?php

use App\Models\Tool;
use Illuminate\Support\Facades\Schema;

test('un calcul lancé ajoute un au compteur du jour, sans donnée personnelle', function () {
    $tool = Tool::factory()->create();

    $this->postJson(route('tools.usage', $tool))->assertNoContent();
    $this->postJson(route('tools.usage', $tool))->assertNoContent();

    $this->assertDatabaseCount('tool_usages', 1);
    $this->assertDatabaseHas('tool_usages', [
        'tool_id' => $tool->id,
        'day' => today()->toDateString(),
        'count' => 2,
    ]);

    expect(Schema::getColumnListing('tool_usages'))->toEqualCanonicalizing(['id', 'tool_id', 'day', 'count']);
});

test('le compteur refuse un outil en brouillon', function () {
    $tool = Tool::factory()->draft()->create();

    $this->postJson(route('tools.usage', $tool))->assertNotFound();
    $this->assertDatabaseCount('tool_usages', 0);
});

test('le compteur est limité par visiteur', function () {
    $tool = Tool::factory()->create();

    for ($i = 0; $i < 30; $i++) {
        $this->postJson(route('tools.usage', $tool))->assertNoContent();
    }

    $this->postJson(route('tools.usage', $tool))->assertTooManyRequests();
});
