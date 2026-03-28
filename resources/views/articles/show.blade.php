<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('View Article') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <h3 class="text-2xl font-bold mb-2">{{ $article->title }}</h3>
                <p class="text-gray-600 text-sm mb-4">By {{ $article->user->name }} on {{ $article->created_at->format('M d, Y') }}</p>

                <div class="mb-6 whitespace-pre-wrap">
                    {{ $article->content }}
                </div>

                <a href="{{ route('articles.index') }}" class="text-indigo-600 hover:text-indigo-900 border border-indigo-600 hover:border-indigo-900 px-4 py-2 rounded">
                    Back to Articles
                </a>
            </div>
        </div>
    </div>
</x-app-layout>