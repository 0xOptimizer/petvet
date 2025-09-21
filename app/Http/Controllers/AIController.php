<?php

namespace App\Http\Controllers;

use App\Services\OpenAIService;

use Illuminate\Http\Request;
use Carbon\Carbon;

class AIController extends Controller
{
    protected $openAIService;

    public function __construct(OpenAIService $openAIService)
    {
        $this->openAIService = $openAIService;
    }

    public function getChatResponse(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $salesData = $request->input('sales_data');

        $formattedData = "";
        foreach ($salesData as $category => $amount) {
            $formattedData .= "{$category}: {$amount}\n";
        }

        $messages = [
            ['role' => 'system', 'content' => 'You are a really good data analyzer for Manalo Group of Companies, specializing in sales performance and metrics. You must provide a creative solution, suggestions, or improvements in one paragraph regarding the following data:'],
            ['role' => 'user', 'content' => "Sales data from {$startDate} to {$endDate}:\n{$formattedData}\n\nAll sales are in PHP. For more context:\nSDN stands for Superdog Nutrition and is the primary company's product that they sell to Distributors and Dealers. MK9BU stands for Manalo K9 Business Unit and is the branch that is handling dog training. IAGD are the online registrations for pets and their pedigree. IAGD has certificates as well that customers can request a physical hard copy of."],
        ];

        $response = $this->openAIService->getResponse($messages);
        return response()->json($response);
    }
}