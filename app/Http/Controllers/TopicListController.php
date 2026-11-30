<?php

namespace App\Http\Controllers;

use App\Models\TopicList;
use App\Models\Topic;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class TopicListController extends Controller
{
    //
    public function index()
    {
        $topics = TopicList::all()->sortBy('id');
        return view('topic_list', ["topics" => $topics]);
    }

    public function topic_display()
    {
        $topics = Topic::all()->sortBy('id');
        // dd($topics);
        return view('topic_display', [
            "topics" => $topics
        ]);
    }
    public function index_for_update_page()
    {
        $topics = TopicList::all()->sortBy('id');
        return view('topics_update', ["topics" => $topics]);
    }
    public function update(Request $request)
    {
        $validated = $request->validate([
            'topic' => ['required', 'integer', 'exists:topics,id'],
            'number_questions' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'max:5120'], // до 5 MB
            'text_file' => ['nullable', 'file', 'mimes:docx', 'max:10240'], // до 10 MB
        ]);

        $topic = Topic::findOrFail($validated['topic']);

        $data = [
            'number_questions' => $validated['number_questions'],
            'description' => $validated['description'] ?? null,
        ];

        // Обновяваме изображението само ако е качен нов файл
        if ($request->hasFile('image')) {
            if ($topic->image && Storage::disk('public')->exists($topic->image)) {
                Storage::disk('public')->delete($topic->image);
            }
            $imageName = time() . '_img_' . $request->file('image')->getClientOriginalName();
            $imagePath = $request->file('image')->storeAs('uploads/images', $imageName, 'public');
            $data['image'] =  '/storage/' . $imagePath;
        }

        // Обновяваме .docx файла само ако е качен нов файл
        if ($request->hasFile('text_file')) {
            if ($topic->text_file && Storage::disk('public')->exists($topic->text_file)) {
                Storage::disk('public')->delete($topic->text_file);
            }

            $data['text_file'] = $request->file('text_file')->store('topics/files', 'public');
        }

        $topic->update($data);

        return redirect()->back()->with('success', 'Темата беше обновена успешно.');
    }
}
