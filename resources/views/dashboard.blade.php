<x-app-layout>

    <x-slot name="header">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-xl font-semibold text-white">
                Dashboard
            </h2>
        </div>
    </x-slot>

    <div class="py-12 px-4 sm:px-6 lg:px-8">

        <div class="max-w-7xl mx-auto">

            <div class="bg-black border border-zinc-800 rounded-xl shadow-xl p-6">

                <h3 class="text-3xl font-bold text-white mb-6">
                    Welcome back, {{ Auth::user()->name }}!
                </h3>
<!-- Search & Filters -->
<div class="flex items-center justify-between">

    <!-- Search Bar -->
    <form action="{{ route('dashboard') }}" method="get" class="flex items-center justify-center w-1/4">
        <input type="text"  name="search" value="{{ request('search') }}" placeholder="search for a job" class="w-full p-2 rounded-l-lg bg-gray-800 text-white" placeholder="Search for a job">

        <button type="submit" class="bg-indigo-500 text-white p-2 rounded-r-lg border border-indigo-500">
            Search
        </button>
        @if(request('filter'))
        <input type="hidden" name="filter" value="{{ request('filter') }}">
        @endif
        @if(request('search'))
            <a href="{{ route('dashboard', ['filter' => request('filter')]) }}" class="text-white  p-2 rounded-lg">Clear</a>
        @endif
    </form>

    <!-- Filters -->
    <div class="flex space-x-2">
        <a href="{{ route('dashboard', ['filter' => 'Full-Time', 'search' => request('search')]) }}"
            class="bg-indigo-500 text-white p-2 rounded-lg">Full-Time</a>
        <a href="{{ route('dashboard', ['filter' => 'Remote', 'search' => request('search')]) }}"
            class="bg-indigo-500 text-white p-2 rounded-lg">Remote</a>
        <a href="{{ route('dashboard', ['filter' => 'Hybrid', 'search' => request('search')]) }}"
            class="bg-indigo-500 text-white p-2 rounded-lg">Hybrid</a>
        <a href="{{ route('dashboard', ['filter' => 'Contract', 'search' => request('search')]) }}"
            class="bg-indigo-500 text-white p-2 rounded-lg">Contract</a>
            @if(request('filter'))
            <a href="{{ route('dashboard', ['search' => request('search')]) }}"
                class="text-white p-2 rounded-lg">Clear</a>
            @endif
    </div>

</div>
            </div>

            <div class="space-y-4 mt-6">
             @forelse  ($jobs as $job)
                <div class="border-b border-white/10 pb-4 flex justify-between items-center">
                <div>
                    <a href="{{ route('job-vacancies.show',$job->id) }}" class="text-lg font-semibold  text-blue-400 hover:underline">{{ $job->title }}</a>
                    <p class="text-sm text-white">{{ $job->company->name }} - {{ $job->location }}</p>
                    <p class="text-sm text-white">{{ '$' . number_format($job->salary) }} / Year</p>
                </div>
                <span class="bg-blue-500 text-white p-2 rounded-lg">{{ $job->type }}</span>
            </div>
            @empty
               <p class="text-white text-xl">No jobs found</p>
            @endforelse

            </div>
            <div class="mt-6" >
                {{ $jobs->links() }}
            </div>
        </div>
    </div>

</x-app-layout>
