<?php

use App\Models\User;
use Laravel\Fortify\Fortify;
use PragmaRX\Google2FA\Google2FA;

beforeEach(function () {
    $this->user = User::factory()->create();

    $this->actingAs($this->user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->from(route('two-factor.show'));
});

function startTwoFactorSetup(): string
{
    test()->get(route('two-factor.show'))->assertSee('Turn on');
    test()->post(route('two-factor.enable'))->assertRedirect(route('two-factor.show'));

    return Fortify::currentEncrypter()->decrypt(test()->user->refresh()->two_factor_secret);
}

test('setup shows the qr code and the secret key', function () {
    $secret = startTwoFactorSetup();

    $this->get(route('two-factor.show'))
        ->assertOk()
        ->assertSee('<svg', false)
        ->assertSee($secret)
        ->assertSee('Finish setting up');
});

test('a valid code turns two factor authentication on and shows the recovery codes', function () {
    $secret = startTwoFactorSetup();

    $this->post(route('two-factor.confirm'), ['code' => app(Google2FA::class)->getCurrentOtp($secret)])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('two-factor.show'));

    $this->get(route('two-factor.show'))
        ->assertSee('Two-factor authentication is on')
        ->assertSee($this->user->refresh()->recoveryCodes()[0])
        ->assertDontSee($secret);

    expect($this->user->hasEnabledTwoFactorAuthentication())->toBeTrue();
});

test('an invalid code shows an error and keeps the setup open', function () {
    $secret = startTwoFactorSetup();
    $this->get(route('two-factor.show'));

    $this->followingRedirects()
        ->post(route('two-factor.confirm'), ['code' => 'wrong'])
        ->assertSee('The provided two factor authentication code was invalid.')
        ->assertSee($secret);

    expect($this->user->refresh()->hasEnabledTwoFactorAuthentication())->toBeFalse();
});

test('setup can be cancelled', function () {
    startTwoFactorSetup();

    $this->delete(route('two-factor.disable'))->assertRedirect(route('two-factor.show'));

    $this->get(route('two-factor.show'))->assertSee('Turn on');
    expect($this->user->refresh()->two_factor_secret)->toBeNull();
});

test('recovery codes can be regenerated and two factor authentication turned off', function () {
    $secret = startTwoFactorSetup();
    $this->post(route('two-factor.confirm'), ['code' => app(Google2FA::class)->getCurrentOtp($secret)]);
    $oldCodes = $this->user->refresh()->recoveryCodes();

    $this->post(route('two-factor.regenerate-recovery-codes'));
    $newCodes = $this->user->refresh()->recoveryCodes();
    expect($newCodes)->not->toEqual($oldCodes);

    $this->get(route('two-factor.show'))
        ->assertSee('New recovery codes generated')
        ->assertSee($newCodes[0])
        ->assertDontSee($oldCodes[0]);

    $this->delete(route('two-factor.disable'));
    expect($this->user->refresh()->hasEnabledTwoFactorAuthentication())->toBeFalse();
});

test('every settings page links to the other settings pages', function (string $route) {
    $this->get(route($route))
        ->assertOk()
        ->assertSee(route('profile.edit'))
        ->assertSee(route('user-password.edit'))
        ->assertSee(route('two-factor.show'))
        ->assertSee(route('appearance.edit'));
})->with(['profile.edit', 'user-password.edit', 'two-factor.show', 'appearance.edit']);
