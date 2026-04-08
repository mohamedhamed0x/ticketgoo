<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\PromoCode;
use Illuminate\Http\Request;

class PromoCodeController extends Controller
{
    public function index()
    {
        $promoCodes = PromoCode::with(['gameType', 'league', 'team'])->latest()->paginate(15);

        return view('dashboard.promo-codes.index', compact('promoCodes'));
    }

    public function create()
    {
        return view('dashboard.promo-codes.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        PromoCode::create($data);
        toast(__('Added successfully'), 'success');

        return redirect()->route('dashboard.promo-codes.index');
    }

    public function show(PromoCode $promoCode)
    {
        return view('dashboard.promo-codes.show', compact('promoCode'));
    }

    public function edit(PromoCode $promoCode)
    {
        return view('dashboard.promo-codes.edit', compact('promoCode'));
    }

    public function update(Request $request, PromoCode $promoCode)
    {
        $data = $this->validateData($request, $promoCode->id);
        $promoCode->update($data);
        toast(__('Edited successfully'), 'success');

        return redirect()->route('dashboard.promo-codes.index');
    }

    public function destroy(PromoCode $promoCode)
    {
        $promoCode->delete();
        toast(__('Deleted successfully'), 'success');

        return redirect()->route('dashboard.promo-codes.index');
    }

    protected function validateData(Request $request, ?int $ignoreId = null): array
    {
        $idRule = $ignoreId ? ','.$ignoreId : '';

        return $request->validate([
            'code' => 'required|string|unique:promo_codes,code'.$idRule,
            'discount_type' => 'required|in:percent,fixed',
            'discount_amount' => 'required|numeric',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'game_type_id' => 'nullable|exists:game_types,id',
            'league_id' => 'nullable|exists:leagues,id',
            'team_id' => 'nullable|exists:teams,id',
            'max_uses' => 'nullable|integer|min:1',
        ]);
    }
}
