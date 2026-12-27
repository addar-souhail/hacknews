<?php

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Article;

new class extends Component
{
    use WithPagination;

    public string $search = '';
    public string $status = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    public function deleteArticle(int $id): void
    {
        $article = Article::findOrFail($id);

        $article->delete();

        session()->flash('message', 'Article deleted successfully.');
    }

    public function with(): array
    {
        return [
            'articles' => Article::with(['category', 'user'])
                ->when(trim($this->search) !== '', function ($query) {
                    $query->where('title', 'like', '%' . trim($this->search) . '%');
                })
                ->when($this->status !== '', function ($query) {
                    $query->where('status', $this->status);
                })
                ->latest()
                ->paginate(10),
        ];
    }
};
?>

<div class="min-h-screen bg-[#0B0F14] text-white md:flex">

    <!-- Sidebar -->
    <aside class="w-full border-b border-white/10 bg-[#111827] p-5 md:min-h-screen md:w-64 md:border-r md:border-b-0">

        <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold">
            HACK<span class="text-blue-500">NEWS</span>
        </a>

        <p class="mb-8 mt-2 text-xs text-gray-500">Admin Panel</p>

        <nav class="flex flex-wrap gap-2 md:flex-col">

            <a href="{{ route('admin.dashboard') }}"
               class="rounded-xl px-4 py-3 text-sm text-gray-400 transition hover:bg-white/5 hover:text-white">
                ◈ Dashboard
            </a>

            <a href="{{ route('admin.articles.index') }}"
               class="rounded-xl bg-blue-600/15 px-4 py-3 text-sm text-blue-400">
                ▣ Articles
            </a>

            <a href="{{ route('admin.categories.index') }}"
               class="rounded-xl px-4 py-3 text-sm text-gray-400 transition hover:bg-white/5 hover:text-white">
                ◉ Categories
            </a>

            <div class="rounded-xl px-4 py-3 text-sm text-gray-600">
                # Tags — Soon
            </div>

            <div class="rounded-xl px-4 py-3 text-sm text-gray-600">
                ◎ Sources — Soon
            </div>

        </nav>

        <form method="POST" action="{{ route('admin.logout') }}" class="mt-8">
            @csrf
            <button type="submit"
                class="w-full rounded-xl px-4 py-3 text-left text-sm text-red-400 transition hover:bg-red-500/10">
                ↪ Logout
            </button>
        </form>

    </aside>

    <!-- Main Content -->
    <main class="min-w-0 flex-1 p-5 md:p-8">

        <!-- Header -->
        <header class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

            <div>
                <p class="text-sm text-gray-500">Admin / Articles</p>

                <h1 class="mt-2 text-3xl font-bold tracking-tight">
                    Articles Management
                </h1>

                <p class="mt-2 text-sm text-gray-400">
                    Manage, edit and publish your news articles.
                </p>
            </div>

            <!-- New Article Button -->
            <a href="{{ route('admin.articles.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-500">
                <span class="text-lg">+</span>
                New Article
            </a>

        </header>

        <!-- Success Message -->
        @if (session()->has('message'))
            <div class="mb-5 rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-sm text-emerald-400">
                {{ session('message') }}
            </div>
        @endif

        <!-- Search and Filter -->
        <section class="mb-6 rounded-2xl border border-white/10 bg-[#111827] p-5">

            <div class="flex flex-col gap-4 sm:flex-row">

                <div class="flex-1">
                    <label class="mb-2 block text-xs font-medium text-gray-400">
                        Search Articles
                    </label>

                    <input
                        type="search"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Search by article title..."
                        class="w-full rounded-xl border border-white/10 bg-[#0B0F14] px-4 py-3 text-sm text-white outline-none transition placeholder:text-gray-600 focus:border-blue-500"
                    >
                </div>

                <div class="sm:w-56">
                    <label class="mb-2 block text-xs font-medium text-gray-400">
                        Filter by Status
                    </label>

                    <select
                        wire:model.live="status"
                        class="w-full rounded-xl border border-white/10 bg-[#0B0F14] px-4 py-3 text-sm text-white outline-none focus:border-blue-500"
                    >
                        <option value="">All Statuses</option>
                        <option value="draft">Draft</option>
                        <option value="pending">Pending</option>
                        <option value="published">Published</option>
                    </select>
                </div>

            </div>

        </section>

        <!-- Articles Table -->
        <section class="overflow-hidden rounded-2xl border border-white/10 bg-[#161D27]">

            <div class="flex items-center justify-between border-b border-white/10 p-5">
                <div>
                    <h2 class="font-semibold">All Articles</h2>
                    <p class="mt-1 text-xs text-gray-500">
                        Manage your published and unpublished content.
                    </p>
                </div>

                <span class="rounded-lg bg-blue-500/10 px-3 py-2 text-xs text-blue-400">
                    {{ $articles->total() }} Articles
                </span>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full min-w-[850px] text-left text-sm">

                    <thead class="border-b border-white/10 bg-white/[0.02] text-xs uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-6 py-4">Article</th>
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4">Author</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-white/5">

                        @forelse ($articles as $article)

                            <tr wire:key="article-{{ $article->id }}"
                                class="transition hover:bg-white/[0.02]">

                                <td class="max-w-xs px-6 py-5">
                                    <p class="truncate font-medium text-white">
                                        {{ $article->title }}
                                    </p>

                                    <p class="mt-1 truncate text-xs text-gray-500">
                                        /{{ $article->slug }}
                                    </p>
                                </td>

                                <td class="px-6 py-5 text-gray-400">
                                    {{ $article->category?->name ?? 'No category' }}
                                </td>

                                <td class="px-6 py-5 text-gray-400">
                                    {{ $article->user?->name ?? 'Unknown' }}
                                </td>

                                <td class="px-6 py-5">

                                    @if ($article->status === 'published')

                                        <span class="rounded-full bg-emerald-500/10 px-3 py-1.5 text-xs text-emerald-400">
                                            Published
                                        </span>

                                    @elseif ($article->status === 'pending')

                                        <span class="rounded-full bg-yellow-500/10 px-3 py-1.5 text-xs text-yellow-400">
                                            Pending
                                        </span>

                                    @else

                                        <span class="rounded-full bg-gray-500/10 px-3 py-1.5 text-xs text-gray-400">
                                            Draft
                                        </span>

                                    @endif

                                </td>

                                <td class="whitespace-nowrap px-6 py-5 text-gray-400">
                                    {{ $article->created_at?->format('d M Y') }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-5">

                                    <div class="flex items-center gap-2">

                                        <a href="{{ route('admin.articles.edit', $article) }}"
                                           class="rounded-lg bg-blue-600/10 px-3 py-2 text-xs font-medium text-blue-400 transition hover:bg-blue-600 hover:text-white">
                                            Edit
                                        </a>

                                        <button
                                            type="button"
                                            wire:click="deleteArticle({{ $article->id }})"
                                            wire:confirm="Are you sure you want to delete this article?"
                                            class="rounded-lg bg-red-500/10 px-3 py-2 text-xs font-medium text-red-400 transition hover:bg-red-500 hover:text-white"
                                        >
                                            Delete
                                        </button>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center">

                                    <div class="text-3xl">📄</div>

                                    <h3 class="mt-3 font-medium text-gray-300">
                                        No Articles Found
                                    </h3>

                                    <p class="mt-2 text-sm text-gray-500">
                                        Try another search or create a new article.
                                    </p>

                                    <a href="{{ route('admin.articles.create') }}"
                                       class="mt-5 inline-flex rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-500">
                                        + Create Article
                                    </a>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- Pagination -->
            @if ($articles->hasPages())
                <div class="border-t border-white/10 p-5">
                    {{ $articles->links() }}
                </div>
            @endif

        </section>

        <!-- Footer -->
        <footer class="mt-10 border-t border-white/10 pt-5 text-center text-xs text-gray-600">
            © {{ date('Y') }} Hack News. All rights reserved.
        </footer>

    </main>

</div>
