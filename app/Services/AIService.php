<?php

namespace App\Services;

use OpenAI\Laravel\Facades\OpenAI;
use App\Models\Product;

class AIService
{
    public function generateProductDescription($productName)
    {
        if (!config('openai.api_key')) {
            return "Premium quality {$productName} designed for modern living.";
        }

        $result = OpenAI::chat()->create([
            'model' => 'gpt-3.5-turbo',
            'messages' => [
                ['role' => 'system', 'content' => 'You are a professional e-commerce copywriter.'],
                ['role' => 'user', 'content' => "Write a compelling product description for: {$productName}"],
            ],
        ]);

        return $result->choices[0]->message->content;
    }

    public function getRecommendations($productId)
    {
        // Simple logic for now: products in the same category
        $product = Product::find($productId);
        if (!$product) return collect();

        return Product::whereHas('categories', function($q) use ($product) {
            $q->whereIn('categories.id', $product->categories->pluck('id'));
        })
        ->where('id', '!=', $productId)
        ->limit(4)
        ->get();
    }

    public function semanticSearch($query)
    {
        // For a real semantic search, you'd use embeddings.
        // For now, we'll do a simple keyword search but could be enhanced with AI.
        return Product::where('name', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->get();
    }
}
