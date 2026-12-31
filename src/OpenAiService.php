<?php

namespace App;

use OpenAI;

class OpenAiService
{
     protected $client;

     public function __construct()
     {
          $this->client = OpenAI::client($_ENV['OPENAI_API_KEY']);
     }
    public function getResponse(string $question): string
    {
      
     $result = $this->client->chat()->create([
          'model' => 'gpt-3.5-turbo',
          'messages' => [
               ['role' => 'system', 'content' => <<<E0T
                    Eres un asistente especializado exclusivamente en PHP.
                    - Si te preguntan algo que no esté relacionado con PHP, responde "No puedo ayudarte con eso".
                    - Si te preguntan algo relacionado a PHP, responde de forma breve y concisa. Sin rodeos.
                    E0T
               ],
               ['role' => 'user', 'content' => $question],
          ],
     ]);

     return $result['choices'][0]['message']['content'];

    }
}