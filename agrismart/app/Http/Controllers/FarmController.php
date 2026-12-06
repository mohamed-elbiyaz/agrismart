<?php

namespace App\Http\Controllers;
use App\Models\FarmSale;
use Illuminate\Http\Request;
use App\Models\FarmEvent;

class FarmController extends Controller
{
     // أضف هذا السطر في الأعلى

public function index()
{
    $user = auth()->user();
    $events = $user->farmEvents()->orderBy('event_date', 'desc')->get();
    $sales = $user->farmSales()->orderBy('sale_date', 'desc')->get();
    
    // حساب المجموع
    $totalCosts = $events->sum('cost');
    $totalIncome = $sales->sum('amount');
    $netProfit = $totalIncome - $totalCosts;

    return view('dashboard', compact('events', 'sales', 'totalCosts', 'totalIncome', 'netProfit'));
}

public function storeSale(Request $request)
{
    $request->validate([
        'product' => 'required',
        'amount' => 'required|numeric',
        'sale_date' => 'required|date',
    ]);

    auth()->user()->farmSales()->create($request->all());

    return back()->with('success', 'تم تسجيل عملية البيع!');
}

    public function storeEvent(Request $request)
    {
        $request->validate([
            'type' => 'required',
            'cost' => 'required|numeric',
            'event_date' => 'required|date',
        ]);

        auth()->user()->farmEvents()->create($request->all());

        return back()->with('success', 'تم تسجيل العملية بنجاح!');
    }
}