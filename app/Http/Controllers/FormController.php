<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; 
use Illuminate\Support\Str; 

class FormController extends Controller
{
    // Метод для отображения страницы с формой
    public function showForm()
    {
        return view('form');
    }

    // Метод для обработки POST-запроса из формы
    public function submitForm(Request $request)
    {
        // 1. Серверная валидация
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        // 2. Создание уникального имени файла
        $fileName = 'form_data_' . time() . '_' . Str::random(10) . '.json';

        // 3. Сохранение данных в JSON-файл в папку storage/app/
        Storage::disk('local')->put($fileName, json_encode($validatedData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

        // 4. Редирект обратно на форму с сообщением об успехе
        return redirect()->route('form.show')->with('success', 'Ваше сообщение успешно отправлено!');
    }

    // Метод для отображения всех данных
    public function showData()
    {
        $files = Storage::disk('local')->files();
        $formData = [];

        foreach ($files as $file) {
            if (Str::startsWith($file, 'form_data_')) {
                $content = Storage::disk('local')->get($file);
                $formData[] = json_decode($content, true);
            }
        }

        // Передаем массив данных в view с именем 'data'
        return view('data', ['formData' => $formData]);
    }
}