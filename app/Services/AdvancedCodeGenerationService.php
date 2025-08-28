<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class AdvancedCodeGenerationService
{
    protected $client;
    protected $supportedFrameworks = [
        'frontend' => ['react', 'vue', 'angular', 'svelte'],
        'backend' => ['node', 'flask', 'django', 'express', 'fastapi'],
        'styling' => ['tailwind', 'bootstrap', 'materialui', 'chakra', 'custom'],
        'database' => ['postgresql', 'mongodb', 'mysql', 'sqlite']
    ];

    public function __construct()
    {
        $this->client = new Client();
    }

    public function generateCompleteApplication($requirements, $preferences = [])
    {
        try {
            // Step 1: Parse and analyze requirements
            $analysis = $this->analyzeRequirements($requirements);
            
            // Step 2: Determine optimal tech stack
            $techStack = $this->determineTechStack($analysis, $preferences);
            
            // Step 3: Generate database schema
            $databaseSchema = $this->generateDatabaseSchema($analysis, $techStack['database']);
            
            // Step 4: Generate backend code
            $backendCode = $this->generateBackendCode($analysis, $techStack['backend'], $databaseSchema);
            
            // Step 5: Generate frontend code
            $frontendCode = $this->generateFrontendCode($analysis, $techStack['frontend'], $backendCode['api_spec']);
            
            // Step 6: Generate infrastructure configuration
            $infrastructure = $this->generateInfrastructure($techStack, $backendCode, $frontendCode);
            
            // Step 7: Apply optimizations
            $optimizedCode = $this->optimizeCode($backendCode, $frontendCode, $infrastructure);
            
            return [
                'tech_stack' => $techStack,
                'database_schema' => $databaseSchema,
                'backend_code' => $optimizedCode['backend'],
                'frontend_code' => $optimizedCode['frontend'],
                'infrastructure' => $optimizedCode['infrastructure'],
                'deployment_config' => $this->generateDeploymentConfig($techStack)
            ];

        } catch (\Exception $e) {
            Log::error('Advanced code generation error: ' . $e->getMessage());
            throw new \Exception('Application generation failed: ' . $e->getMessage());
        }
    }

    protected function analyzeRequirements($requirements)
    {
        $response = $this->client->post('https://api.openai.com/v1/chat/completions', [
            'headers' => [
                'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
            ],
            'json' => [
                'model' => 'gpt-4',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => "You are a senior software architect. Analyze these application requirements and extract:
                        1. Core features and functionality
                        2. Data models and relationships
                        3. User roles and permissions
                        4. API endpoints needed
                        5. UI components required
                        6. Performance considerations
                        7. Security requirements
                        8. Scalability needs
                        
                        Return as JSON with detailed analysis."
                    ],
                    [
                        'role' => 'user',
                        'content' => $requirements
                    ]
                ],
                'max_tokens' => 3000,
                'temperature' => 0.3
            ]
        ]);

        $result = json_decode($response->getBody()->getContents(), true);
        return json_decode($result['choices'][0]['message']['content'], true);
    }

    protected function determineTechStack($analysis, $preferences)
    {
        // AI-powered tech stack recommendation
        $prompt = "Based on these requirements: " . json_encode($analysis) . 
                 " and these preferences: " . json_encode($preferences) . 
                 " Recommend the optimal tech stack including frontend, backend, database, and styling framework.";

        $response = $this->client->post('https://api.openai.com/v1/chat/completions', [
            'headers' => [
                'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
            ],
            'json' => [
                'model' => 'gpt-4',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => "You are a tech stack recommendation engine. Recommend the best technologies based on requirements."
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'max_tokens' => 1000,
                'temperature' => 0.2
            ]
        ]);

        $result = json_decode($response->getBody()->getContents(), true);
        $recommendation = json_decode($result['choices'][0]['message']['content'], true);
        
        // Apply user preferences if provided
        return $this->applyPreferences($recommendation, $preferences);
    }

    protected function generateDatabaseSchema($analysis, $databaseType)
    {
        $prompt = "Create a complete database schema for " . $databaseType . " based on these requirements: " . 
                 json_encode($analysis) . " Include tables, relationships, indexes, and constraints.";

        $response = $this->client->post('https://api.openai.com/v1/chat/completions', [
            'headers' => [
                'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
            ],
            'json' => [
                'model' => 'gpt-4',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => "You are a database architect. Create optimized database schemas."
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'max_tokens' => 2000,
                'temperature' => 0.3
            ]
        ]);

        $result = json_decode($response->getBody()->getContents(), true);
        return json_decode($result['choices'][0]['message']['content'], true);
    }

    protected function generateBackendCode($analysis, $backendFramework, $databaseSchema)
    {
        $prompt = "Generate complete backend code using " . $backendFramework . " with these requirements: " . 
                 json_encode($analysis) . " and this database schema: " . json_encode($databaseSchema) . 
                 " Include models, controllers, routes, middleware, and authentication.";

        $response = $this->client->post('https://api.openai.com/v1/chat/completions', [
            'headers' => [
                'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
            ],
            'json' => [
                'model' => 'gpt-4',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => "You are a backend developer. Generate production-ready backend code."
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'max_tokens' => 4000,
                'temperature' => 0.2
            ]
        ]);

        $result = json_decode($response->getBody()->getContents(), true);
        $code = json_decode($result['choices'][0]['message']['content'], true);
        
        // Add both REST and GraphQL APIs
        $code['rest_api'] = $this->generateRestApi($analysis, $databaseSchema);
        $code['graphql_api'] = $this->generateGraphQLApi($analysis, $databaseSchema);
        
        return $code;
    }

    protected function generateFrontendCode($analysis, $frontendFramework, $apiSpec)
    {
        $prompt = "Generate complete frontend code using " . $frontendFramework . " with these requirements: " . 
                 json_encode($analysis) . " and this API specification: " . json_encode($apiSpec) . 
                 " Include components, routing, state management, and API integration.";

        $response = $this->client->post('https://api.openai.com/v1/chat/completions', [
            'headers' => [
                'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
            ],
            'json' => [
                'model' => 'gpt-4',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => "You are a frontend developer. Generate production-ready frontend code."
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'max_tokens' => 4000,
                'temperature' => 0.2
            ]
        ]);

        $result = json_decode($response->getBody()->getContents(), true);
        $code = json_decode($result['choices'][0]['message']['content'], true);
        
        // Add component library
        $code['component_library'] = $this->generateComponentLibrary($analysis, $frontendFramework);
        
        return $code;
    }

    protected function generateRestApi($analysis, $databaseSchema)
    {
        $prompt = "Generate REST API endpoints for these requirements: " . json_encode($analysis) . 
                 " and this database schema: " . json_encode($databaseSchema);

        $response = $this->client->post('https://api.openai.com/v1/chat/completions', [
            'headers' => [
                'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
            ],
            'json' => [
                'model' => 'gpt-4',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => "You are an API designer. Create comprehensive REST APIs."
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'max_tokens' => 2000,
                'temperature' => 0.2
            ]
        ]);

        $result = json_decode($response->getBody()->getContents(), true);
        return json_decode($result['choices'][0]['message']['content'], true);
    }

    protected function generateGraphQLApi($analysis, $databaseSchema)
    {
        $prompt = "Generate GraphQL schema and resolvers for these requirements: " . json_encode($analysis) . 
                 " and this database schema: " . json_encode($databaseSchema);

        $response = $this->client->post('https://api.openai.com/v1/chat/completions', [
            'headers' => [
                'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
            ],
            'json' => [
                'model' => 'gpt-4',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => "You are a GraphQL expert. Create comprehensive GraphQL schemas and resolvers."
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'max_tokens' => 2000,
                'temperature' => 0.2
            ]
        ]);

        $result = json_decode($response->getBody()->getContents(), true);
        return json_decode($result['choices'][0]['message']['content'], true);
    }

    protected function generateComponentLibrary($analysis, $frontendFramework)
    {
        $prompt = "Generate a reusable component library for " . $frontendFramework . " with these requirements: " . 
                 json_encode($analysis) . " Include common UI components with props and styling.";

        $response = $this->client->post('https://api.openai.com/v1/chat/completions', [
            'headers' => [
                'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
            ],
            'json' => [
                'model' => 'gpt-4',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => "You are a UI/UX engineer. Create reusable component libraries."
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'max_tokens' => 3000,
                'temperature' => 0.2
            ]
        ]);

        $result = json_decode($response->getBody()->getContents(), true);
        return json_decode($result['choices'][0]['message']['content'], true);
    }

    protected function optimizeCode($backendCode, $frontendCode, $infrastructure)
    {
        $optimizationService = new CodeOptimizationService();
        
        return [
            'backend' => $optimizationService->optimizeBackend($backendCode),
            'frontend' => $optimizationService->optimizeFrontend($frontendCode),
            'infrastructure' => $optimizationService->optimizeInfrastructure($infrastructure)
        ];
    }
}