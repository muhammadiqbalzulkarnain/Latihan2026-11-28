<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QuestionController extends Controller
{
    static public function notFound()
    {
        return response([
            'message' => 'Form not found'
        ], 404);
    }

    // Question (Add A Question)
    public function addQuestion(Request $request, string $slug)
    {
        $form = Form::where('slug', $slug)->first();

        if (!$form) {
            return self::notFound();
        }

        if ($form->creator_id !== $request->user()?->id) {
            return response([
                'message' => 'Forbidden access'
            ], 403);
        }

        $types = ['shortAnswer', 'paragraph', 'date', 'multipleChoice', 'dropdown', 'checkboxes'];
        $needChoices = ['multipleChoice', 'dropdown', 'checkboxes'];

        $validated = $request->validate([
            'name' => 'required',
            'choice_type' => 'required',
            [Rule::in($types)],
            'choices' => [$needChoices ? 'required' : 'nullable', 'array'],
            'choices.*' => 'required|string'
        ]);

        $question = Question::create([
            'name' => $validated['name'],
            'choice_type' => $validated['choice_type'],
            'is_required' => $request->boolean('is_required'),
            'choices' => isset($validated['choices']) ? implode(',', $validated['choices']) : null,
            'form_id' => $form->id
        ]);

        if ($question) {
            return response([
                'message' => 'Add question success',
                'question' => $question
            ], 200);
        }
    }

    // Form (Remove A Question)
    public function removeQuestion(Request $request, string $slug, string $questionId)
    {
        $form = Form::where('slug', $slug)->first();

        if (!$form) {
            return self::notFound();
        }

        if ($form->creator_id !== $request->user()?->id) {
            return response([
                'message' => 'Forbidden access'
            ], 403);
        }

        $question = Question::where('id', $questionId)
            ->where('form_id', $form->id)
            ->first();

        if (!$question) {
            return response([
                'message' => 'Question not found'
            ], 404);
        }

        $question->delete();

        return response([
            'message' => 'Remove question success'
        ], 200);
    }
}
