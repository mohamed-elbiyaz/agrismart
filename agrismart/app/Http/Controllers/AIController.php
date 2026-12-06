<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AIController extends Controller
{
    public function index()
    {
        return view('ai-advisor');
    }

 public function ask(Request $request)
{
    $user = auth()->user();

    $totalCosts = $user->farmEvents()->sum('cost');
    $totalIncome = $user->farmSales()->sum('amount');

    // $prompt = "أنت مستشار فلاحي مغربي ذكي. الفلاح صرف {$totalCosts} درهم ودخل {$totalIncome} درهم.
    // سؤاله: {$request->question}
    // جاوب بالدارجة المغربية.";
    $prompt = "انت مستشار فلاحي بارع , لديك قدرة عالية في فهم و توقع الأمور
    كما انك تعطي نصائح ذهبية حكيمة دون كثرة الكلام و جاوبك دقيق دون زيادة
    السؤال هو {$request->question}
    و الذخل او الربح الكلي هو {$totalIncome} , و مجموع الصرف هو {$totalCosts}";

    try {

        $response = Http::withHeaders([
            'Authorization' => 'Bearer '.env('OPENAI_API_KEY'),
            'Content-Type'  => 'application/json',
        ])->post(
            'https://integrate.api.nvidia.com/v1/chat/completions',
            [
                'model' => 'meta/llama-3.1-70b-instruct',

                'messages' => [
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],

                'temperature' => 0.7,
                'max_tokens' => 500
            ]
        );

        $data = $response->json();

        $aiAnswer =
            $data['choices'][0]['message']['content']
            ?? 'ماكانتش إجابة من الذكاء الاصطناعي';

    } catch(\Exception $e){
        $aiAnswer = $e->getMessage();
    }

    return response()->json([
        'answer'=>$aiAnswer
    ]);
}
}
