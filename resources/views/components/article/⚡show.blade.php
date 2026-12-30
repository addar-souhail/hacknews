<?php

use Livewire\Component;
use App\Models\Article;

new class extends Component
{
    public Article $article;

    public function mount(string $slug): void
{
    $this->article = Article::with([
        'category',
        'user',
        'source',
        'tags',
    ])
    ->where('slug', $slug)
    ->where('status', 'published')
    ->whereNotNull('published_at')
    ->firstOrFail();

    view()->share('title', ($this->article->meta_title ?: $this->article->title) . ' | HackNews');
    view()->share('metaDescription', $this->article->meta_description ?: $this->article->excerpt);
}

    public function with(): array
    {
        return [
            'relatedArticles' => Article::with(['category'])
                ->where('category_id', $this->article->category_id)
                ->where('status', 'published')
                ->whereNotNull('published_at')
                ->where('id', '!=', $this->article->id)
                ->latest('published_at')
                ->take(3)
                ->get(),
        ];
    }
};
?>

<div>
    
<div class="min-h-screen bg-[#0B0F14] text-[#F3F4F6]">

    <!-- Navbar -->
    <nav class="border-b border-gray-800 bg-[#111827]">
        <div class="max-w-5xl mx-auto px-6 py-5 flex justify-between items-center">
            <a href="/" class="text-2xl font-black">
                HACK<span class="text-blue-500">NEWS</span>
            </a>

            <a href="/" class="text-gray-400 hover:text-blue-400 text-sm">
                ← Back to Home
            </a>
        </div>
    </nav>

    <!-- Article -->
    <main class="max-w-4xl mx-auto px-6 py-12">

        <!-- Category -->
        <div class="mb-5">
            <span class="bg-blue-600/15 text-blue-400 px-4 py-2 rounded-full text-sm">
                {{ $article->category->name ?? 'Technology' }}
            </span>
        </div>

        <!-- Title -->
        <h1 class="text-3xl md:text-5xl font-black leading-tight">
            {{ $article->title }}
        </h1>

        <!-- Excerpt -->
        @if($article->excerpt)
            <p class="text-xl text-gray-400 leading-8 mt-6">
                {{ $article->excerpt }}
            </p>
        @endif

        <!-- Author and Date -->
        <div class="flex flex-wrap gap-4 items-center text-sm text-gray-500 mt-7 pb-7 border-b border-gray-800">

            <span>
                By <strong class="text-gray-300">
                    {{ $article->user->name ?? 'Hack News' }}
                </strong>
            </span>

            <span>•</span>

            <span>
                {{ $article->published_at?->format('F d, Y') }}
            </span>

            @if($article->source)
                <span>•</span>
                <span>{{ $article->source->name }}</span>
            @endif

        </div>

        <!-- Featured Image -->
        @if($article->featured_image)
            <div class="mt-8 rounded-2xl overflow-hidden">
                <img
                    src="{{ asset('storage/' . $article->featured_image) }}"
                    alt="{{ $article->title }}"
                    class="w-full max-h-[500px] object-cover"
                >
            </div>
        @endif

        <!-- Article Content -->
        <article class="mt-10 text-gray-300 text-lg leading-9 whitespace-pre-line break-words">
            {{ $article->content }}
        </article>

        <!-- Tags -->
        @if($article->tags->isNotEmpty())
            <div class="mt-10 pt-7 border-t border-gray-800">
                <h3 class="text-sm font-bold text-gray-400 mb-4">TAGS</h3>

                <div class="flex flex-wrap gap-3">
                    @foreach($article->tags as $tag)
                        <span class="px-4 py-2 rounded-full bg-[#161D27] border border-gray-800 text-sm text-cyan-400">
                            #{{ $tag->name }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

    </main>

    <!-- Related Articles -->
    <section class="max-w-6xl mx-auto px-6 py-12 border-t border-gray-800">

        <h2 class="text-2xl font-bold mb-8">
            Related Articles
        </h2>

        @if($relatedArticles->isNotEmpty())

            <div class="grid md:grid-cols-3 gap-6">

                @foreach($relatedArticles as $related)

                    <a href="{{ route('article.show', $related->slug) }}"
                       class="bg-[#161D27] border border-gray-800 rounded-xl p-5 hover:border-blue-500 transition">

                        <span class="text-xs text-cyan-400">
                            {{ $related->category->name ?? 'Technology' }}
                        </span>

                        <h3 class="font-bold mt-3 leading-6">
                            {{ $related->title }}
                        </h3>

                        <p class="text-gray-500 text-xs mt-4">
                            {{ $related->published_at?->format('M d, Y') }}
                        </p>

                    </a>

                @endforeach

            </div>

        @else
            <p class="text-gray-500">No related articles available.</p>
        @endif

    </section>

    <!-- Footer -->
    <footer class="bg-[#111827] border-t border-gray-800 px-6 py-8 text-center">
        <p class="text-gray-500 text-sm">
            © {{ date('Y') }} Hack News. Stay Secure. Stay Informed.
        </p>
        <nav class="flex justify-center gap-6 text-sm text-gray-400 mt-4">
            <a href="{{ route('about') }}" class="hover:text-blue-400 transition">About</a>
            <a href="{{ route('contact') }}" class="hover:text-blue-400 transition">Contact</a>
            <a href="{{ route('privacy') }}" class="hover:text-blue-400 transition">Privacy Policy</a>
        </nav>
    </footer>

</div>

</div>
