<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Gender;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class FilmFeedbackController extends Controller
{
    public function review(Request $request, Film $film)
    {
        $data = $request->validate([
            'fio' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:50'],
            'message' => ['required', 'string', 'min:3', 'max:2000'],
        ]);

        $user = $this->findOrCreateViewer($data['fio'], $data['email']);
        Review::create([
            'film_id' => $film->id,
            'user_id' => $user->id,
            'message' => $data['message'],
            'is_approved' => false,
        ]);

        return to_route('films.show', $film)->with('feedback_success', 'Спасибо! Отзыв отправлен и появится после проверки модератором.');
    }

    public function rating(Request $request, Film $film)
    {
        $data = $request->validate([
            'fio' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:50'],
            'ball' => ['required', 'integer', 'between:1,10'],
        ]);

        $user = $this->findOrCreateViewer($data['fio'], $data['email']);
        Rating::updateOrCreate(
            ['film_id' => $film->id, 'user_id' => $user->id],
            ['ball' => $data['ball']],
        );

        return to_route('films.show', $film)->with('feedback_success', 'Ваша оценка сохранена. Спасибо!');
    }

    private function findOrCreateViewer(string $fio, string $email): User
    {
        $user = User::withTrashed()->where('email', $email)->first();

        if ($user) {
            if ($user->trashed()) {
                $user->restore();
            }

            return $user;
        }

        $genderId = Gender::query()->value('id');
        abort_unless($genderId, 503, 'Справочник полов пока не заполнен.');

        return User::create([
            'fio' => $fio,
            'email' => $email,
            'gender_id' => $genderId,
            'password' => Hash::make(Str::random(48)),
        ]);
    }
}
