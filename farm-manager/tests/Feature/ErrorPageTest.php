<?php

use App\Models\Farm;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('a forbidden page shows the error screen', function () {
    $owner = User::factory()->create();
    $otherFarm = Farm::factory()->create();

    $this->actingAs($owner)
        ->get(route('farms.show', $otherFarm))
        ->assertForbidden()
        ->assertInertia(fn (Assert $page) => $page->component('error')->where('status', 403));
});

test('a missing record shows the error screen', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->get('/farms/999')
        ->assertNotFound()
        ->assertInertia(fn (Assert $page) => $page->component('error')->where('status', 404));
});

test('an unknown address shows the error screen', function () {
    $this->get('/no-such-page')
        ->assertNotFound()
        ->assertInertia(fn (Assert $page) => $page->component('error')->where('status', 404));
});

test('json requests keep the default error response', function () {
    $this->actingAs(User::factory()->create())
        ->getJson(route('users.index'))
        ->assertForbidden()
        ->assertJsonStructure(['message']);
});
