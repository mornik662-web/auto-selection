<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class CarController extends Controller
{
    private function rules(): array
    {
        return [
            'name'         => ['required', 'string', 'max:255'],
            'body_type'    => ['required', 'string', 'max:100'],
            'description'  => ['required', 'string'],
            'release_date' => ['required', 'date', 'before_or_equal:today'],
            'image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    private function saveImage($file): string
    {
        $path = 'cars/' . Str::uuid() . '.jpg';
        $encoded = Image::read($file)->cover(832, 624)->toJpeg(85);
        Storage::disk('public')->put($path, (string) $encoded);

        return $path;
    }

    public function index()
    {
        // Загрузка пользователя
        $cars = Car::with('user')->latest()->get();

        return view('cars.index', compact('cars'));
    }

    public function create()
    {
        return view('cars.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->saveImage($request->file('image'));
        }
        unset($data['image']);

        // Привязываем созданный автомобиль к текущему авторизованному пользователю
        $data['user_id'] = Auth::id();

        Car::create($data);

        return redirect()->route('cars.index')->with('status', 'Автомобиль добавлен');
    }

    public function show(Car $car)
    {
        // Подгружаем автора машины и комментарии вместе с их авторами
        $car->load(['user', 'comments.user']);

        return view('cars.show', compact('car'));
    }

    public function edit(Car $car)
    {
        // Проверка прав на уровне контроллера через Gate
        Gate::authorize('manage-car', $car);

        return view('cars.edit', compact('car'));
    }

    public function update(Request $request, Car $car)
    {
        // Проверка прав на уровне контроллера через Gate
        Gate::authorize('manage-car', $car);

        $data = $request->validate($this->rules());

        if ($request->hasFile('image')) {
            if ($car->image_path) {
                Storage::disk('public')->delete($car->image_path);
            }
            $data['image_path'] = $this->saveImage($request->file('image'));
        }
        unset($data['image']);

        $car->update($data);

        return redirect()->route('cars.show', $car)->with('status', 'Изменения сохранены');
    }

    public function destroy(Car $car)
    {
        // Проверка прав на уровне контроллера через Gate
        Gate::authorize('manage-car', $car);

        $car->delete();

        return redirect()->back()->with('status', 'Автомобиль перемещён в корзину (мягкое удаление)');
    }

    // Восстановление мягко удалённого авто (только для администратора)
    public function restore(int $id)
    {
        Gate::authorize('admin-only');

        $car = Car::onlyTrashed()->findOrFail($id);
        $car->restore();

        return redirect()->back()->with('status', 'Автомобиль «' . $car->name . '» успешно восстановлен!');
    }

    // Полное удаление из БД и удаление картинки с диска (только для администратора)
    public function forceDelete(int $id)
    {
        Gate::authorize('admin-only');

        $car = Car::onlyTrashed()->findOrFail($id);

        if ($car->image_path) {
            Storage::disk('public')->delete($car->image_path);
        }

        $car->forceDelete();

        return redirect()->back()->with('status', 'Автомобиль окончательно удалён из базы данных.');
    }

    // Лента активности: автомобили только тех пользователей, с кем текущий пользователь дружит
    public function feed()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Получаем список ID всех друзей
        $friendIds = $user->friends()->pluck('users.id');

        // Выбираем автомобили друзей
        $cars = Car::whereIn('user_id', $friendIds)
            ->with('user')
            ->latest()
            ->get();

        return view('feed', compact('cars'));
    }
}