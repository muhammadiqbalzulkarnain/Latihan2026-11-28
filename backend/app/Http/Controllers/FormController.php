<?php

namespace App\Http\Controllers;

use App\Models\Form;
use Illuminate\Http\Request;

class FormController extends Controller
{
    static public function notFound()
    {
        return response([
            'message' => 'Form not found'
        ], 404);
    }

    // Form (Create A Form)
    public function createForm(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:forms,slug|regex:/^[a-zA-Z0-9._-]+$/',
            'allowed_domains' => 'array'
        ]);

        $form = Form::create([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'allowed_domains' => $validated['allowed_domains'] ?? null,
            'description' => $request->input('description'),
            'limit_one_response' => $request->boolean('limit_one_response'),
            'creator_id' => $request->user()?->id
        ]);

        return response([
            'message' => 'Create form success',
            'form' => $form
        ], 200);
    }

    // Form (Get All Forms)
    public function getForm(Request $request)
    {
        $forms = Form::where('creator_id', $request->user()->id)->get();

        return response([
            'message' => 'Get all forms success',
            'forms' => $forms
        ], 200);
    }

    // Form (Detail Form)
    public function detailForm(string $slug)
    {
        $form = Form::with('questions')->where('slug', $slug)->first();

        if (!$form) {
            return self::notFound();
        }

        return response([
            'message' => 'Get form success',
            'form' => $form
        ], 200);
    }
}
