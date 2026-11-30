<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Jobs\ProcessImageExtraction;

class TextExtractionController extends Controller
{
    public function processImage(Request $request)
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

            ProcessImageExtraction::dispatch($path)
                ->delay(now()->addSeconds($index * 15));
        }

        /* return response()->json([
            'success' => true,
            'message' => 'Images uploaded and queued for processing.',
            'count' => count($images),
        ]);*/
        return redirect()->route('results.index')->with('success', 'Снимките се обработват и резултатите се появяват тук!');
    }

    public function upload(Request $request)
    {


        return redirect()->route('results.index')->with('success', 'Снимките се обработват и резултатите се появяват тук!');
    }
}
