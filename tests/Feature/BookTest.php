<?php

use App\Models\User;

test('admin can create a book', function () {
    $admin = User::factory()->create([
        'is_admin' => true,]);

    $this->actingAs($admin);

   $response = $this->post('/books', [
    'title' => 'Test Book',
    'author' => 'Test Author',
]);

$response->assertRedirect('/books');
// 5. Assert the database contains the book
    $this->assertDatabaseHas('books', [
        'title' => 'Test Book',
        'author' => 'Test Author',
        'status' => 'available',
        'member_id' => null,
    ]);

});
