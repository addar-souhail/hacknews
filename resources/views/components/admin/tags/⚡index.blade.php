<?php

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Tag;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

new class extends Component
{
    use WithPagination;

    public string $name = '';
    public string $search = '';
    public ?int $tagId = null;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function save()
    {
        $this->validate([
            'name' => [
                'required',
                'string',
                'min:2',
                'max:100',
            ],
        ]);

        $slug = Str::slug($this->name);

        $this->validate([
            'name' => [
                Rule::unique('tags', 'slug')
                    ->ignore($this->tagId)
                    ->where(fn ($query) => $query->where('slug', $slug)),
            ],
        ]);

        if ($this->tagId) {
            $tag = Tag::findOrFail($this->tagId);
        } else {
            $tag = new Tag();
        }

        $tag->forceFill([
            'name' => $this->name,
            'slug' => $slug,
        ])->save();

        session()->flash(
            'success',
            $this->tagId
                ? 'Tag updated successfully!'
                : 'Tag created successfully!'
        );

        $this->resetForm();
    }

    public function edit(int $id)
    {
        $tag = Tag::findOrFail($id);

        $this->tagId = $tag->id;
        $this->name = $tag->name;
    }

    public function delete(int $id)
    {
        $tag = Tag::findOrFail($id);

        if ($tag->articles()->exists()) {
            session()->flash(
                'error',
                'You cannot delete a tag linked to articles.'
            );

            return;
        }

        $tag->delete();

        session()->flash('success', 'Tag deleted successfully!');

        if ($this->tagId === $id) {
            $this->resetForm();
        }
    }

    public function resetForm()
    {
        $this->reset(['name', 'tagId']);
        $this->resetValidation();
    }

    public function with(): array
    {
        return [
            'tags' => Tag::withCount('articles')
                ->when($this->search, function ($query) {
                    $query->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('slug', 'like', '%' . $this->search . '%');
                })
                ->latest()
                ->paginate(10),
        ];
    }
};
?>

<div class="min-h-screen bg-[#0B0F14] text-[#F3F4F6]">

    <div class="max-w-7xl mx-auto p-6 md:p-10">

        <!-- HEADER -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-10">

            <div>
                <a href="{{ route('admin.dashboard') }}"
                   class="text-sm text-gray-400 hover:text-white mb-3 inline-block">
                    ← Back to Dashboard
                </a>

                <h1 class="text-3xl font-bold">Tags Management</h1>

                <p class="text-gray-400 mt-2">
                    Manage keywords and organize your articles.
                </p>
            </div>

            <div class="bg-[#161D27] border border-gray-800 rounded-xl px-5 py-4">
                <p class="text-sm text-gray-400">Total Tags</p>
                <p class="text-2xl font-bold">
                    {{ \App\Models\Tag::count() }}
                </p>
            </div>

        </div>

        <!-- ALERTS -->
        @if (session()->has('success'))
            <div class="bg-green-500/10 border border-green-500/30 text-green-400 p-4 rounded-xl mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if (session()->has('error'))
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-4 rounded-xl mb-6">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- FORM -->
            <div class="bg-[#111827] border border-gray-800 rounded-2xl p-6 h-fit">

                <h2 class="text-xl font-bold mb-2">
                    {{ $tagId ? 'Edit Tag' : 'Create New Tag' }}
                </h2>

                <p class="text-sm text-gray-400 mb-6">
                    Add a keyword to organize your news.
                </p>

                <form wire:submit="save">

                    <label class="block text-sm text-gray-300 mb-2">
                        Tag Name
                    </label>

                    <input
                        type="text"
                        wire:model="name"
                        placeholder="Example: Cybersecurity"
                        class="w-full bg-[#0B0F14] border border-gray-700 rounded-xl px-4 py-3 text-white outline-none focus:border-blue-500"
                    >

                    @error('name')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror

                    <div class="flex gap-3 mt-6">

                        <button
                            type="submit"
                            class="flex-1 bg-blue-600 hover:bg-blue-500 rounded-xl py-3 font-semibold transition"
                        >
                            {{ $tagId ? 'Update Tag' : 'Create Tag' }}
                        </button>

                        @if ($tagId)
                            <button
                                type="button"
                                wire:click="resetForm"
                                class="px-4 bg-gray-700 hover:bg-gray-600 rounded-xl"
                            >
                                Cancel
                            </button>
                        @endif

                    </div>

                </form>

            </div>

            <!-- TAGS TABLE -->
            <div class="lg:col-span-2 bg-[#111827] border border-gray-800 rounded-2xl p-6">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

                    <div>
                        <h2 class="text-xl font-bold">All Tags</h2>
                        <p class="text-sm text-gray-400 mt-1">
                            Manage your existing keywords.
                        </p>
                    </div>

                    <input
                        type="search"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Search tags..."
                        class="bg-[#0B0F14] border border-gray-700 rounded-xl px-4 py-3 text-sm outline-none focus:border-blue-500"
                    >

                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead>
                            <tr class="text-gray-400 text-sm border-b border-gray-800">
                                <th class="py-4 pr-4">Tag Name</th>
                                <th class="py-4 pr-4">Slug</th>
                                <th class="py-4 pr-4">Articles</th>
                                <th class="py-4">Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($tags as $tag)

                                <tr class="border-b border-gray-800/70">

                                    <td class="py-4 pr-4">
                                        <span class="inline-block bg-blue-500/10 text-blue-400 border border-blue-500/20 px-3 py-1 rounded-lg text-sm">
                                            #{{ $tag->name }}
                                        </span>
                                    </td>

                                    <td class="py-4 pr-4 text-gray-400 text-sm">
                                        {{ $tag->slug }}
                                    </td>

                                    <td class="py-4 pr-4">
                                        <span class="text-cyan-400 font-semibold">
                                            {{ $tag->articles_count }}
                                        </span>
                                    </td>

                                    <td class="py-4">
                                        <div class="flex items-center gap-3">

                                            <button
                                                wire:click="edit({{ $tag->id }})"
                                                class="text-blue-400 hover:text-blue-300 text-sm"
                                            >
                                                Edit
                                            </button>

                                            <button
                                                wire:click="delete({{ $tag->id }})"
                                                wire:confirm="Are you sure you want to delete this tag?"
                                                class="text-red-400 hover:text-red-300 text-sm"
                                            >
                                                Delete
                                            </button>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="py-10 text-center text-gray-500">
                                        No tags found.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="mt-6">
                    {{ $tags->links() }}
                </div>

            </div>

        </div>

    </div>

</div>
