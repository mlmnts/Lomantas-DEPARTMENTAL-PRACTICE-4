<label for="mural_code">Mural Code</label>
<input type="text" id="mural_code" name="mural_code" placeholder="MUR-001"
       value="{{ old('mural_code', $inspection->mural_code) }}">
@error('mural_code') <div class="error">{{ $message }}</div> @enderror

<label for="mural_name">Mural Name</label>
<input type="text" id="mural_name" name="mural_name"
       value="{{ old('mural_name', $inspection->mural_name) }}">
@error('mural_name') <div class="error">{{ $message }}</div> @enderror

<label for="site_type">Site Type</label>
<select id="site_type" name="site_type">
    <option value="">-- Choose --</option>
    @foreach (\App\Models\MuralInspection::SITE_TYPES as $type)
        <option value="{{ $type }}" @selected(old('site_type', $inspection->site_type) === $type)>{{ $type }}</option>
    @endforeach
</select>
@error('site_type') <div class="error">{{ $message }}</div> @enderror

<label for="inspection_date">Inspection Date</label>
<input type="date" id="inspection_date" name="inspection_date"
       value="{{ old('inspection_date', $inspection->inspection_date?->format('Y-m-d')) }}">
@error('inspection_date') <div class="error">{{ $message }}</div> @enderror

<label for="condition">Condition</label>
<select id="condition" name="condition">
    <option value="">-- Choose --</option>
    @foreach (\App\Models\MuralInspection::CONDITIONS as $c)
        <option value="{{ $c }}" @selected(old('condition', $inspection->condition) === $c)>{{ $c }}</option>
    @endforeach
</select>
@error('condition') <div class="error">{{ $message }}</div> @enderror

<label for="affected_area_percent">Affected Area (%)</label>
<input type="number" id="affected_area_percent" name="affected_area_percent" min="0" max="100"
       value="{{ old('affected_area_percent', $inspection->affected_area_percent) }}">
@error('affected_area_percent') <div class="error">{{ $message }}</div> @enderror

<label for="inspection_notes">Inspection Notes</label>
<textarea id="inspection_notes" name="inspection_notes" rows="4">{{ old('inspection_notes', $inspection->inspection_notes) }}</textarea>
@error('inspection_notes') <div class="error">{{ $message }}</div> @enderror