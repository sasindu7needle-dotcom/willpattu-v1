<form class="reservation-search" method="GET" action="{{ route('booking.search') }}">
    <input type="hidden" name="property" value="makara">
    <label>Property<select aria-label="Property"><option>Dolphin Beach Resort</option></select></label>
    <label>Check-in<input type="date" name="arrival" min="{{ now('Asia/Colombo')->toDateString() }}" value="{{ old('arrival', $search['arrival'] ?? '') }}" required></label>
    <label>Check-out<input type="date" name="departure" min="{{ now('Asia/Colombo')->toDateString() }}" value="{{ old('departure', $search['departure'] ?? '') }}" required></label>
    <label>Nationality<select name="nationality" required>@foreach(['Sri Lankan', 'International'] as $nationality)<option @selected(old('nationality', $search['nationality'] ?? 'Sri Lankan') === $nationality)>{{ $nationality }}</option>@endforeach</select></label>
    <label>Adults<input type="number" name="adults" min="1" max="50" value="{{ old('adults', $search['adults'] ?? 2) }}" required></label>
    <label>Children<input type="number" name="children" min="0" max="20" value="{{ old('children', $search['children'] ?? 0) }}" required></label>
    <button class="button gold" type="submit">Check availability</button>
</form>
