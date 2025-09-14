<?php
namespace App\Services;

use OpenAI;

class OpenAIService
{
    public function parseActor(string $prompt): array
    {
        $client = OpenAI::client(config('services.openai.key'));

        $response = $client->chat()->create([
            'model' => 'gpt-4',
            'messages' => [[
                'role' => 'user',
                'content' =>
                    "Extract first_name, last_name, address, height, weight,"
                  . " gender, age from this description. "
                  . "Return JSON with exactly those keys.\n\n".$prompt,
            ]],
        ]);

        $json = json_decode(
            $response->choices[0]->message->content,
            true
        );

        return $json ?: [];
    }
}