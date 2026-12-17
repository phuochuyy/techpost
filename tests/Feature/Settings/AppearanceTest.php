<?php

use App\Models\User;

test('users can choose an appearance', function (string $appearance) {
    $this->actingAs(User::factory()->create())
        ->put(route('appearance.update'), ['appearance' => $appearance])
        ->assertRedirect(route('appearance.edit'))
        ->assertPlainCookie('appearance', $appearance);
})->with(['light', 'dark', 'system']);

test('an unknown appearance is rejected', function () {
    $this->actingAs(User::factory()->create())
        ->from(route('appearance.edit'))
        ->put(route('appearance.update'), ['appearance' => 'neon'])
        ->assertSessionHasErrors('appearance')
        ->assertCookieMissing('appearance');
});

test('pages use the saved appearance', function (string $cookie, string $attributes) {
    $this->withUnencryptedCookie('appearance', $cookie)
        ->get(route('home'))
        ->assertOk()
        ->assertSee($attributes, false);
})->with([
    'dark' => ['dark', 'data-appearance="dark" class="dark"'],
    'light' => ['light', 'data-appearance="light" class=""'],
    'invalid value' => ['"><script>', 'data-appearance="system" class=""'],
]);

test('pages follow the system appearance by default', function () {
    $this->get(route('home'))->assertSee('data-appearance="system" class=""', false);
});

test('the appearance page marks the current choice', function () {
    $this->actingAs(User::factory()->create())
        ->withUnencryptedCookie('appearance', 'dark')
        ->get(route('appearance.edit'))
        ->assertOk()
        ->assertSeeInOrder(['value="light"', 'aria-pressed="false"', 'value="dark"', 'aria-pressed="true"'], false);
});
