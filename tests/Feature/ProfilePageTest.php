<?php

namespace Tests\Feature;

use App\Filament\Pages\EditProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

use function Pest\Livewire\livewire;

uses(RefreshDatabase::class);

it('authenticated user can access their profile page', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->get(EditProfile::getUrl())->assertSuccessful();
});

it('authenticated user can update their profile information', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    livewire(EditProfile::class)
        ->fillForm([
            'name' => 'New Name',
            'email' => 'new@email.com',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $user->refresh();

    expect($user->name)->toBe('New Name');
    expect($user->email)->toBe('new@email.com');
});

it('authenticated user can update their password', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    livewire(EditProfile::class)
        ->fillForm([
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $user->refresh();

    expect(Hash::check('new-password', $user->password))->toBeTrue();
});

it('guest cannot access the profile page and is redirected to login', function () {
    $this->get(EditProfile::getUrl())->assertRedirect(route('filament.admin.auth.login'));
});
