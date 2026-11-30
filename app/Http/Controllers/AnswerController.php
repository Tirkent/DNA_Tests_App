<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Jobs\ProcessAnswerExtraction;

class AnswerController extends Controller
{
    public function addingAnswer(Request $request)
    {
        $request->validate([
            'images' => [
                'required',
                'array',
                'min:1',
                'max:20',
            ],

            'images.*' => [
                'required',
                'image',
                'mimes:jpeg,jpg,png,webp',
                'max:10240',
            ],
        ]);
        $images = $request->file('images');

        foreach ($images as $index => $image) {
            $path = $image->store('test-images');

            ProcessAnswerExtraction::dispatch($path)
                ->delay(now()->addSeconds($index * 15));
        }
        return redirect()->route('all_results_answer')->with('success', 'Снимките се обработват и резултатите се появяват тук!');
    }
}
