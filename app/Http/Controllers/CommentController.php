<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    // Добавление комментария к автомобилю
    public function store(Request $request, Car $car): RedirectResponse
    {
        $request->validate([
            'content' => ['required', 'string', 'max:1000'],
        ]);

        $car->comments()->create([
            'user_id' => Auth::id(),
            'content' => $request->content,
        ]);

        return redirect()->back()->with('status', 'Комментарий успешно добавлен!');
    }

    // Удаление комментария
    public function destroy(Comment $comment): RedirectResponse
    {
        Gate::authorize('delete-comment', $comment);

        $comment->delete();

        return redirect()->back()->with('status', 'Комментарий удалён.');
    }
}