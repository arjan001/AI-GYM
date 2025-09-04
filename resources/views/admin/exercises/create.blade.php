@extends('admin.layouts.app')

@section('content')
<div class="p-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-white">Create New Exercise</h1>
        <a href="{{ route('admin.exercises.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors">
            <i class="fas fa-arrow-left mr-2"></i>Back to Exercises
        </a>
    </div>

    <div class="bg-gray-800 rounded-lg p-6">
        <form action="{{ route('admin.exercises.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Basic Information -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-white mb-4">Basic Information</h3>
                    
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-300 mb-2">Exercise Title</label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}" 
                               class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 focus:outline-none focus:border-cyan-400">
                        @error('title')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="body_region" class="block text-sm font-medium text-gray-300 mb-2">Body Region</label>
                        <select name="body_region" id="body_region" class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 focus:outline-none focus:border-cyan-400">
                            <option value="">Select Body Region</option>
                            <option value="upper_body" {{ old('body_region') == 'upper_body' ? 'selected' : '' }}>Upper Body</option>
                            <option value="lower_body" {{ old('body_region') == 'lower_body' ? 'selected' : '' }}>Lower Body</option>
                            <option value="core" {{ old('body_region') == 'core' ? 'selected' : '' }}>Core</option>
                            <option value="full_body" {{ old('body_region') == 'full_body' ? 'selected' : '' }}>Full Body</option>
                            <option value="cardio" {{ old('body_region') == 'cardio' ? 'selected' : '' }}>Cardio</option>
                            <option value="flexibility" {{ old('body_region') == 'flexibility' ? 'selected' : '' }}>Flexibility</option>
                        </select>
                        @error('body_region')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="equipment" class="block text-sm font-medium text-gray-300 mb-2">Equipment</label>
                        <select name="equipment" id="equipment" class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 focus:outline-none focus:border-cyan-400">
                            <option value="">Select Equipment</option>
                            <option value="none" {{ old('equipment') == 'none' ? 'selected' : '' }}>No Equipment</option>
                            <option value="dumbbells" {{ old('equipment') == 'dumbbells' ? 'selected' : '' }}>Dumbbells</option>
                            <option value="barbell" {{ old('equipment') == 'barbell' ? 'selected' : '' }}>Barbell</option>
                            <option value="kettlebell" {{ old('equipment') == 'kettlebell' ? 'selected' : '' }}>Kettlebell</option>
                            <option value="resistance_band" {{ old('equipment') == 'resistance_band' ? 'selected' : '' }}>Resistance Band</option>
                            <option value="bench" {{ old('equipment') == 'bench' ? 'selected' : '' }}>Bench</option>
                            <option value="pull_up_bar" {{ old('equipment') == 'pull_up_bar' ? 'selected' : '' }}>Pull-up Bar</option>
                            <option value="treadmill" {{ old('equipment') == 'treadmill' ? 'selected' : '' }}>Treadmill</option>
                            <option value="bicycle" {{ old('equipment') == 'bicycle' ? 'selected' : '' }}>Bicycle</option>
                        </select>
                        @error('equipment')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="level" class="block text-sm font-medium text-gray-300 mb-2">Difficulty Level</label>
                        <select name="level" id="level" class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 focus:outline-none focus:border-cyan-400">
                            <option value="">Select Level</option>
                            <option value="beginner" {{ old('level') == 'beginner' ? 'selected' : '' }}>Beginner</option>
                            <option value="intermediate" {{ old('level') == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                            <option value="advanced" {{ old('level') == 'advanced' ? 'selected' : '' }}>Advanced</option>
                        </select>
                        @error('level')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Goals and Cues -->
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-white mb-4">Goals and Instructions</h3>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Target Goals</label>
                        <div class="space-y-2">
                            @php
                                $targetGoals = ['weight_loss', 'muscle_gain', 'strength', 'endurance', 'flexibility', 'balance', 'coordination'];
                            @endphp
                            @foreach($targetGoals as $goal)
                                <div class="flex items-center">
                                    <input type="checkbox" name="target_goals[]" id="goal_{{ $goal }}" value="{{ $goal }}" 
                                           {{ in_array($goal, old('target_goals', [])) ? 'checked' : '' }}
                                           class="w-4 h-4 text-cyan-400 bg-gray-700 border-gray-600 rounded focus:ring-cyan-400 focus:ring-2">
                                    <label for="goal_{{ $goal }}" class="ml-2 text-sm text-gray-300 capitalize">{{ str_replace('_', ' ', $goal) }}</label>
                                </div>
                            @endforeach
                        </div>
                        @error('target_goals')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Contraindications (Optional)</label>
                        <div class="space-y-2">
                            @php
                                $contraindications = ['back_pain', 'knee_pain', 'shoulder_injury', 'heart_condition', 'pregnancy', 'high_blood_pressure'];
                            @endphp
                            @foreach($contraindications as $contraindication)
                                <div class="flex items-center">
                                    <input type="checkbox" name="contraindications[]" id="contra_{{ $contraindication }}" value="{{ $contraindication }}" 
                                           {{ in_array($contraindication, old('contraindications', [])) ? 'checked' : '' }}
                                           class="w-4 h-4 text-cyan-400 bg-gray-700 border-gray-600 rounded focus:ring-cyan-400 focus:ring-2">
                                    <label for="contra_{{ $contraindication }}" class="ml-2 text-sm text-gray-300 capitalize">{{ str_replace('_', ' ', $contraindication) }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Exercise Cues -->
            <div class="mt-6">
                <h3 class="text-lg font-semibold text-white mb-4">Exercise Instructions & Cues</h3>
                <div>
                    <label for="cues" class="block text-sm font-medium text-gray-300 mb-2">Instructions and Cues</label>
                    <textarea name="cues" id="cues" rows="6" 
                              class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 focus:outline-none focus:border-cyan-400"
                              placeholder="Enter detailed instructions, form cues, and tips for performing this exercise correctly...">{{ old('cues') }}</textarea>
                    @error('cues')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Media Upload -->
            <div class="mt-6">
                <h3 class="text-lg font-semibold text-white mb-4">Exercise Media</h3>
                <div>
                    <label for="media_files" class="block text-sm font-medium text-gray-300 mb-2">Upload Media Files</label>
                    <input type="file" name="media_files[]" id="media_files" multiple accept="image/*,video/*"
                           class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg px-3 py-2 focus:outline-none focus:border-cyan-400">
                    <p class="text-sm text-gray-400 mt-1">Upload images or videos demonstrating the exercise. Max 10MB per file.</p>
                    @error('media_files')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('admin.exercises.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg transition-colors">
                    Cancel
                </a>
                <button type="submit" class="bg-cyan-600 hover:bg-cyan-700 text-white px-6 py-2 rounded-lg transition-colors">
                    <i class="fas fa-save mr-2"></i>Create Exercise
                </button>
            </div>
        </form>
    </div>
</div>
@endsection 