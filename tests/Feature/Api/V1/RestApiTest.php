<?php

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Gender;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

function apiBearer(User $user): array
{
    return ['Authorization' => 'Bearer '.$user->createToken('feature-test')->plainTextToken];
}

beforeEach(function () {
    $this->gender = Gender::create(['name' => 'Мужской']);
    $this->country = Country::create(['name' => 'Казахстан']);
    $this->category = Category::create(['name' => 'Драма']);
    $this->film = Film::create([
        'name' => 'Тестовый фильм',
        'country_id' => $this->country->id,
        'duration' => 100,
        'year_of_issue' => 2020,
        'age' => 12,
        'link_video' => 'https://example.test/video',
    ]);
    $this->film->categories()->attach($this->category);
    $this->user = User::create([
        'fio' => 'Тестовый Пользователь',
        'birthday' => '2000-01-02',
        'gender_id' => $this->gender->id,
        'email' => 'viewer@example.test',
        'password' => 'viewer-password',
    ]);
});

it('lists films with paging filters sorting and computed fields', function () {
    $ratingUser = User::create([
        'fio' => 'Другой Зритель',
        'birthday' => '1995-05-06',
        'gender_id' => $this->gender->id,
        'email' => 'other@example.test',
        'password' => 'other-password',
    ]);
    Rating::create(['film_id' => $this->film->id, 'user_id' => $ratingUser->id, 'ball' => 4]);
    Review::create(['film_id' => $this->film->id, 'user_id' => $ratingUser->id, 'message' => 'Хороший фильм', 'is_approved' => true]);
    Review::create(['film_id' => $this->film->id, 'user_id' => $this->user->id, 'message' => 'Ожидает проверки', 'is_approved' => false]);

    $this->getJson('/api/v1/films?size=1&sortBy=rating&sortDir=desc&category='.$this->category->id.'&country='.$this->country->id.'&search=Тестовый')
        ->assertOk()
        ->assertJsonPath('page', 1)
        ->assertJsonPath('size', 1)
        ->assertJsonPath('total', 1)
        ->assertJsonPath('films.0.id', $this->film->id)
        ->assertJsonPath('films.0.country.name', 'Казахстан')
        ->assertJsonPath('films.0.categories.0.name', 'Драма')
        ->assertJsonPath('films.0.ratingAvg', 4)
        ->assertJsonPath('films.0.reviewCount', 1)
        ->assertHeader('Content-Type', 'application/json');
});

it('rejects invalid film list query parameters', function () {
    $this->getJson('/api/v1/films?page=0&size=0&sortBy=unknown')
        ->assertUnprocessable()
        ->assertJsonPath('message', 'Invalid query parameters')
        ->assertJsonValidationErrors(['page', 'size', 'sortBy']);
});

it('returns a film by id and a not found response for an unknown film', function () {
    $this->getJson('/api/v1/films/'.$this->film->id)
        ->assertOk()
        ->assertJsonPath('id', $this->film->id)
        ->assertJsonPath('name', 'Тестовый фильм');

    $this->getJson('/api/v1/films/99999')
        ->assertNotFound()
        ->assertExactJson(['message' => 'Film not found']);
});

it('lists categories with parent category and film count', function () {
    $child = Category::create(['name' => 'Детектив', 'parent_id' => $this->category->id]);
    $this->film->categories()->attach($child);

    $this->getJson('/api/v1/categories')
        ->assertOk()
        ->assertJsonPath('categories.0.filmCount', 1)
        ->assertJsonFragment(['parentCategory' => ['id' => $this->category->id, 'name' => 'Драма']]);
});

it('lists countries with film counts', function () {
    $this->getJson('/api/v1/countries')
        ->assertOk()
        ->assertJsonPath('countries.0.id', $this->country->id)
        ->assertJsonPath('countries.0.name', 'Казахстан')
        ->assertJsonPath('countries.0.filmCount', 1);
});

it('lists genders', function () {
    $this->getJson('/api/v1/genders')
        ->assertOk()
        ->assertJsonPath('genders.0.id', $this->gender->id)
        ->assertJsonPath('genders.0.name', 'Мужской');
});

it('lists only approved reviews for a film', function () {
    Review::create(['film_id' => $this->film->id, 'user_id' => $this->user->id, 'message' => 'Одобренный отзыв', 'is_approved' => true]);
    $pendingUser = User::create([
        'fio' => 'Ещё Зритель',
        'birthday' => '1990-01-01',
        'gender_id' => $this->gender->id,
        'email' => 'pending@example.test',
        'password' => 'password',
    ]);
    Review::create(['film_id' => $this->film->id, 'user_id' => $pendingUser->id, 'message' => 'Скрытый отзыв', 'is_approved' => false]);

    $this->getJson('/api/v1/films/'.$this->film->id.'/reviews')
        ->assertOk()
        ->assertJsonCount(1, 'reviews')
        ->assertJsonPath('reviews.0.user.fio', 'Тестовый Пользователь')
        ->assertJsonPath('reviews.0.message', 'Одобренный отзыв');

    $this->getJson('/api/v1/films/99999/reviews')->assertNotFound()->assertExactJson(['message' => 'Film not found']);
});

it('registers a viewer and returns a bearer token', function () {
    $this->postJson('/api/v1/auth/signup', [
        'fio' => 'Новый Пользователь',
        'email' => 'new@example.test',
        'password' => 'strong-password',
        'birthday' => '2001-03-04',
        'gender_id' => $this->gender->id,
    ])
        ->assertCreated()
        ->assertJsonPath('status', 'success')
        ->assertJsonPath('fio', 'Новый Пользователь')
        ->assertJsonStructure(['token', 'id']);

    $this->assertDatabaseHas('users', ['email' => 'new@example.test']);
    expect(Hash::check('strong-password', User::where('email', 'new@example.test')->firstOrFail()->password))->toBeTrue();
});

it('validates registration fields and duplicate email', function () {
    $payload = [
        'fio' => 'Тестовый Пользователь',
        'email' => 'viewer@example.test',
        'password' => 'short',
        'birthday' => 'not-a-date',
        'gender_id' => 999,
    ];

    $this->postJson('/api/v1/auth/signup', $payload)
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email', 'password', 'birthday', 'gender_id']);

    $this->post('/api/v1/auth/signup', [])
        ->assertUnprocessable()
        ->assertHeader('Content-Type', 'application/json')
        ->assertJsonValidationErrors(['fio', 'email', 'password', 'birthday', 'gender_id']);
});

it('signs in with valid credentials and rejects invalid credentials', function () {
    $this->postJson('/api/v1/auth/signin', ['email' => $this->user->email, 'password' => 'viewer-password'])
        ->assertOk()
        ->assertJsonPath('status', 'success')
        ->assertJsonPath('id', $this->user->id)
        ->assertJsonStructure(['token']);

    $this->postJson('/api/v1/auth/signin', ['email' => $this->user->email, 'password' => 'wrong-password'])
        ->assertUnauthorized()
        ->assertExactJson(['status' => 'invalid', 'message' => 'Wrong email or password']);
});

it('requires a bearer token for protected endpoints and signs the token out', function () {
    $this->getJson('/api/v1/users/'.$this->user->id)->assertUnauthorized();

    $headers = apiBearer($this->user);
    $this->postJson('/api/v1/auth/signout', [], $headers)
        ->assertOk()
        ->assertExactJson(['status' => 'success']);

    $this->getJson('/api/v1/users/'.$this->user->id, $headers)->assertUnauthorized();
});

it('returns the current users profile and aggregate counts', function () {
    Review::create(['film_id' => $this->film->id, 'user_id' => $this->user->id, 'message' => 'Отзыв пользователя', 'is_approved' => true]);
    Rating::create(['film_id' => $this->film->id, 'user_id' => $this->user->id, 'ball' => 5]);

    $this->getJson('/api/v1/users/'.$this->user->id, apiBearer($this->user))
        ->assertOk()
        ->assertJsonPath('id', $this->user->id)
        ->assertJsonPath('gender.name', 'Мужской')
        ->assertJsonPath('reviewCount', 1)
        ->assertJsonPath('ratingCount', 1);
});

it('updates the current users profile', function () {
    $this->putJson('/api/v1/users/'.$this->user->id, [
        'fio' => 'Обновлённое Имя',
        'email' => 'updated@example.test',
        'birthday' => '2002-04-05',
        'gender_id' => $this->gender->id,
    ], apiBearer($this->user))
        ->assertOk()
        ->assertExactJson(['status' => 'success']);

    expect($this->user->fresh()->fio)->toBe('Обновлённое Имя');
    expect($this->user->fresh()->email)->toBe('updated@example.test');
});

it('deletes its own account and rejects access to another users profile', function () {
    $otherUser = User::create([
        'fio' => 'Другой Пользователь',
        'birthday' => '1998-02-03',
        'gender_id' => $this->gender->id,
        'email' => 'another@example.test',
        'password' => 'another-password',
    ]);

    $headers = apiBearer($this->user);
    $this->getJson('/api/v1/users/'.$otherUser->id, $headers)->assertNotFound();
    $this->deleteJson('/api/v1/users/'.$this->user->id, $headers)->assertNoContent();
    $this->assertSoftDeleted('users', ['id' => $this->user->id]);
});

it('creates lists and deletes only the authenticated users reviews', function () {
    $headers = apiBearer($this->user);

    $create = $this->postJson('/api/v1/users/'.$this->user->id.'/reviews', [
        'film_id' => $this->film->id,
        'message' => 'Отличный тестовый фильм',
    ], $headers)
        ->assertCreated()
        ->assertJsonPath('film.id', $this->film->id)
        ->assertJsonPath('message', 'Отличный тестовый фильм')
        ->assertJsonPath('is_approved', false);

    $reviewId = $create->json('id');
    $this->getJson('/api/v1/users/'.$this->user->id.'/reviews', $headers)
        ->assertOk()
        ->assertJsonPath('reviews.0.film.name', 'Тестовый фильм')
        ->assertJsonPath('reviews.0.is_approved', false);

    $this->deleteJson('/api/v1/users/'.$this->user->id.'/reviews/'.$reviewId, $headers)->assertNoContent();
    $this->assertSoftDeleted('reviews', ['id' => $reviewId]);
    $this->getJson('/api/v1/users/99999/reviews', $headers)->assertNotFound()->assertExactJson(['message' => 'User not found']);
});

it('requires the authenticated user to own the nested review endpoint', function () {
    $otherUser = User::create([
        'fio' => 'Другой Пользователь',
        'birthday' => '1998-02-03',
        'gender_id' => $this->gender->id,
        'email' => 'nested-other@example.test',
        'password' => 'another-password',
    ]);

    $this->postJson('/api/v1/users/'.$otherUser->id.'/reviews', [
        'film_id' => $this->film->id,
        'message' => 'Не мой отзыв',
    ], apiBearer($this->user))->assertNotFound()->assertExactJson(['message' => 'User not found']);
});

it('creates lists and deletes ratings and reports a duplicate score', function () {
    $headers = apiBearer($this->user);
    $path = '/api/v1/users/'.$this->user->id.'/ratings';

    $created = $this->postJson($path, ['film_id' => $this->film->id, 'ball' => 5], $headers)
        ->assertCreated()
        ->assertJsonPath('film.name', 'Тестовый фильм')
        ->assertJsonPath('score', 5);

    $ratingId = $created->json('id');
    $this->postJson($path, ['film_id' => $this->film->id, 'ball' => 4], $headers)
        ->assertUnauthorized()
        ->assertExactJson(['status' => 'invalid', 'message' => 'Score exist']);

    $this->getJson($path, $headers)
        ->assertOk()
        ->assertJsonPath('ratings.0.score', 5)
        ->assertJsonPath('ratings.0.film.id', $this->film->id);

    $this->deleteJson($path.'/'.$ratingId, $headers)->assertNoContent();
    $this->assertDatabaseMissing('ratings', ['id' => $ratingId]);
});

it('rejects an out of range score and deleting another users rating', function () {
    $otherUser = User::create([
        'fio' => 'Другой Пользователь',
        'birthday' => '1998-02-03',
        'gender_id' => $this->gender->id,
        'email' => 'score-other@example.test',
        'password' => 'another-password',
    ]);
    $rating = Rating::create(['film_id' => $this->film->id, 'user_id' => $otherUser->id, 'ball' => 4]);
    $headers = apiBearer($this->user);

    $this->postJson('/api/v1/users/'.$this->user->id.'/ratings', ['film_id' => $this->film->id, 'ball' => 6], $headers)
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['ball']);

    $this->deleteJson('/api/v1/users/'.$otherUser->id.'/ratings/'.$rating->id, $headers)->assertNotFound();
});
