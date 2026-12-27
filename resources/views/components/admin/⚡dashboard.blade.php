<?php

use Livewire\Component;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Source;

new class extends Component
{
    public function with(): array
    {
        return [
            'totalArticles' => Article::count(),

            'publishedArticles' => Article::where(
                'status',
                'published'
            )->count(),

            'totalCategories' => Category::count(),

            'totalTags' => Tag::count(),

            'totalSources' => Source::count(),

            'latestArticles' => Article::with(['category', 'user'])
                ->latest()
                ->take(5)
                ->get(),
        ];
    }
};
?>

<div class="min-h-screen bg-[#0B0F14] text-[#F3F4F6] md:flex">

    <!-- SIDEBAR -->
    <aside class="w-full md:w-64 bg-[#111827] border-b md:border-b-0 md:border-r border-gray-800 p-6 flex flex-col">

        <div class="mb-10">
            <h1 class="text-2xl font-black tracking-wide">
                HACK<span class="text-blue-500">NEWS</span>
            </h1>

            <p class="text-xs text-gray-500 mt-1">
                Administration Panel
            </p>
        </div>

        <nav class="space-y-2">

            <p class="text-xs text-gray-500 uppercase tracking-wider mb-3">
                Main Menu
            </p>

            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl bg-blue-600 text-white font-medium">
                <span>▦</span>
                Dashboard
            </a>

            <!-- Articles -->
            <a href="{{ route('admin.articles.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-[#1F2937] hover:text-white transition">
                <span>▤</span>
                Articles
            </a>

            <!-- Categories -->
            <a href="{{ route('admin.categories.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-[#1F2937] hover:text-white transition">
                <span>▧</span>
                Categories
            </a>

            <!-- Tags -->
            <a href="{{ route('admin.tags.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-[#1F2937] hover:text-white transition">
                <span>#</span>
                Tags
            </a>

            <!-- Sources -->
            <a href="{{ route('admin.sources.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:bg-[#1F2937] hover:text-white transition">
                <span>◉</span>
                Sources
            </a>

        </nav>

        <!-- LOGOUT -->
        <div class="mt-10 md:mt-auto pt-6 border-t border-gray-800">

            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf

                <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-400 hover:bg-red-500/10 transition">
                    <span>↪</span>
                    Logout
                </button>
            </form>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-5 md:p-10 overflow-hidden">

        <!-- HEADER -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-10">

            <div>
                <p class="text-gray-500 text-sm">
                    Welcome back, Admin
                </p>

                <h2 class="text-3xl font-bold mt-1">
                    Dashboard
                </h2>

                <p class="text-gray-400 text-sm mt-2">
                    Manage your Hack News platform.
                </p>
            </div>

            <a href="{{ route('admin.articles.create') }}"
               class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-500 px-5 py-3 rounded-xl font-semibold transition">
                <span>+</span>
                New Article
            </a>

        </div>

        <!-- STATISTICS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-10">

            <!-- Articles -->
            <div class="bg-[#161D27] border border-gray-800 rounded-2xl p-6">
                <p class="text-gray-400 text-sm">Total Articles</p>

                <h3 class="text-3xl font-bold mt-3">
                    {{ $totalArticles }}
                </h3>

                <p class="text-blue-400 text-xs mt-3">
                    All articles
                </p>
            </div>

            <!-- Published -->
            <div class="bg-[#161D27] border border-gray-800 rounded-2xl p-6">
                <p class="text-gray-400 text-sm">Published Articles</p>

                <h3 class="text-3xl font-bold mt-3">
                    {{ $publishedArticles }}
                </h3>

                <p class="text-green-400 text-xs mt-3">
                    Live on website
                </p>
            </div>

            <!-- Categories -->
            <div class="bg-[#161D27] border border-gray-800 rounded-2xl p-6">
                <p class="text-gray-400 text-sm">Categories</p>

                <h3 class="text-3xl font-bold mt-3">
                    {{ $totalCategories }}
                </h3>

                <a href="{{ route('admin.categories.index') }}"
                   class="inline-block text-cyan-400 text-xs mt-3">
                    Manage Categories →
                </a>
            </div>

            <!-- Tags -->
            <div class="bg-[#161D27] border border-gray-800 rounded-2xl p-6">
                <p class="text-gray-400 text-sm">Tags</p>

                <h3 class="text-3xl font-bold mt-3">
                    {{ $totalTags }}
                </h3>

                <a href="{{ route('admin.tags.index') }}"
                   class="inline-block text-blue-400 text-xs mt-3">
                    Manage Tags →
                </a>
            </div>

        </div>

        <!-- SOURCES STATISTICS -->
        <div class="bg-[#161D27] border border-gray-800 rounded-2xl p-6 mb-10">

            <div class="flex items-center justify-between gap-4">

                <div>
                    <p class="text-gray-400 text-sm">
                        News Sources
                    </p>

                    <h3 class="text-3xl font-bold mt-2">
                        {{ $totalSources }}
                    </h3>

                    <p class="text-gray-500 text-xs mt-2">
                        Websites and RSS feeds
                    </p>
                </div>

                <a href="{{ route('admin.sources.index') }}"
                   class="bg-blue-600 hover:bg-blue-500 px-5 py-3 rounded-xl text-sm font-semibold transition">
                    Manage Sources →
                </a>

            </div>

        </div>

        <!-- LATEST ARTICLES -->
        <div class="bg-[#111827] border border-gray-800 rounded-2xl p-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

                <div>
                    <h3 class="text-xl font-bold">
                        Latest Articles
                    </h3>

                    <p class="text-sm text-gray-400 mt-1">
                        Recently added articles.
                    </p>
                </div>

                <a href="{{ route('admin.articles.index') }}"
                   class="text-blue-400 text-sm hover:text-blue-300">
                    View All Articles →
                </a>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead>
                        <tr class="text-gray-500 text-xs uppercase border-b border-gray-800">
                            <th class="py-4 pr-4">Article</th>
                            <th class="py-4 pr-4">Category</th>
                            <th class="py-4 pr-4">Author</th>
                            <th class="py-4 pr-4">Status</th>
                            <th class="py-4">Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($latestArticles as $article)

                            <tr class="border-b border-gray-800/70 hover:bg-white/[0.02]">

                                <td class="py-4 pr-4">
                                    <p class="font-medium text-sm min-w-40">
                                        {{ $article->title }}
                                    </p>
                                </td>

                                <td class="py-4 pr-4 text-gray-400 text-sm">
                                    {{ $article->category?->name ?? 'Uncategorized' }}
                                </td>

                                <td class="py-4 pr-4 text-gray-400 text-sm">
                                    {{ $article->user?->name ?? 'Unknown' }}
                                </td>

                                <td class="py-4 pr-4">

                                    @if ($article->status === 'published')

                                        <span class="text-green-400 bg-green-500/10 px-3 py-1 rounded-lg text-xs">
                                            Published
                                        </span>

                                    @elseif ($article->status === 'pending')

                                        <span class="text-yellow-400 bg-yellow-500/10 px-3 py-1 rounded-lg text-xs">
                                            Pending
                                        </span>

                                    @else

                                        <span class="text-gray-400 bg-gray-500/10 px-3 py-1 rounded-lg text-xs">
                                            Draft
                                        </span>

                                    @endif

                                </td>

                                <td class="py-4 text-gray-500 text-sm whitespace-nowrap">
                                    {{ $article->created_at?->format('d M Y') }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="py-12 text-center text-gray-500">
                                    No articles found. Create your first article!
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </main>

</div>