<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Result;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function show($id)
    {
        $quiz = Quiz::with('questions.options')->findOrFail($id);
        return response()->json($quiz);
    }

    public function submit(Request $request, $id)
    {
        $quiz = Quiz::with('questions.options')->findOrFail($id);
        $answers = $request->input('answers', []);
        $score = 0;

        foreach ($quiz->questions as $question) {
            $correctOption = $question->options->where('is_correct', true)->first();
            if (isset($answers[$question->id]) && $answers[$question->id] == $correctOption->id) {
                $score++;
            }
        }

        Result::create([
            'quiz_id' => $quiz->id,
            'score' => $score,
        ]);

        return response()->json([
            'score' => $score,
            'total' => $quiz->questions->count(),
        ]);
    }
}