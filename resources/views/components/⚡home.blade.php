<?php

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Article;
use App\Models\Category;

new class extends Component
{
    use WithPagination;

    public $category = 'all';
    public $search = '';

    public function filterByCategory($slug)
    {
        $this->category = $slug;
        $this->resetPage();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function with(): array
    {
        $query = Article::with(['category', 'user'])
            ->where('status', 'published')
            ->whereNotNull('published_at');

        // Search articles
        if (trim($this->search) !== '') {
            $search = trim($this->search);

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($this->category !== 'all') {
            $query->whereHas('category', function ($q) {
                $q->where('slug', $this->category);
            });
        }

        $totalArticles = (clone $query)->count();
        $featured = (clone $query)->latest('published_at')->first();

        $articlesQuery = clone $query;
        if ($featured) {
            $articlesQuery->where('id', '!=', $featured->id);
        }

        return [
            'categories' => Category::orderBy('name')->get(),
            'featured' => $featured,
            'articles' => $articlesQuery->latest('published_at')->paginate(9),
            'totalArticles' => $totalArticles,
        ];
    }
};
?>

<div class="min-h-screen bg-[#0B0F14] text-[#F3F4F6]">

    <!-- Navbar -->
    <nav class="border-b border-gray-800 bg-[#111827]">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">

            <a href="/" class="text-2xl font-black tracking-tight">
                HACK<span class="text-blue-500">NEWS</span>
            </a>

            <div class="hidden md:flex gap-8 text-sm text-gray-300">
                <a href="/" class="hover:text-blue-400 transition">Home</a>
                <a href="#latest" class="hover:text-blue-400 transition">Latest News</a>
                <a href="#categories" class="hover:text-blue-400 transition">Categories</a>
            </div>

            <span class="text-xs text-cyan-400 border border-cyan-900 px-3 py-2 rounded-full">
                CYBER INTELLIGENCE
            </span>

        </div>
    </nav>

    <!-- Hero -->
    <section class="max-w-7xl mx-auto px-6 pt-16 pb-12">

        <div class="mb-10">

            <p class="text-blue-400 uppercase tracking-[0.3em] text-xs font-bold">
                Your Daily Cyber Intelligence
            </p>

            <h1 class="text-4xl md:text-6xl font-black mt-4 leading-tight">
                Stay Ahead of <br>
                <span class="text-blue-500">Cyber Threats.</span>
            </h1>

            <p class="text-gray-400 mt-5 max-w-xl leading-7">
                Discover the latest cybersecurity news, technology updates,
                AI innovations and programming insights.
            </p>

        </div>

        <!-- Search Bar -->
        <div class="max-w-2xl mb-10">

            <div class="relative">

                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5 text-gray-500"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <circle cx="11" cy="11" r="7"></circle>
                        <path stroke-linecap="round" d="m20 20-4-4"></path>
                    </svg>

                </div>

                <input
                    type="text"
                    wire:model.live.debounce.400ms="search"
                    placeholder="Search cybersecurity news, AI, technology..."
                    class="w-full bg-[#161D27] border border-gray-700 rounded-xl py-4 pl-12 pr-12 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition"
                >

                @if($search !== '')

                    <button
                        type="button"
                        wire:click="$set('search', '')"
                        class="absolute inset-y-0 right-0 px-4 text-gray-400 hover:text-white transition"
                        aria-label="Clear search"
                    >
                        ✕
                    </button>

                @endif

            </div>

            <p class="text-xs text-gray-500 mt-3">
                Search across articles, cybersecurity threats and technology updates.
            </p>

        </div>

        <!-- Featured Article -->
        @if($featured)

            <div class="grid md:grid-cols-2 bg-[#161D27] border border-gray-800 rounded-2xl overflow-hidden">

                <!-- Featured Image -->
                <a
                    href="{{ route('article.show', ['slug' => $featured->slug]) }}"
                    class="block min-h-64 bg-[#111827] overflow-hidden"
                >

                    @if($featured->featured_image)

                        <img
                            src="{{ asset('storage/' . $featured->featured_image) }}"
                            class="w-full h-full min-h-64 object-cover hover:scale-105 transition duration-500"
                            alt="{{ $featured->title }}"
                        >

                    @else

                        <div class="h-full min-h-64 flex items-center justify-center text-blue-500">
                            <span class="text-6xl font-black">H/N</span>
                        </div>

                    @endif

                </a>

                <!-- Featured Content -->
                <div class="p-8 md:p-10 flex flex-col justify-center">

                    <span class="text-blue-400 text-xs uppercase tracking-widest font-bold">
                        Featured Article
                    </span>

                    <span class="text-sm text-cyan-400 mt-4">
                        {{ $featured->category->name ?? 'Technology' }}
                    </span>

                    <a
                        href="{{ route('article.show', ['slug' => $featured->slug]) }}"
                        class="text-2xl md:text-3xl font-bold mt-3 leading-snug hover:text-blue-400 transition"
                    >
                        {{ $featured->title }}
                    </a>

                    <p class="text-gray-400 mt-4 leading-7">
                        {{ $featured->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($featured->content), 180) }}
                    </p>

                    <div class="mt-6 text-sm text-gray-500">

                        {{ $featured->published_at?->format('M d, Y') }}

                        <span class="mx-2">•</span>

                        {{ $featured->user->name ?? 'Hack News' }}

                    </div>

                    <a
                        href="{{ route('article.show', ['slug' => $featured->slug]) }}"
                        class="mt-6 inline-flex items-center gap-2 text-blue-400 hover:text-cyan-400 font-semibold transition"
                    >
                        Read Full Article
                        <span>→</span>
                    </a>

                </div>

            </div>

        @else

            <div class="bg-[#161D27] border border-gray-800 rounded-2xl p-10 text-center">

                <h2 class="text-2xl font-bold">
                    @if($search !== '')
                        No Search Results
                    @else
                        No published articles yet
                    @endif
                </h2>

                <p class="text-gray-400 mt-3">
                    @if($search !== '')
                        Try another keyword or change the selected category.
                    @else
                        New cybersecurity stories will appear here soon.
                    @endif
                </p>

                @if($search !== '' || $category !== 'all')

                    <button
                        wire:click="$set('search', ''); $set('category', 'all')"
                        class="mt-5 px-5 py-2 bg-blue-600 hover:bg-blue-700 rounded-lg text-sm font-semibold transition"
                    >
                        Clear Filters
                    </button>

                @endif

            </div>

        @endif

    </section>

    <!-- Categories -->
    <section id="categories" class="max-w-7xl mx-auto px-6 py-8">

        <h2 class="text-xl font-bold mb-5">
            Explore Categories
        </h2>

        <div class="flex flex-wrap gap-3">

            <button
                wire:click="filterByCategory('all')"
                class="px-5 py-2 rounded-full border text-sm transition
                {{ $category === 'all'
                    ? 'bg-blue-600 border-blue-600 text-white'
                    : 'border-gray-700 text-gray-400 hover:border-blue-500' }}"
            >
                All News
            </button>

            @foreach($categories as $item)

                <button
                    wire:click="filterByCategory('{{ $item->slug }}')"
                    class="px-5 py-2 rounded-full border text-sm transition
                    {{ $category === $item->slug
                        ? 'bg-blue-600 border-blue-600 text-white'
                        : 'border-gray-700 text-gray-400 hover:border-blue-500' }}"
                >
                    {{ $item->name }}
                </button>

            @endforeach

        </div>

    </section>

    <!-- Latest News -->
    <section id="latest" class="max-w-7xl mx-auto px-6 py-12">

        <div class="flex justify-between items-center mb-8">

            <div>

                <p class="text-blue-400 text-xs uppercase tracking-widest">
                    Stay Informed
                </p>

                <h2 class="text-3xl font-bold mt-2">
                    Latest News
                </h2>

            </div>

            <span class="text-gray-500 text-sm">
                {{ $totalArticles }} Articles
            </span>

        </div>

        @if($articles->isNotEmpty())

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">

                @foreach($articles as $article)

                    <article class="bg-[#161D27] border border-gray-800 rounded-xl overflow-hidden hover:border-blue-500 transition">

                        <!-- Article Image -->
                        <a
                            href="{{ route('article.show', ['slug' => $article->slug]) }}"
                            class="block h-52 bg-[#111827] overflow-hidden"
                        >

                            @if($article->featured_image)

                                <img
                                    src="{{ asset('storage/' . $article->featured_image) }}"
                                    alt="{{ $article->title }}"
                                    class="w-full h-full object-cover hover:scale-105 transition duration-500"
                                >

                            @else

                                <div class="h-full flex items-center justify-center text-blue-500 text-4xl font-black">
                                    H/N
                                </div>

                            @endif

                        </a>

                        <!-- Article Content -->
                        <div class="p-5">

                            <span class="text-xs text-cyan-400">
                                {{ $article->category->name ?? 'Technology' }}
                            </span>

                            <a
                                href="{{ route('article.show', ['slug' => $article->slug]) }}"
                                class="block text-lg font-bold mt-3 leading-snug hover:text-blue-400 transition"
                            >
                                {{ $article->title }}
                            </a>

                            <p class="text-gray-400 text-sm mt-3 leading-6">
                                {{ $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->content), 120) }}
                            </p>

                            <div class="border-t border-gray-800 mt-5 pt-4 flex justify-between text-xs text-gray-500">

                                <span>
                                    {{ $article->user->name ?? 'Hack News' }}
                                </span>

                                <span>
                                    {{ $article->published_at?->format('M d, Y') }}
                                </span>

                            </div>

                            <a
                                href="{{ route('article.show', ['slug' => $article->slug]) }}"
                                class="inline-flex items-center gap-2 mt-5 text-sm text-blue-400 hover:text-cyan-400 font-semibold transition"
                            >
                                Read More
                                <span>→</span>
                            </a>

                        </div>

                    </article>

                @endforeach

            </div>

            <div class="mt-10">
                {{ $articles->links() }}
            </div>

        @else

            @if($featured)

                <p class="text-gray-500 text-center py-10">
                    No more articles found. Try another search.
                </p>

            @endif

        @endif

    </section>

    <!-- Footer -->
    <footer class="border-t border-gray-800 bg-[#111827] mt-16">

        <div class="max-w-7xl mx-auto px-6 py-8 flex flex-col md:flex-row justify-between gap-4">

            <div class="font-black text-xl">
                HACK<span class="text-blue-500">NEWS</span>
            </div>

            <p class="text-gray-500 text-sm">
                © {{ date('Y') }} Hack News. All rights reserved.
            </p>

            <nav class="flex gap-6 text-sm text-gray-400">
                <a href="{{ route('about') }}" class="hover:text-blue-400 transition">About</a>
                <a href="{{ route('contact') }}" class="hover:text-blue-400 transition">Contact</a>
                <a href="{{ route('privacy') }}" class="hover:text-blue-400 transition">Privacy Policy</a>
            </nav>

            <p class="text-cyan-400 text-sm">
                Stay Secure. Stay Informed.
            </p>

        </div>

    </footer>

</div>
