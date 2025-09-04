@extends('admin.layouts.app')

@section('content')
<div class="p-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-white">Create New User</h1>
        <a href="{{ route('admin.users.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Back to Users
        </a>
    </div>

    <div class="bg-gray-800 rounded-lg p-6">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Basic Information -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-white mb-4">Basic Information</h3>
                    
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Full Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" 
                               class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 focus:outline-none focus:border-cyan-400">
                        @error('name')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-300 mb-2">Phone Number</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone') }}" 
                               class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 focus:outline-none focus:border-cyan-400">
                        @error('phone')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-300 mb-2">Username (Optional)</label>
                        <input type="text" name="username" id="username" value="{{ old('username') }}" 
                               class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 focus:outline-none focus:border-cyan-400">
                        @error('username')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="sex" class="block text-sm font-medium text-gray-300 mb-2">Sex</label>
                        <select name="sex" id="sex" class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 focus:outline-none focus:border-cyan-400">
                            <option value="">Select Sex</option>
                            <option value="male" {{ old('sex') == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('sex') == 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other" {{ old('sex') == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('sex')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Physical Information -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-white mb-4">Physical Information</h3>
                    
                    <div>
                        <label for="dob" class="block text-sm font-medium text-gray-300 mb-2">Date of Birth</label>
                        <input type="date" name="dob" id="dob" value="{{ old('dob') }}" 
                               class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 focus:outline-none focus:border-cyan-400">
                        @error('dob')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="height_cm" class="block text-sm font-medium text-gray-300 mb-2">Height (cm)</label>
                        <input type="number" name="height_cm" id="height_cm" value="{{ old('height_cm') }}" min="100" max="250"
                               class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 focus:outline-none focus:border-cyan-400">
                        @error('height_cm')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="weight_kg" class="block text-sm font-medium text-gray-300 mb-2">Weight (kg)</label>
                        <input type="number" name="weight_kg" id="weight_kg" value="{{ old('weight_kg') }}" min="30" max="300" step="0.1"
                               class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 focus:outline-none focus:border-cyan-400">
                        @error('weight_kg')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="activity_score" class="block text-sm font-medium text-gray-300 mb-2">Activity Level</label>
                        <select name="activity_score" id="activity_score" class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 focus:outline-none focus:border-cyan-400">
                            <option value="">Select Activity Level</option>
                            <option value="1" {{ old('activity_score') == '1' ? 'selected' : '' }}>1 - Sedentary</option>
                            <option value="2" {{ old('activity_score') == '2' ? 'selected' : '' }}>2 - Lightly Active</option>
                            <option value="3" {{ old('activity_score') == '3' ? 'selected' : '' }}>3 - Moderately Active</option>
                            <option value="4" {{ old('activity_score') == '4' ? 'selected' : '' }}>4 - Very Active</option>
                            <option value="5" {{ old('activity_score') == '5' ? 'selected' : '' }}>5 - Extremely Active</option>
                        </select>
                        @error('activity_score')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Goals and Preferences -->
            <div class="mt-6 space-y-4">
                <h3 class="text-lg font-semibold text-white mb-4">Goals and Preferences</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="goal" class="block text-sm font-medium text-gray-300 mb-2">Fitness Goal</label>
                        <select name="goal" id="goal" class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 focus:outline-none focus:border-cyan-400">
                            <option value="">Select Goal</option>
                            <option value="weight_loss" {{ old('goal') == 'weight_loss' ? 'selected' : '' }}>Weight Loss</option>
                            <option value="muscle_gain" {{ old('goal') == 'muscle_gain' ? 'selected' : '' }}>Muscle Gain</option>
                            <option value="strength" {{ old('goal') == 'strength' ? 'selected' : '' }}>Strength</option>
                            <option value="endurance" {{ old('goal') == 'endurance' ? 'selected' : '' }}>Endurance</option>
                            <option value="flexibility" {{ old('goal') == 'flexibility' ? 'selected' : '' }}>Flexibility</option>
                            <option value="general_fitness" {{ old('goal') == 'general_fitness' ? 'selected' : '' }}>General Fitness</option>
                        </select>
                        @error('goal')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="locale" class="block text-sm font-medium text-gray-300 mb-2">Language</label>
                        <select name="locale" id="locale" class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 focus:outline-none focus:border-cyan-400">
                            <option value="">Select Language</option>
                            <option value="en" {{ old('locale') == 'en' ? 'selected' : '' }}>English</option>
                            <option value="nl" {{ old('locale') == 'nl' ? 'selected' : '' }}>Dutch</option>
                        </select>
                        @error('locale')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                           class="w-4 h-4 text-cyan-400 bg-gray-700 border-gray-600 rounded focus:ring-cyan-400 focus:ring-2">
                    <label for="is_active" class="ml-2 text-sm text-gray-300">Active User</label>
                </div>
            </div>

            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('admin.users.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg transition-colors">
                    Cancel
                </a>
                <button type="submit" class="bg-cyan-600 hover:bg-cyan-700 text-white px-6 py-2 rounded-lg transition-colors">
                    <i class="fas fa-save mr-2"></i>Create User
                </button>
            </div>
        </form>
    </div>
</div>
@endsection 