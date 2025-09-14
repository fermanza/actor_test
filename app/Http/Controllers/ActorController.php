<?php

namespace App\Http\Controllers;

use App\Models\Actor;
use App\Services\OpenAIService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class ActorController extends Controller
{

    public function index(): View
    {
        return view('actors-app');
    }

    public function store(Request $request, OpenAIService $ai): RedirectResponse
    {
        $this->persistActor($request, $ai);
        return redirect()->route('actors.index');
    }

    public function storeApi(Request $request, OpenAIService $ai): JsonResponse
    {
        try {
            $this->persistActor($request, $ai);

            return response()->json(['status' => 'ok'], 201);
        }

        catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }

        catch (QueryException $e) {
            return response()->json([
                'errors' => [
                    'email' => ['The email has already been taken.']
                ]
            ], 422);
        }

        catch (Throwable $e) {
            report($e);
            return response()->json([
                'message' => 'Server Error',
            ], 500);
        }
    }

    public function jsonIndex(): JsonResponse
    {
        $actors = Actor::select('id','email','first_name','address','gender','height')
                       ->latest()
                       ->get();

        return response()->json(['actors' => $actors]);
    }

    private function persistActor(Request $request, OpenAIService $ai): void
    {
        $data = $request->validate([
            'email'       => 'required|email|unique:actors,email',
            'description' => 'required|unique:actors,description',
        ]);

        $extracted = $ai->parseActor($data['description']);

        if (
            empty($extracted['first_name']) ||
            empty($extracted['last_name'])  ||
            empty($extracted['address'])
        ) {
            throw ValidationException::withMessages([
                'description' =>
                   'Please add first name, last name, and address to your description.',
            ]);
        }

        Actor::create([
            'email'      => $data['email'],
            'first_name' => $extracted['first_name'],
            'last_name'  => $extracted['last_name'],
            'address'    => $extracted['address'],
            'gender'     => $extracted['gender'] ?? null,
            'height'     => $extracted['height'] ?? null,
            'weight'     => $extracted['weight'] ?? null,
            'age'        => $extracted['age']    ?? null,
        ]);
    }
}