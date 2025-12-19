<?php

namespace Tests\Feature;

use App\Filament\Resources\UserResource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('super admin can access the user resource', function () {
    $superAdmin = User::factory()->create(['role' => 'super-admin']);
    $this->actingAs($superAdmin);

    $this->get(UserResource::getUrl('index'))
        ->assertSuccessful();
});

it('admin cannot access the user resource', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin);

    $this->get(UserResource::getUrl('index'))->assertForbidden();
});

it('user cannot access the user resource', function () {
    $user = User::factory()->create(['role' => 'user']);
    $this->actingAs($user);

    $this->get(UserResource::getUrl('index'))->assertForbidden();
});

it('guest cannot access the user resource and is redirected to login', function () {
    $this->get(UserResource::getUrl('index'))->assertRedirect(route('filament.admin.auth.login'));
});

it('super admin can list users', function () {
    $superAdmin = User::factory()->create(['role' => 'super-admin']);
    $users = User::factory()->count(5)->create();

    $this->actingAs($superAdmin);

    $page = $this->get(UserResource\Pages\ListUsers::getUrl());

    $page->assertOk();

    $this->assertCount(5, $users);

    $this->get(UserResource\Pages\ListUsers::getUrl())
        ->assertSee($users[0]->name);
});
