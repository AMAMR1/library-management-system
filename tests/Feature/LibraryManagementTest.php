<?php

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\QueryException;

function libraryMember(array $attributes = []): Member
{
    return Member::create(array_merge([
        'name' => 'Library Member',
        'email' => 'member@example.com',
        'phone' => '03001234567',
    ], $attributes));
}

function libraryBook(array $attributes = []): Book
{
    return Book::create(array_merge([
        'title' => 'Testing Laravel',
        'author' => 'A. Author',
        'status' => 'available',
        'member_id' => null,
        'borrowed_at' => null,
    ], $attributes));
}

test('admin can create a book', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $response = $this->actingAs($admin)->post(route('books.store'), [
        'title' => 'Test Book',
        'author' => 'Test Author',
    ]);

    $response->assertRedirect('/books');
    $this->assertDatabaseHas('books', [
        'title' => 'Test Book',
        'author' => 'Test Author',
        'status' => 'available',
        'member_id' => null,
    ]);
});

test('book creation validates required title and author', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $response = $this->actingAs($admin)->from(route('books.create'))
        ->post(route('books.store'), ['title' => '', 'author' => '']);

    $response->assertRedirect(route('books.create'))
        ->assertSessionHasErrors(['title', 'author']);
    $this->assertDatabaseCount('books', 0);
});

test('admin can edit a book', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $book = libraryBook();

    $response = $this->actingAs($admin)->put(route('books.update', $book), [
        'title' => 'Updated Book Title',
        'author' => 'Updated Author',
    ]);

    $response->assertRedirect('/books');
    $this->assertDatabaseHas('books', [
        'id' => $book->id,
        'title' => 'Updated Book Title',
        'author' => 'Updated Author',
    ]);
});

test('book editing validates title and author', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $book = libraryBook();

    $response = $this->actingAs($admin)->from(route('books.edit', $book))
        ->put(route('books.update', $book), ['title' => 'x', 'author' => '']);

    $response->assertRedirect(route('books.edit', $book))
        ->assertSessionHasErrors(['title', 'author']);
    $this->assertDatabaseHas('books', [
        'id' => $book->id,
        'title' => 'Testing Laravel',
        'author' => 'A. Author',
    ]);
});

test('admin can delete a book without borrowing history', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $book = libraryBook();

    $response = $this->actingAs($admin)->delete(route('books.destroy', $book));

    $response->assertRedirect('/books');
    $this->assertDatabaseMissing('books', ['id' => $book->id]);
});

test('admin can create a member', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $response = $this->actingAs($admin)->post(route('members.store'), [
        'name' => 'New Member',
        'email' => 'new.member@example.com',
        'phone' => '03009876543',
    ]);

    $response->assertRedirect('/members');
    $this->assertDatabaseHas('members', [
        'name' => 'New Member',
        'email' => 'new.member@example.com',
        'phone' => '03009876543',
    ]);
});

test('admin can edit a member without changing unique contact details', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $member = libraryMember();

    $this->actingAs($admin)
        ->get(route('members.index'))->assertOk();
    $this->get(route('members.show', $member))->assertOk();
    $this->get(route('members.create'))->assertOk();
    $this->get(route('members.edit', $member))->assertOk();

    $response = $this->put(route('members.update', $member), [
        'name' => 'Updated Member',
        'email' => $member->email,
        'phone' => $member->phone,
    ]);

    $response->assertRedirect('/members');
    $this->assertDatabaseHas('members', [
        'id' => $member->id,
        'name' => 'Updated Member',
        'email' => $member->email,
        'phone' => $member->phone,
    ]);
});

test('admin can delete a member without borrowing history', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $member = libraryMember();

    $response = $this->actingAs($admin)->delete(route('members.destroy', $member));

    $response->assertRedirect('/members');
    $this->assertDatabaseMissing('members', ['id' => $member->id]);
});

test('the database rejects duplicate member emails', function () {
    $member = libraryMember();

    $this->expectException(QueryException::class);

    Member::create([
        'name' => 'Duplicate Email Member',
        'email' => $member->email,
        'phone' => '03004445555',
    ]);
});

test('the database rejects duplicate member phone numbers', function () {
    $member = libraryMember();

    $this->expectException(QueryException::class);

    Member::create([
        'name' => 'Duplicate Phone Member',
        'email' => 'duplicate.phone@example.com',
        'phone' => $member->phone,
    ]);
});

test('an authenticated user can borrow an available book and a history record is created', function () {
    $user = User::factory()->create();
    $member = libraryMember();
    $book = libraryBook();

    $response = $this->actingAs($user)->from(route('books.show', $book))
        ->post(route('books.borrow', $book), ['member_id' => $member->id]);

    $response->assertRedirect(route('books.show', $book));
    $this->assertDatabaseHas('books', [
        'id' => $book->id,
        'status' => 'borrowed',
        'member_id' => $member->id,
    ]);
    $this->assertDatabaseHas('borrowings', [
        'book_id' => $book->id,
        'member_id' => $member->id,
        'returned_at' => null,
    ]);
    expect($book->fresh()->borrowed_at)->not->toBeNull();
});

test('an authenticated user can return a borrowed book and close its history record', function () {
    $user = User::factory()->create();
    $member = libraryMember();
    $borrowedAt = now()->subDay();
    $book = libraryBook([
        'status' => 'borrowed',
        'member_id' => $member->id,
        'borrowed_at' => $borrowedAt,
    ]);
    $borrowing = Borrowing::create([
        'book_id' => $book->id,
        'member_id' => $member->id,
        'borrowed_at' => $borrowedAt,
    ]);

    $response = $this->actingAs($user)->from(route('books.show', $book))
        ->post(route('books.return', $book));

    $response->assertRedirect(route('books.show', $book));
    $this->assertDatabaseHas('books', [
        'id' => $book->id,
        'status' => 'available',
        'member_id' => null,
        'borrowed_at' => null,
    ]);
    expect($borrowing->fresh()->returned_at)->not->toBeNull();
});

test('an already borrowed book cannot be borrowed again', function () {
    $user = User::factory()->create();
    $member = libraryMember();
    $otherMember = libraryMember([
        'name' => 'Another Member',
        'email' => 'another.member@example.com',
        'phone' => '03001112222',
    ]);
    $borrowedAt = now()->subDay();
    $book = libraryBook([
        'status' => 'borrowed',
        'member_id' => $member->id,
        'borrowed_at' => $borrowedAt,
    ]);
    Borrowing::create([
        'book_id' => $book->id,
        'member_id' => $member->id,
        'borrowed_at' => $borrowedAt,
    ]);

    $response = $this->actingAs($user)->from(route('books.show', $book))
        ->post(route('books.borrow', $book), ['member_id' => $otherMember->id]);

    $response->assertRedirect(route('books.show', $book))
        ->assertSessionHas('error', 'This book is not available for borrowing.');
    $this->assertDatabaseCount('borrowings', 1);
    $this->assertDatabaseHas('books', [
        'id' => $book->id,
        'status' => 'borrowed',
        'member_id' => $member->id,
    ]);
});

test('normal users cannot access member routes and do not see restricted member links', function () {
    $user = User::factory()->create(['is_admin' => false]);
    $book = libraryBook();
    $member = libraryMember();
    $borrowedAt = now();
    $borrowedBook = libraryBook([
        'title' => 'Borrowed Test Book',
        'status' => 'borrowed',
        'member_id' => $member->id,
        'borrowed_at' => $borrowedAt,
    ]);
    Borrowing::create([
        'book_id' => $borrowedBook->id,
        'member_id' => $member->id,
        'borrowed_at' => $borrowedAt,
    ]);

    $this->actingAs($user)
        ->get(route('books.index'))->assertOk();
    $this->get(route('books.show', $book))
        ->assertOk()
        ->assertSee('Borrow book')
        ->assertDontSee(route('members.show', $member));
    $this->get(route('dashboard'))
        ->assertOk()
        ->assertDontSee('Total members')
        ->assertDontSee(route('members.index'));
    $this->get(route('books.show', $borrowedBook))
        ->assertOk()
        ->assertSee('Return book')
        ->assertDontSee(route('members.show', $member));
    $this->get(route('borrowings.history'))
        ->assertOk()
        ->assertSee('Library Member')
        ->assertDontSee(route('members.show', $member));

    $this->get(route('members.index'))->assertForbidden();
    $this->get(route('members.show', $member))->assertForbidden();
    $this->get(route('members.create'))->assertForbidden();
    $this->get(route('members.edit', $member))->assertForbidden();

    $this->post(route('books.store'), [
        'title' => 'Forbidden Book', 'author' => 'Forbidden Author',
    ])->assertForbidden();
    $this->put(route('books.update', $book), [
        'title' => 'Changed Book', 'author' => 'Changed Author',
    ])->assertForbidden();
    $this->delete(route('books.destroy', $book))->assertForbidden();

    $this->post(route('members.store'), [
        'name' => 'Forbidden Member',
        'email' => 'forbidden@example.com',
        'phone' => '03009998887',
    ])->assertForbidden();
    $this->put(route('members.update', $member), [
        'name' => '',
        'email' => 'invalid',
        'phone' => '1',
    ])->assertForbidden();
    $this->delete(route('members.destroy', $member))->assertForbidden();
});

test('unauthenticated users are redirected from protected library pages', function () {
    $book = libraryBook();
    $member = libraryMember();

    $protectedPages = [
        route('dashboard'),
        route('books.index'),
        route('books.create'),
        route('books.show', $book),
        route('books.edit', $book),
        route('members.index'),
        route('members.create'),
        route('members.show', $member),
        route('members.edit', $member),
        route('borrowings.history'),
        route('profile.edit'),
    ];

    foreach ($protectedPages as $page) {
        $this->get($page)->assertRedirect(route('login'));
    }
});
test('member creation rejects invalid fields and duplicate contact details', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $existingMember = libraryMember();

    $invalidResponse = $this->actingAs($admin)->from(route('members.create'))
        ->post(route('members.store'), [
            'name' => 'Al',
            'email' => 'not-an-email',
            'phone' => '123',
        ]);

    $invalidResponse->assertRedirect(route('members.create'))
        ->assertSessionHasErrors(['name', 'email', 'phone']);
    $this->assertDatabaseCount('members', 1);

    $duplicateResponse = $this->from(route('members.create'))
        ->post(route('members.store'), [
            'name' => 'Another Member',
            'email' => $existingMember->email,
            'phone' => $existingMember->phone,
        ]);

    $duplicateResponse->assertRedirect(route('members.create'))
        ->assertSessionHasErrors(['email', 'phone']);
    $this->assertDatabaseCount('members', 1);
});

test('member update rejects invalid fields and contact details used by another member', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $member = libraryMember();
    $otherMember = libraryMember([
        'name' => 'Other Member',
        'email' => 'other.member@example.com',
        'phone' => '03001112222',
    ]);

    $invalidResponse = $this->actingAs($admin)->from(route('members.edit', $member))
        ->put(route('members.update', $member), [
            'name' => 'Al',
            'email' => 'not-an-email',
            'phone' => '123',
        ]);

    $invalidResponse->assertRedirect(route('members.edit', $member))
        ->assertSessionHasErrors(['name', 'email', 'phone']);

    $duplicateResponse = $this->from(route('members.edit', $member))
        ->put(route('members.update', $member), [
            'name' => 'Updated Member',
            'email' => $otherMember->email,
            'phone' => $otherMember->phone,
        ]);

    $duplicateResponse->assertRedirect(route('members.edit', $member))
        ->assertSessionHasErrors(['email', 'phone']);
    $this->assertDatabaseHas('members', [
        'id' => $member->id,
        'name' => 'Library Member',
        'email' => 'member@example.com',
        'phone' => '03001234567',
    ]);
});

test('a member with borrowing history cannot be deleted', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $member = libraryMember();
    $book = libraryBook();
    $borrowing = Borrowing::create([
        'book_id' => $book->id,
        'member_id' => $member->id,
        'borrowed_at' => now()->subDays(2),
        'returned_at' => now()->subDay(),
    ]);

    $response = $this->actingAs($admin)->from(route('members.show', $member))
        ->delete(route('members.destroy', $member));

    $response->assertRedirect(route('members.show', $member))
        ->assertSessionHas('error', 'This member cannot be deleted because they have borrowing history.');
    $this->assertDatabaseHas('members', ['id' => $member->id]);
    $this->assertDatabaseHas('borrowings', ['id' => $borrowing->id, 'member_id' => $member->id]);
});

test('borrowing rejects a nonexistent member id without changing the book', function () {
    $user = User::factory()->create();
    $book = libraryBook();
    $nonexistentMemberId = 999999;

    $response = $this->actingAs($user)->from(route('books.show', $book))
        ->post(route('books.borrow', $book), ['member_id' => $nonexistentMemberId]);

    $response->assertRedirect(route('books.show', $book))
        ->assertSessionHasErrors('member_id');
    $this->assertDatabaseHas('books', [
        'id' => $book->id,
        'status' => 'available',
        'member_id' => null,
    ]);
    $this->assertDatabaseCount('borrowings', 0);
});
