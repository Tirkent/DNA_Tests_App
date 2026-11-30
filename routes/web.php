<?php

use App\Http\Controllers\AnswerController;
use App\Http\Controllers\AnswerResultController;
use App\Http\Controllers\TextExtractionController;
use App\Http\Controllers\Usercontroller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TopicController;
use App\Http\Controllers\QuestionResultController;
use App\Http\Controllers\SavingTestQuestionsController;
use App\Http\Controllers\DisplayDBTestController;
use App\Http\Controllers\TopicListController;
use App\Http\Controllers\SavingTestAnswerController;
use App\Http\Controllers\DisplayUpdateListQuestionController;
use App\Http\Controllers\FlashCardController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\UpdateTestDBController;
use App\Http\Controllers\ContactsController;
use App\Http\Controllers\MlComparisonController;



Route::get('/', function () {
    return view('home');
});

Route::post('/register', [Usercontroller::class, 'register']);
Route::post('logout', [Usercontroller::class, 'logout']);
Route::post('/login', [Usercontroller::class, 'login']);
Route::post('/take_test', [TestController::class, 'submitTest'])->name('take.test');
Route::post('/update_user', [Usercontroller::class, 'edit']);
Route::post('/contact_submit', [ContactsController::class, 'submit']);
Route::get('/flashcards',  [FlashCardController::class, 'show']);
Route::get('/login', function () {
    return view('login');
});

Route::get('/registration', function () {
    return view('registration');
});
Route::get('/contacts', function () {
    return view('contacts');
})->name("contacts");
Route::get('/topics', function () {
    return view('topics');
});
Route::get('/tests', function () {
    return view('tests');
});

Route::get('/topic_display', [TopicListController::class, 'topic_display']);
Route::get('/user', [Usercontroller::class, 'show']);
Route::get('/displaying_dbtest/{topic}', [DisplayDBTestController::class, 'index']);
Route::get('/topic_list', [TopicListController::class, 'index']);

Route::middleware(['auth', 'admin'])->group(function () {
    Route::post('/topicsadd', [TopicController::class, 'topicsadd']);
    Route::get('/topics_update', [TopicListController::class, 'index_for_update_page']);
    Route::get('/models', [MlComparisonController::class, 'index']);
    Route::post('/update_tests/edit', [DisplayUpdateListQuestionController::class, 'edit'])->name('update_tests.edit');
    Route::get('/displaying_dbtest_update/{topic}', [UpdateTestDBController::class, 'index']);
    Route::post('/topicsadd', [TopicController::class, 'topicsadd']);
    Route::post('/test_extraction', [TextExtractionController::class, 'processImage']);
    Route::post('/saveQuestion', [SavingTestQuestionsController::class, 'addingTest']);
    Route::post('/saveAnswer', [SavingTestAnswerController::class, 'savingAnswer']);

    Route::get('/results', [QuestionResultController::class, 'index'])->name('results.index');
    //Route::get('/results/{filename}', [QuestionResultController::class, 'show'])->name('results.show');
    Route::get('/all_results_answer', [AnswerResultController::class, 'index'])->name('all_results_answer');
    Route::get('/all_results', [QuestionResultController::class, 'index'])->name('all_results');
    Route::get('/update_tests', [DisplayUpdateListQuestionController::class, 'list'])->name('update_tests.list');
    Route::post('/answer_extraction', [AnswerController::class, 'addingAnswer']);
    Route::get('/addflashcards', function () {
        return view('addflashcards');
    });
    Route::post('/flashcards_add', [FlashCardController::class, 'add']);
    Route::post('/topicsupdate', [TopicListController::class, 'update']);
});

// Route::get('/phpinfo', function () {
//     return phpinfo();
// });
