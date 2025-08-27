<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class AdvancedAiService
{
    protected $client;
    protected $providers;

    public function __construct()
    {
        $this->client = new Client();
        $this->providers = [
            'openai' => [
                'url' => 'https://api.openai.com/v1/chat/completions',
                'key' => env('OPENAI_API_KEY'),
            ],
            'openrouter' => [
                'url' => 'https://openrouter.ai/api/v1/chat/completions',
                'key' => env('OPENROUTER_API_KEY'),
            ]
        ];
    }

    public function clarifyAndExpandPrompt($userPrompt, $projectType)
    {
        try {
            $clarificationPrompt = $this->buildClarificationPrompt($userPrompt, $projectType);
            
            $response = $this->client->post($this->providers['openrouter']['url'], [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->providers['openrouter']['key'],
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'model' => 'gpt-4',
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => $this->getClarificationSystemPrompt($projectType)
                        ],
                        [
                            'role' => 'user',
                            'content' => $userPrompt
                        ]
                    ],
                    'max_tokens' => 1000,
                    'temperature' => 0.7
                ],
                'timeout' => 30
            ]);

            $result = json_decode($response->getBody()->getContents(), true);
            $clarifiedPrompt = $result['choices'][0]['message']['content'];
            
            return [
                'clarified_prompt' => $clarifiedPrompt,
                'questions' => $this->extractClarificationQuestions($clarifiedPrompt),
                'complete_prompt' => $this->buildCompletePrompt($clarifiedPrompt, $projectType)
            ];

        } catch (\Exception $e) {
            Log::error('AI Clarification Error: ' . $e->getMessage());
            // Fallback to original prompt
            return [
                'clarified_prompt' => $userPrompt,
                'questions' => [],
                'complete_prompt' => $this->buildCompletePrompt($userPrompt, $projectType)
            ];
        }
    }

    protected function getClarificationSystemPrompt($projectType)
    {
        return "You are an expert product manager and business analyst. Analyze the user's app description and:
        1. Identify ambiguous requirements
        2. Suggest improvements and clarifications
        3. Ask relevant questions to gather missing information
        4. Expand on the idea to make it more comprehensive
        5. Consider user experience, scalability, and best practices
        6. Format response with clear sections: Summary, Clarifications Needed, Enhanced Description";
    }

    protected function extractClarificationQuestions($clarifiedText)
    {
        // Extract questions from the clarified text
        preg_all('/\?(.*?)\?/s', $clarifiedText, $matches);
        return $matches[1] ?? [];
    }

    protected function buildCompletePrompt($clarifiedPrompt, $projectType)
    {
        $templates = [
            'web_app' => "Create a complete, production-ready React web application with the following requirements:\n\n{$clarifiedPrompt}\n\nInclude: 
            - Modern React with hooks and functional components
            - Responsive design with Tailwind CSS
            - User authentication system
            - Database integration endpoints
            - RESTful API structure
            - Error handling and validation
            - Security best practices
            - ChaCha20 encryption for sensitive data",
            
            'mobile_app' => "Create a complete React Native mobile application with:\n\n{$clarifiedPrompt}\n\nInclude:
            - iOS and Android compatibility
            - Responsive mobile UI
            - Native modules integration
            - User authentication
            - Offline capability
            - Push notification setup
            - Security encryption",
            
            'website' => "Create a professional website with:\n\n{$clarifiedPrompt}\n\nInclude:
            - Responsive HTML5/CSS3/JavaScript
            - Modern design patterns
            - SEO optimization
            - Contact forms
            - Analytics integration
            - Fast loading optimization",
            
            'game' => "Create an interactive web game with:\n\n{$clarifiedPrompt}\n\nInclude:
            - HTML5 Canvas or WebGL
            - Game mechanics implementation
            - Score system
            - Responsive controls
            - Mobile compatibility"
        ];

        return $templates[$projectType] ?? $templates['web_app'];
    }

    public function generateCompleteApplication($completePrompt, $projectType)
    {
        try {
            $response = $this->client->post($this->providers['openrouter']['url'], [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->providers['openrouter']['key'],
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'model' => 'anthropic/claude-2',
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => $this->getCodeGenerationSystemPrompt($projectType)
                        ],
                        [
                            'role' => 'user',
                            'content' => $completePrompt
                        ]
                    ],
                    'max_tokens' => 8000,
                    'temperature' => 0.3
                ],
                'timeout' => 120
            ]);

            $result = json_decode($response->getBody()->getContents(), true);
            return $this->parseGeneratedCode($result['choices'][0]['message']['content'], $projectType);

        } catch (\Exception $e) {
            Log::error('Code Generation Error: ' . $e->getMessage());
            throw new \Exception('Application generation failed: ' . $e->getMessage());
        }
    }

    protected function getCodeGenerationSystemPrompt($projectType)
    {
        return "You are an expert full-stack developer. Generate complete, working, production-ready code with:
        - Complete file structure with all necessary files
        - Modern frameworks and best practices
        - Built-in user authentication system
        - Database integration endpoints
        - RESTful API architecture
        - ChaCha20 encryption for all sensitive data
        - Responsive design for all devices
        - Security headers and best practices
        - Environment configuration
        - Deployment-ready configuration
        - Return valid JSON with complete code structure";
    }
}