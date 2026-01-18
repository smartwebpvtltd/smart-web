<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('registration screen can be rendered', function () {
    $response = $this->get(route('register'));

    $response->assertOk();
});

test('new users can register', function () {
    $response = $this->post(route('register.store'), [
        'first_name' => 'John',
        'middle_name' => 'Michael',
        'last_name' => 'Doe',
        'email' => 'test@example.com',
        'phone_number' => '+1 (555) 123-4567',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionMissing('errors');
    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('registration requires first name', function () {
    $response = $this->post(route('register.store'), [
        'first_name' => '',
        'last_name' => 'Doe',
        'email' => 'test@example.com',
        'phone_number' => '+1 (555) 123-4567',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasErrors('first_name');
});

test('registration requires last name', function () {
    $response = $this->post(route('register.store'), [
        'first_name' => 'John',
        'last_name' => '',
        'email' => 'test@example.com',
        'phone_number' => '+1 (555) 123-4567',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasErrors('last_name');
});

test('registration requires phone number', function () {
    $response = $this->post(route('register.store'), [
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'test@example.com',
        'phone_number' => '',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasErrors('phone_number');
});

test('registration allows optional middle name', function () {
    $response = $this->post(route('register.store'), [
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'test@example.com',
        'phone_number' => '+1 (555) 123-4567',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('phone number must be unique', function () {
    $this->post(route('register.store'), [
        'first_name' => 'John',
        'last_name' => 'Doe',
        'email' => 'test@example.com',
        'phone_number' => '+15551234567',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    auth()->logout();

    $response = $this->post(route('register.store'), [
        'first_name' => 'Jane',
        'last_name' => 'Smith',
        'email' => 'jane@example.com',
        'phone_number' => '+15551234567',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasErrors('phone_number');
});
