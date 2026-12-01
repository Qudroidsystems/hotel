<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
    auth()->logout();
    $this->user = User::create(['name' => 'Ada Desk', 'username' => 'ada.desk', 'email' => 'ada@test.local',
        'phone_number' => '+234 803 123 4567', 'password' => bcrypt('Secret@123')]);
    $this->user->assignRole('Front Desk');
});

test('staff can sign in on the website with e-mail, username or phone number', function (string $login) {
    $this->post('/login', ['email' => $login, 'password' => 'Secret@123'])->assertRedirect();
    $this->assertAuthenticatedAs($this->user);
})->with(['ada@test.local', 'ada.desk', '08031234567', '+2348031234567']);

test('a wrong password is still refused when signing in with a phone number', function () {
    $this->post('/login', ['email' => '08031234567', 'password' => 'nope'])->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('a phone number shared by two people never signs either of them in', function () {
    User::create(['name' => 'Twin', 'username' => 'twin', 'email' => 'twin@test.local',
        'phone_number' => '08031234567', 'password' => bcrypt('Secret@123')]);
    $this->post('/login', ['email' => '08031234567', 'password' => 'Secret@123'])->assertSessionHasErrors('email');
    $this->assertGuest();
});
