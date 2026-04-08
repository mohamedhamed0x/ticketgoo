<div class="mb-1">
    <label>{{ __('Code') }}</label>
    <input type="text" name="code" class="form-control" value="{{ old('code', $promoCode->code ?? '') }}">
</div>
<div class="mb-1">
    <label>{{ __('Discount Type') }}</label>
    <select name="discount_type" class="form-control">
        <option value="percent" @selected(old('discount_type', $promoCode->discount_type ?? '')=='percent')>{{ __('Percent') }}</option>
        <option value="fixed" @selected(old('discount_type', $promoCode->discount_type ?? '')=='fixed')>{{ __('Fixed') }}</option>
    </select>
</div>
<div class="mb-1">
    <label>{{ __('Amount') }}</label>
    <input type="number" step="0.01" name="discount_amount" class="form-control" value="{{ old('discount_amount', $promoCode->discount_amount ?? '') }}">
</div>
<div class="mb-1">
    <label>{{ __('Starts At') }}</label>
    <input type="date" name="starts_at" class="form-control" value="{{ old('starts_at', optional($promoCode->starts_at)->toDateString()) }}">
</div>
<div class="mb-1">
    <label>{{ __('Ends At') }}</label>
    <input type="date" name="ends_at" class="form-control" value="{{ old('ends_at', optional($promoCode->ends_at)->toDateString()) }}">
</div>
<div class="mb-1">
    <label>{{ __('Game Type ID') }}</label>
    <input type="text" name="game_type_id" class="form-control" value="{{ old('game_type_id', $promoCode->game_type_id ?? '') }}">
</div>
<div class="mb-1">
    <label>{{ __('League ID') }}</label>
    <input type="text" name="league_id" class="form-control" value="{{ old('league_id', $promoCode->league_id ?? '') }}">
</div>
<div class="mb-1">
    <label>{{ __('Team ID') }}</label>
    <input type="text" name="team_id" class="form-control" value="{{ old('team_id', $promoCode->team_id ?? '') }}">
</div>
<div class="mb-1">
    <label>{{ __('Max Uses') }}</label>
    <input type="number" name="max_uses" class="form-control" value="{{ old('max_uses', $promoCode->max_uses ?? '') }}">
</div>

