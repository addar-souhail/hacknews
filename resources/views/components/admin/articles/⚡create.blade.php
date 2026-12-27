
<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Article;
use App\Models\Category;
use App\Models\Source;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

new class extends Component
{
    use WithFileUploads;

    public $title = '';
    public $slug = '';
    public $category_id = '';
    public $source_id = '';
    public $excerpt = '';
    public $content = '';
    public $featured_image;
    public $meta_title = '';
    public $meta_description = '';
    public $status = 'draft';

    public function updatedTitle()
    {
        $this->slug = Str::slug($this->title);
        $this->meta_title = $this->title;
    }

    public function save()
    {
        $validated = $this->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:articles,slug',
            'category_id' => 'required|exists:categories,id',
            'source_id' => 'nullable|exists:sources,id',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'status' => 'required|in:draft,pending,published',
        ]);

        $user = Auth::user() ?? User::where('email', 'admin@hacknews.com')->first();

        if (!$user) {
            $this->addError('title', 'Admin user not found.');
            return;
        }

        $imagePath = $this->featured_image
            ? $this->featured_image->store('articles', 'public')
            : null;

        Article::create([
            ...$validated,
            'user_id' => $user->id,
            'source_id' => $this->source_id ?: null,
            'featured_image' => $imagePath,
            'published_at' => $this->status === 'published' ? now() : null,
        ]);

        session()->flash('success', 'Article created successfully!');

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
                <h1 class="text-3xl font-bold">Create New Article</h1>
                <p class="text-gray-400 mt-2">Publish a new story on Hack News</p>
            </div>

            <a href="{{ route('admin.articles.index') }}"
               class="px-4 py-2 rounded-lg bg-[#161D27] hover:bg-gray-700">
                Back to Articles
            </a>
        </div>

        @if (session()->has('success'))
            <div class="bg-green-500/10 border border-green-500/30 text-green-400 p-4 rounded-xl mb-6">
                {{ session('success') }}
            </div>
        @endif

        <form wire:submit="save" class="space-y-6">

            <div class="bg-[#161D27] border border-gray-800 rounded-2xl p-6 space-y-5">
                <h2 class="text-xl font-semibold">Article Information</h2>

                <div>
                    <label class="block mb-2">Article Title *</label>
                    <input wire:model.live.debounce.500ms="title"
                           type="text"
                           placeholder="Enter article title..."
                           class="w-full bg-[#0B0F14] border border-gray-700 rounded-lg p-3">
                    @error('title') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block mb-2">Slug *</label>
                    <input wire:model="slug"
                           type="text"
                           class="w-full bg-[#0B0F14] border border-gray-700 rounded-lg p-3">
                    @error('slug') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block mb-2">Excerpt</label>
                    <textarea wire:model="excerpt" rows="3"
                              placeholder="Short article summary..."
                              class="w-full bg-[#0B0F14] border border-gray-700 rounded-lg p-3"></textarea>
                    @error('excerpt') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid md:grid-cols-2 gap-5">
                    <div>
                        <label class="block mb-2">Category *</label>
                        <select wire:model="category_id"
                                class="w-full bg-[#0B0F14] border border-gray-700 rounded-lg p-3">
                            <option value="">Select category</option>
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
                              placeholder="Write your article here..."
                              class="w-full bg-[#0B0F14] border border-gray-700 rounded-lg p-3"></textarea>
                    @error('content') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="bg-[#161D27] border border-gray-800 rounded-2xl p-6 space-y-4">
                <h2 class="text-xl font-semibold">Featured Image</h2>

                <input type="file" wire:model="featured_image" accept="image/*"
                       class="w-full text-gray-300">

                <div wire:loading wire:target="featured_image" class="text-cyan-400">
                    Uploading image...
                </div>

                @if ($featured_image)
                    <img src="{{ $featured_image->temporaryUrl() }}"
                         class="w-full max-h-72 object-cover rounded-xl">
                @endif

                @error('featured_image') <p class="text-red-400 text-sm">{{ $message }}</p> @enderror
                <p class="text-gray-500 text-sm">JPG, PNG or WebP. Maximum size: 2MB.</p>
            </div>

            <div class="bg-[#161D27] border border-gray-800 rounded-2xl p-6 space-y-5">
                <h2 class="text-xl font-semibold">SEO Settings</h2>

                <div>
                    <label class="block mb-2">Meta Title</label>
                    <input wire:model="meta_title" type="text"
                           placeholder="SEO title..."
                           class="w-full bg-[#0B0F14] border border-gray-700 rounded-lg p-3">
                    @error('meta_title') <p class="text-red-400 text-sm">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block mb-2">Meta Description</label>
                    <textarea wire:model="meta_description" rows="3"
                              placeholder="SEO description..."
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

                <button type="submit"
                        wire:loading.attr="disabled"
                        class="px-6 py-3 rounded-lg bg-blue-600 hover:bg-blue-500 font-semibold disabled:opacity-50">
                    <span wire:loading.remove wire:target="save">Save Article</span>
                    <span wire:loading wire:target="save">Saving...</span>
                </button>
            </div>

        </form>
    </div>
</div>

</div>
