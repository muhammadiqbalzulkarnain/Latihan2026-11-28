<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ResponseController extends Controller
{
    static public function notFound()
    {
        return response([
            'message' => 'Form not found'
        ], 404);
    }

    // Response (Submit Response)
    public function submitResponse(Request $request, string $slug)
    {
        $form = Form::where('slug', $slug)->first();
        $validated = Validator::make($request->all(), [
            'answers' => 'required|array'
        ]);

        if ($validated->fails()) {
            return response([
                'message' => 'Invalid field',
                'errors' => $validated->errors()
            ], 422);
        }

        $domains = $form->allowed_domains ?? [];
        $domain = strtolower(explode('@', $request->user()->email)[1] ?? '');

        if ($domains && !in_array($domain, $domains, true)) {
            return response([
                'message' => 'Forbidden access'
            ], 403);
        }

        if ($form->limit_one_response) {
            $alreadySubmit = Response::where('form_id', $form->id)
                ->where('user_id', $request->user()->id)
                ->exists();
        }

        if ($alreadySubmit) {
            return response([
                'message' => 'You can not submit form twice'
            ], 422);
        }

        $response = Response::create([
            'form_id' => $form->id,
            'user_id' => $request->user()->id
        ]);

        foreach ($request->input('answer', []) as $item) {
            if (!isset($item['question_id'])) {
                continue;
            }

            $value = $item['value'] ?? null;

            $response->answers()->create([
                'question_id' => $item['question_id'],
                'value' => is_array($value) ? implode(',', $value) : $value
            ]);
        }

        return response([
            'message' => 'Submit response success'
        ], 200);
    }

    // Response (Get All Response) 
    public function getAll(Request $request, string $slug)
    {
        $form = Form::where('slug', $slug)->first();

        if (!$form) {
            return self::notFound();
        }

        if ($form->creator_id !== $request->user()->id) {
            return response([
                'message' => 'Forbidden access'
            ], 403);
        }

        $responses = Response::with([
            'user:id,name,email,email_verified_at',
            'answers.question'
        ])
            ->where('form_id', $form->id)
            ->get()
            ->map(fn($res) => [
                'date' => $res->created_at?->format('y-m-d H:i:s'),
                'user' => $res->user,
                'answers' => $res->answers->mapWithKeys(fn($answers) => [
                    ($answers->question?->name ?? $answers->question?->question ?? 'question_{$answers->question_id}')
                    => $answers->value,
                ]),
            ]);

        return response([
            'message' => 'Get responses success',
            'responses' => $responses
        ], 200);
    }
}
