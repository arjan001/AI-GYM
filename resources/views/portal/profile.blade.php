@extends('portal.layouts.app')
@section('title', 'Profile')
@section('content')
<h1 class="text-2xl font-semibold mb-4">Your Profile</h1>
<form method="POST" action="{{ route('portal.profile.update') }}" class="bg-white rounded shadow p-6 space-y-4">
    @csrf
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm text-gray-600 mb-1">Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full border rounded px-3 py-2" required>
            @error('name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm text-gray-600 mb-1">Username</label>
            <input type="text" name="username" value="{{ old('username', $user->username) }}" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm text-gray-600 mb-1">Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full border rounded px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm text-gray-600 mb-1">Sex</label>
            <select name="sex" class="w-full border rounded px-3 py-2">
                <option value="">Select</option>
                <option value="male" {{ old('sex', $user->sex) == 'male' ? 'selected' : '' }}>Male</option>
                <option value="female" {{ old('sex', $user->sex) == 'female' ? 'selected' : '' }}>Female</option>
                <option value="other" {{ old('sex', $user->sex) == 'other' ? 'selected' : '' }}>Other</option>
            </select>
        </div>
        <div>
            <label class="block text-sm text-gray-600 mb-1">Date of Birth</label>
            <input type="date" name="dob" value="{{ old('dob', optional($user->dob)->format('Y-m-d')) }}" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm text-gray-600 mb-1">Height (cm)</label>
            <input type="number" name="height_cm" value="{{ old('height_cm', $user->height_cm) }}" class="w-full border rounded px-3 py-2" step="1" min="50" max="250">
        </div>
        <div>
            <label class="block text-sm text-gray-600 mb-1">Weight (kg)</label>
            <input type="number" name="weight_kg" value="{{ old('weight_kg', $user->weight_kg) }}" class="w-full border rounded px-3 py-2" step="0.1" min="20" max="350">
        </div>
        <div>
            <label class="block text-sm text-gray-600 mb-1">Goal</label>
            <input type="text" name="goal" value="{{ old('goal', $user->goal) }}" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm text-gray-600 mb-1">Locale</label>
            <input type="text" name="locale" value="{{ old('locale', $user->locale) }}" class="w-full border rounded px-3 py-2" placeholder="en or nl">
        </div>
    </div>
    <div class="flex justify-end">
        <button class="bg-blue-600 text-white px-4 py-2 rounded">Save Changes</button>
    </div>
</form>
@endsection