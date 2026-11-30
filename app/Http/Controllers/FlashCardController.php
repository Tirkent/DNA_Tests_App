<?php

namespace App\Http\Controllers;

use App\Models\FlashCard;
use App\Models\Topic;
use Illuminate\Http\Request;


class FlashCardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function add(Request $request)
    {
        $selectedTopicTitle = $request->input('topic');
        $topic = Topic::where('title', $selectedTopicTitle)->first();

        if (!$topic) {
            return "Темата не е намерена!";
        }
        $incomingFields = $request->validate([
            'term' => 'required|array',          // Очакваме масив от термини
            'term.*' => 'required|min:1|max:150', // Всеки термин в масива подлежи на проверка
            'description' => 'required|array',   // Очакваме масив от описания
            'description.*' => 'required|max:1000'
        ]);
        foreach ($request->term as $index => $termValue) {
            FlashCard::create([
                'topic_id'    => $topic->id,
                'term'        => $termValue,                              // Взимаме текущия термин
                'description' => $request->description[$index] ?? ''      // Взимаме описанието по същия индекс
            ]);
        }
        return redirect()->back()->with('success', 'Термините бяха добавени успешно!');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $flashCards = FlashCard::all()->sortBy('id');
        // dd($topics);
        return view('flashcards', ["flashCards" => $flashCards]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FlashCard $flashCard)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FlashCard $flashCard)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FlashCard $flashCard)
    {
        //
    }
}
