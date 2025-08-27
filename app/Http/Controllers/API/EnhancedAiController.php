<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\NaturalLanguageProcessor;
use App\Services\EnhancedCodeEngine;
use App\Services\ConversationManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EnhancedAiController extends Controller
{
    protected $nlpProcessor;
    protected $codeEngine;
    protected $conversationManager;

    public function __construct(
        NaturalLanguageProcessor $nlpProcessor,
        EnhancedCodeEngine $codeEngine,
        ConversationManager $conversationManager
    ) {
        $this->nlpProcessor = $nlpProcessor;
        $this->codeEngine = $codeEngine;
        $this->conversationManager = $conversationManager;
    }

    public function processAppDescription(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'description' => 'required|string|min:10',
            'project_type' => 'required|in:web_app,mobile_app,website,game,ebook'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        try {
            // Process with advanced NLP
            $nlpResult = $this->nlpProcessor->parseAppDescription(
                $request->description,
                $this->conversationManager->getContextHistory()
            );

            // Update conversation context
            $this->conversationManager->updateContext($nlpResult);

            return response()->json([
                'success' => true,
                'clarified_requirements' => $nlpResult['analysis']['clarified_requirements'],
                'technical_specifications' => $nlpResult['technical_specifications'],
                'complete_requirements' => $nlpResult['complete_requirements'],
                'conversation_context' => $nlpResult['conversation_context']
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'NLP processing failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function generateOptimizedApplication(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'requirements' => 'required|array',
            'project_type' => 'required|in:web_app,mobile_app,website,game,ebook'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        try {
            // This would create a project and start the enhanced generation process
            $project = $this->codeEngine->createProjectFromRequirements(
                $request->requirements,
                $request->project_type,
                $request->user()
            );

            return response()->json([
                'success' => true,
                'project_id' => $project->id,
                'message' => 'Optimized application generation started'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Application generation failed: ' . $e->getMessage()
            ], 500);
        }
    }
}