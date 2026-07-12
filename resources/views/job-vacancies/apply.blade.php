<x-app-layout>
    <x-slot name="header">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-xl font-semibold text-white">
                {{ $jobVacancy->title }} - Apply
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto">
            <div class="bg-black rounded-lg shadow-lg p-6">

                <!-- Back Button -->
                <a href="{{ route('job-vacancies.show', $jobVacancy->id) }}"
                    class="text-blue-400 hover:underline mb-6 inline-block">
                    ← Back to Job Details
                </a>

                <!-- Job Info -->
                <div class="border-b border-white/10 pb-6 mb-8">
                    <h1 class="text-3xl font-bold text-white">
                        {{ $jobVacancy->title }}
                    </h1>

                    <p class="text-lg text-gray-400 mt-1">
                        {{ $jobVacancy->company->name }}
                    </p>

                    <div class="flex items-center gap-3 mt-3">
                        <p class="text-gray-400">
                            {{ $jobVacancy->location }}
                        </p>

                        <span class="text-gray-500">•</span>

                        <p class="text-gray-400">
                            ${{ number_format($jobVacancy->salary) }}
                        </p>

                        <span class="bg-indigo-500 text-white px-4 py-2 rounded-lg text-sm">
                            {{ $jobVacancy->type }}
                        </span>
                    </div>
                </div>

                <!-- Application Form -->
                <form action="{{ route('job-vacancies.processApplication', $jobVacancy->id) }}" method="POST"
                    enctype="multipart/form-data" class="space-y-6">

                    @csrf

                    <!-- Resume Section -->
                    <div>
                        <h3 class="text-2xl font-semibold text-white mb-6">
                            Choose Your Resume
                        </h3>

                        <div class="mb-6">
                            <x-input-label for="resume" value="Select from your existing resumes:" class="mb-3" />

                            <!-- ضع قائمة السير الذاتية هنا -->
                        </div>
                    </div>

                    <!-- Upload Resume -->
                    <div x-data="{
                            fileName: '',
                            hasError: {{ $errors->has('resume_file') ? 'true' : 'false' }}
                        }">
                        <x-input-label for="resume" value="Or upload a new resume:" class="mb-2" />

                        <label for="new_resume_file" class="block cursor-pointer">
                            <div class="border-2 border-dashed border-gray-600 rounded-lg p-8 hover:border-blue-500 transition"
                                :class="{
                                    'border-blue-500': fileName,
                                    'border-red-500': hasError
                                }">
                                <input @change="fileName = $event.target.files[0].name" type="file" name="resume_file"
                                    id="new_resume_file" class="hidden" accept=".pdf">

                                <div class="text-center">

                                    <template x-if="!fileName">
                                        <div>
                                            <p class="text-gray-400">
                                                Click to upload PDF (Max 5MB)
                                            </p>
                                        </div>
                                    </template>

                                    <template x-if="fileName">
                                        <div>
                                            <p x-text="fileName" class="text-blue-400 text-lg"></p>

                                            <p class="text-gray-400 text-sm mt-1">
                                                Click to change file
                                            </p>
                                        </div>
                                    </template>

                                </div>
                            </div>
                        </label>

                        @error('resume_file')
                            <p class="text-red-500 text-sm mt-2">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Apply Button -->
                    <div>
                        <x-primary-button class="w-full justify-center py-4 text-lg">
                            Apply Now
                        </x-primary-button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
