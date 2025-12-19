<?php

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('it returns true if category is used in menu', function () {
    $category = Category::factory()->create(['slug' => 'test-category']);
    Menu::factory()->create(['link' => '/categories/'.$category->slug]);

    expect($category->isUsedInMenu())->toBeTrue();
});

test('it returns false if category is not used in menu', function () {
    $category = Category::factory()->create(['slug' => 'test-category']);

    expect($category->isUsedInMenu())->toBeFalse();
});
