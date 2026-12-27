<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Article;
use App\Models\Category;
use App\Models\Source;
use Illuminate\Support\Str;

new class extends Component
{
    use WithFileUploads;

    public Article $article;

    public $title = '';
    public $slug = '';
    public $category_id = '';
    public $source_id = '';
    public $excerpt = '';
    public $content = '';
    public $featured_image;
    public $current_image = '';
    public $meta_title = '';
    public $meta_description = '';
    public $status = 'draft';

    public function mount(Article $article): void
    {
        $this->article = $article;

        $this->title = $article->title;
        $this->slug = $article->slug;
        $this->category_id = $article->category_id;
        $this->source_id = $article->source_id ?? '';
        $this->excerpt = $article->excerpt ?? '';
        $this->content = $article->content;
        $this->current_image = $article->featured_image ?? '';
        $this->meta_title = $article->meta_title ?? '';
        $this->meta_description = $article->meta_description ?? '';
        $this->status = $article->status;
    }

    public function updatedTitle(): void
    {
        $this->slug = Str::slug($this->title);
    }

    public function update()
    {
        $validated = $this->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:articles,slug,' . $this->article->id,
            'category_id' => 'required|exists:categories,id',
            'source_id' => 'nullable|exists:sources,id',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'status' => 'required|in:draft,pending,published',
        ]);

        $imagePath = $this->current_image;

        if ($this->featured_image) {
            $imagePath = $this->featured_image->store('articles', 'public');
        }

        $this->article->update([
            ...$validated,
            'source_id' => $this->source_id ?: null,
            'featured_image' => $imagePath,
            'published_at' => $this->status === 'published'
                ? ($this->article->published_at ?? now())
                : null,
        ]);

        session()->flash('success', 'Article updated successfully!');

        return $this->redirectRoute('admin.articles.index');
    }

    public function with(): array
    {
        return [
            'categories' => Category::orderBy('name')->get(),
            'sources' => Source::where('is_active', true)->orderBy('name')->get(),
        ];
    }
};
?>

<div>
   
<div class="min-h-screen bg-[#0B0F14] text-[#F3F4F6] p-6">
    <div class="max-w-5xl mx-auto">

        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold">Edit Article</h1>
                <p class="text-gray-400 mt-2">Update your article information</p>
            </div>

            <a href="{{ route('admin.articles.index') }}"
               class="px-4 py-2 rounded-lg bg-[#161D27] hover:bg-gray-700">
                Back to Articles
            </a>
        </div>

        <form wire:submit="update" class="space-y-6">

            <div class="bg-[#161D27] border border-gray-800 rounded-2xl p-6 space-y-5">
                <h2 class="text-xl font-semibold">Article Information</h2>

                <div>
                    <label class="block mb-2">Article Title *</label>
                    <input wire:model.live.debounce.500ms="title"
                           type="text"
                           class="w-full bg-[#0B0F14] border border-gray-700 rounded-lg p-3">
                    @error('title') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block mb-2">Slug *</label>
                    <input wire:model="slug" type="text"
                           class="w-full bg-[#0B0F14] border border-gray-700 rounded-lg p-3">
                    @error('slug') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block mb-2">Excerpt</label>
                    <textarea wire:model="excerpt" rows="3"
                              class="w-full bg-[#0B0F14] border border-gray-700 rounded-lg p-3"></textarea>
                    @error('excerpt') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid md:grid-cols-2 gap-5">
                    <div>
                        <label class="block mb-2">Category *</label>
                        <select wire:model="category_id"
                                class="w-full bg-[#0B0F14] border border-gray-700 rounded-lg p-3">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block mb-2">Source</label>
                        <select wire:model="source_id"
                                class="w-full bg-[#0B0F14] border border-gray-700 rounded-lg p-3">
                            <option value="">No source</option>
                            @foreach($sources as $source)
                                <option value="{{ $source->id }}">{{ $source->name }}</option>
                            @endforeach
                        </select>
                        @error('source_id') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="block mb-2">Article Content *</label>
                    <textarea wire:model="content" rows="12"
                              class="w-full bg-[#0B0F14] border border-gray-700 rounded-lg p-3"></textarea>
                    @error('content') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="bg-[#161D27] border border-gray-800 rounded-2xl p-6 space-y-4">
                <h2 class="text-xl font-semibold">Featured Image</h2>

                @if ($featured_image)
                    <img src="{{ $featured_image->temporaryUrl() }}"
                         class="w-full max-h-72 object-cover rounded-xl">
                @elseif ($current_image)
                    <img src="{{ asset('storage/' . $current_image) }}"
                         class="w-full max-h-72 object-cover rounded-xl">
                @endif

                <input type="file" wire:model="featured_image" accept="image/*"
                       class="w-full text-gray-300">

                <div wire:loading wire:target="featured_image" class="text-cyan-400">
                    Uploading image...
                </div>

                @error('featured_image') <p class="text-red-400 text-sm">{{ $message }}</p> @enderror
                <p class="text-gray-500 text-sm">Leave empty to keep the current image. JPG, PNG or WebP. Max 2MB.</p>
            </div>

            <div class="bg-[#161D27] border border-gray-800 rounded-2xl p-6 space-y-5">
                <h2 class="text-xl font-semibold">SEO Settings</h2>

                <div>
                    <label class="block mb-2">Meta Title</label>
                    <input wire:model="meta_title" type="text"
                           class="w-full bg-[#0B0F14] border border-gray-700 rounded-lg p-3">
                    @error('meta_title') <p class="text-red-400 text-sm">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block mb-2">Meta Description</label>
                    <textarea wire:model="meta_description" rows="3"
                              class="w-full bg-[#0B0F14] border border-gray-700 rounded-lg p-3"></textarea>
                    @error('meta_description') <p class="text-red-400 text-sm">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="bg-[#161D27] border border-gray-800 rounded-2xl p-6">
                <label class="block mb-2">Publication Status</label>
                <select wire:model="status"
                        class="w-full bg-[#0B0F14] border border-gray-700 rounded-lg p-3">
                    <option value="draft">Draft</option>
                    <option value="pending">Pending</option>
                    <option value="published">Published</option>
                </select>
                @error('status') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.articles.index') }}"
                   class="px-6 py-3 rounded-lg bg-[#161D27] hover:bg-gray-700">
                    Cancel
                </a>

                <button type="submit" wire:loading.attr="disabled"
                        class="px-6 py-3 rounded-lg bg-blue-600 hover:bg-blue-500 font-semibold disabled:opacity-50">
                    <span wire:loading.remove wire:target="update">Update Article</span>
                    <span wire:loading wire:target="update">Updating...</span>
                </button>
            </div>

        </form>
    </div>
</div>

</div>
