<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DisplayDBTestController extends Controller
{
    //
    public function index($title)
    {

        $selectedTitle = urldecode(str_replace('+', ' ', $title));
        $questions = DB::table("topics")
            ->join('questions', 'topic_id', '=', "topics.id")
            ->select("topics.title", "questions.*")
            ->where("title", "=", $selectedTitle)
            ->orderBy("type")
            ->orderBy("questions.number_question", "asc")
            ->get()
            ->map(fn($question) => (array) $question);
        //dd($questions);
        return view("displaying_dbtest", ["questions" => $questions]);
    }
}
