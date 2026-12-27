<?php

use Livewire\Component;
use App\Models\Category;
use App\Models\Article;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

new class extends Component
{
    public ?int $editingId = null;
    public string $name = '';
    public string $description = '';
    public string $formError = '';

    public function with(): array
    {
        return [
            'categories' => Category::withCount('articles')
                ->orderBy('name')
                ->get(),
        ];
    }

    public function save(): void
    {
        $this->formError = '';

        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $slug = Str::slug($this->name);

        $this->validate([
            'name' => [
                Rule::unique('categories', 'name')->ignore($this->editingId),
            ],
        ]);

        $this->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $slugExists = Category::where('slug', $slug)
            ->when($this->editingId, fn ($query) =>
                $query->where('id', '!=', $this->editingId)
            )
            ->exists();

        if ($slugExists) {
            $this->addError('name', 'A category with a similar name already exists.');
            return;
        }

        $category = $this->editingId
            ? Category::findOrFail($this->editingId)
            : new Category();

        $category->forceFill([
            'name' => $this->name,
            'slug' => $slug,
            'description' => $this->description ?: null,
        ])->save();

        session()->flash('success', 'Category saved successfully.');

        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $category = Category::findOrFail($id);

        $this->editingId = $category->id;
        $this->name = $category->name;
        $this->description = $category->description ?? '';

        $this->resetValidation();
    }

    public function delete(int $id): void
    {
        $category = Category::findOrFail($id);

        if (Article::where('category_id', $id)->exists()) {
            $this->formError = 'You cannot delete this category because it contains articles.';
            return;
        }

        $category->delete();

        session()->flash('success', 'Category deleted successfully.');

        if ($this->editingId === $id) {
            $this->resetForm();
        }
    }

    public function resetForm(): void
    {
        $this->reset(['editingId', 'name', 'description', 'formError']);
        $this->resetValidation();
    }
};
?>

<div class="min-h-screen bg-[#0B0F14] text-gray-100 md:flex">

    <!-- Sidebar -->
    <aside class="w-full border-b border-white/10 bg-[#111827] p-5 md:min-h-screen md:w-64 md:border-r md:border-b-0">

        <h1 class="text-xl font-bold">
            HACK<span class="text-blue-500">NEWS</span>
        </h1>
        <p class="mb-8 mt-1 text-xs text-gray-500">Admin Panel</p>

        <nav class="flex flex-wrap gap-2 md:flex-col">

            <a href="{{ route('admin.dashboard') }}"
               class="rounded-xl px-4 py-3 text-sm text-gray-400 hover:bg-white/5 hover:text-white">
                ◈ Dashboard
            </a>

            <a href="{{ route('admin.articles.index') }}"
               class="rounded-xl px-4 py-3 text-sm text-gray-400 hover:bg-white/5 hover:text-white">
                ▣ Articles
            </a>

            <a href="{{ route('admin.categories.index') }}"
               class="rounded-xl bg-blue-600/15 px-4 py-3 text-sm text-blue-400">
                ◉ Categories
            </a>

            <div class="rounded-xl px-4 py-3 text-sm text-gray-600"># Tags — Soon</div>
            <div class="rounded-xl px-4 py-3 text-sm text-gray-600">◎ Sources — Soon</div>

        </nav>

        <form method="POST" action="{{ route('admin.logout') }}" class="mt-8">
            @csrf
            <button class="w-full rounded-xl px-4 py-3 text-left text-sm text-red-400 hover:bg-red-500/10">
                ↪ Logout
            </button>
        </form>

    </aside>

    <!-- Main -->
    <main class="min-w-0 flex-1 p-5 md:p-8">

        <header class="mb-8">
            <p class="text-sm text-gray-500">Management / Categories</p>
            <h2 class="mt-2 text-3xl font-bold">Categories</h2>
            <p class="mt-2 text-sm text-gray-400">
                Create, edit and organize your news categories.
            </p>
        </header>

        @if (session('success'))
            <div class="mb-5 rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-sm text-emerald-400">
                {{ session('success') }}
            </div>
        @endif

        @if ($formError)
            <div class="mb-5 rounded-xl border border-red-500/20 bg-red-500/10 p-4 text-sm text-red-400">
                {{ $formError }}
            </div>
        @endif

        <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

            <!-- Form -->
            <section class="h-fit rounded-2xl border border-white/10 bg-[#111827] p-6">

                <h3 class="mb-5 text-lg font-semibold">
                    {{ $editingId ? 'Edit Category' : 'Add New Category' }}
                </h3>

                <form wire:submit="save" class="space-y-5">

                    <div>
                        <label class="mb-2 block text-sm text-gray-300">
                            Category Name
                        </label>

                        <input
                            type="text"
                            wire:model="name"
                            placeholder="Example: Cybersecurity"
                            class="w-full rounded-xl border border-gray-700 bg-[#0B0F14] px-4 py-3 text-sm text-white outline-none focus:border-blue-500"
                        >

                        @error('name')
                            <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm text-gray-300">
                            Description
                        </label>

                        <textarea
                            wire:model="description"
                            rows="4"
                            placeholder="Write a short description..."
                            class="w-full resize-y rounded-xl border border-gray-700 bg-[#0B0F14] px-4 py-3 text-sm text-white outline-none focus:border-blue-500"
                        ></textarea>

                        @error('description')
                            <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        class="w-full rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-500 disabled:opacity-50"
                    >
                        <span wire:loading.remove>
                            {{ $editingId ? 'Update Category' : 'Create Category' }}
                        </span>
                        <span wire:loading>Saving...</span>
                    </button>

                    @if ($editingId)
                        <button
                            type="button"
                            wire:click="resetForm"
                            class="w-full rounded-xl border border-white/10 px-4 py-3 text-sm text-gray-300 hover:bg-white/5"
                        >
                            Cancel Edit
                        </button>
                    @endif

                </form>
            </section>

            <!-- Categories List -->
            <section class="overflow-hidden rounded-2xl border border-white/10 bg-[#111827] xl:col-span-2">

                <div class="border-b border-white/10 p-5">
                    <h3 class="font-semibold">All Categories</h3>
                    <p class="mt-1 text-xs text-gray-500">
                        {{ $categories->count() }} categories found
                    </p>
                </div>

                @forelse ($categories as $category)

                    <div class="flex flex-col justify-between gap-4 border-b border-white/5 p-5 last:border-0 sm:flex-row sm:items-center">

                        <div class="min-w-0">
                            <h4 class="font-medium text-white">
                                {{ $category->name }}
                            </h4>

                            <p class="mt-1 text-xs text-gray-500">
                                {{ $category->slug }}
                            </p>

                            @if ($category->description)
                                <p class="mt-2 text-sm text-gray-400">
                                    {{ $category->description }}
                                </p>
                            @endif

                            <p class="mt-2 text-xs text-cyan-400">
                                {{ $category->articles_count }}
                                {{ $category->articles_count === 1 ? 'article' : 'articles' }}
                            </p>
                        </div>

                        <div class="flex shrink-0 items-center gap-2">

                            <button
                                type="button"
                                wire:click="edit({{ $category->id }})"
                                class="rounded-lg border border-blue-500/20 px-3 py-2 text-xs text-blue-400 hover:bg-blue-500/10"
                            >
                                Edit
                            </button>

                            <button
                                type="button"
                                wire:click="delete({{ $category->id }})"
                                wire:confirm="Are you sure you want to delete this category?"
                                class="rounded-lg border border-red-500/20 px-3 py-2 text-xs text-red-400 hover:bg-red-500/10"
                            >
                                Delete
                            </button>

                        </div>
                    </div>

                @empty
                    <div class="p-10 text-center">
                        <p class="text-gray-400">No categories found.</p>
                    </div>
                @endforelse

            </section>
        </div>

        <footer class="mt-10 border-t border-white/10 pt-5 text-center text-xs text-gray-600">
            © {{ date('Y') }} Hack News. All rights reserved.
        </footer>

    </main>
</div>