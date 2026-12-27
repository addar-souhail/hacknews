<?php

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Source;
use Illuminate\Validation\Rule;

new class extends Component
{
    use WithPagination;

    public ?int $sourceId = null;

    public string $name = '';
    public string $website_url = '';
    public string $logo = '';
    public string $type = 'website';
    public string $rss_url = '';
    public bool $is_active = true;

    public string $search = '';
    public string $filterStatus = 'all';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedFilterStatus()
    {
        $this->resetPage();
    }

    public function save()
    {
        $this->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'website_url' => ['required', 'url', 'max:255'],
            'logo' => ['nullable', 'url', 'max:255'],
            'type' => ['required', Rule::in(['website', 'rss'])],
            'rss_url' => [
                'nullable',
                'url',
                'max:255',
                Rule::requiredIf($this->type === 'rss'),
            ],
            'is_active' => ['boolean'],
        ]);

        $source = $this->sourceId
            ? Source::findOrFail($this->sourceId)
            : new Source();

        $source->forceFill([
            'name' => $this->name,
            'website_url' => $this->website_url,
            'logo' => $this->logo ?: null,
            'type' => $this->type,
            'rss_url' => $this->type === 'rss' ? $this->rss_url : null,
            'is_active' => $this->is_active,
        ])->save();

        session()->flash(
            'success',
            $this->sourceId
                ? 'Source updated successfully!'
                : 'Source created successfully!'
        );

        $this->resetForm();
    }

    public function edit(int $id)
    {
        $source = Source::findOrFail($id);

        $this->sourceId = $source->id;
        $this->name = $source->name;
        $this->website_url = $source->website_url;
        $this->logo = $source->logo ?? '';
        $this->type = $source->type;
        $this->rss_url = $source->rss_url ?? '';
        $this->is_active = (bool) $source->is_active;

        $this->resetValidation();
    }

    public function toggleStatus(int $id)
    {
        $source = Source::findOrFail($id);

        $source->update([
            'is_active' => ! $source->is_active,
        ]);

        session()->flash('success', 'Source status updated!');
    }

    public function delete(int $id)
    {
        $source = Source::findOrFail($id);

        // Articles linked to this source will keep working:
        // the source_id becomes NULL because of nullOnDelete().
        $source->delete();

        if ($this->sourceId === $id) {
            $this->resetForm();
        }

        session()->flash('success', 'Source deleted successfully!');
    }

    public function resetForm()
    {
        $this->reset([
            'sourceId',
            'name',
            'website_url',
            'logo',
            'rss_url',
        ]);

        $this->type = 'website';
        $this->is_active = true;

        $this->resetValidation();
    }

    public function with(): array
    {
        return [
            'sources' => Source::withCount('articles')
                ->when($this->search, function ($query) {
                    $query->where(function ($q) {
                        $q->where('name', 'like', '%' . $this->search . '%')
                          ->orWhere('website_url', 'like', '%' . $this->search . '%');
                    });
                })
                ->when($this->filterStatus === 'active', function ($query) {
                    $query->where('is_active', true);
                })
                ->when($this->filterStatus === 'inactive', function ($query) {
                    $query->where('is_active', false);
                })
                ->latest()
                ->paginate(10),

            'totalSources' => Source::count(),
            'activeSources' => Source::where('is_active', true)->count(),
            'inactiveSources' => Source::where('is_active', false)->count(),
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

                <h1 class="text-3xl font-bold">Sources Management</h1>

                <p class="text-gray-400 mt-2">
                    Manage your news sources and RSS feeds.
                </p>
            </div>

            <div class="bg-[#161D27] border border-gray-800 rounded-xl px-5 py-4">
                <p class="text-sm text-gray-400">Total Sources</p>
                <p class="text-2xl font-bold">{{ $totalSources }}</p>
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

        <!-- STATISTICS -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">

            <div class="bg-[#161D27] border border-gray-800 rounded-xl p-5">
                <p class="text-gray-400 text-sm">All Sources</p>
                <p class="text-2xl font-bold mt-2">{{ $totalSources }}</p>
            </div>

            <div class="bg-[#161D27] border border-green-500/20 rounded-xl p-5">
                <p class="text-gray-400 text-sm">Active Sources</p>
                <p class="text-2xl font-bold text-green-400 mt-2">{{ $activeSources }}</p>
            </div>

            <div class="bg-[#161D27] border border-red-500/20 rounded-xl p-5">
                <p class="text-gray-400 text-sm">Inactive Sources</p>
                <p class="text-2xl font-bold text-red-400 mt-2">{{ $inactiveSources }}</p>
            </div>

        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- SOURCE FORM -->
            <div class="bg-[#111827] border border-gray-800 rounded-2xl p-6 h-fit">

                <h2 class="text-xl font-bold mb-2">
                    {{ $sourceId ? 'Edit Source' : 'Add New Source' }}
                </h2>

                <p class="text-sm text-gray-400 mb-6">
                    Add a website or an RSS news source.
                </p>

                <form wire:submit="save" class="space-y-5">

                    <!-- NAME -->
                    <div>
                        <label class="block text-sm text-gray-300 mb-2">
                            Source Name *
                        </label>

                        <input
                            type="text"
                            wire:model="name"
                            placeholder="Example: The Hacker News"
                            class="w-full bg-[#0B0F14] border border-gray-700 rounded-xl px-4 py-3 text-white outline-none focus:border-blue-500"
                        >

                        @error('name')
                            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- WEBSITE URL -->
                    <div>
                        <label class="block text-sm text-gray-300 mb-2">
                            Website URL *
                        </label>

                        <input
                            type="url"
                            wire:model="website_url"
                            placeholder="https://example.com"
                            class="w-full bg-[#0B0F14] border border-gray-700 rounded-xl px-4 py-3 text-white outline-none focus:border-blue-500"
                        >

                        @error('website_url')
                            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- LOGO -->
                    <div>
                        <label class="block text-sm text-gray-300 mb-2">
                            Logo URL
                        </label>

                        <input
                            type="url"
                            wire:model="logo"
                            placeholder="https://example.com/logo.png"
                            class="w-full bg-[#0B0F14] border border-gray-700 rounded-xl px-4 py-3 text-white outline-none focus:border-blue-500"
                        >

                        @error('logo')
                            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- TYPE -->
                    <div>
                        <label class="block text-sm text-gray-300 mb-2">
                            Source Type *
                        </label>

                        <select
                            wire:model.live="type"
                            class="w-full bg-[#0B0F14] border border-gray-700 rounded-xl px-4 py-3 text-white outline-none focus:border-blue-500"
                        >
                            <option value="website">Website</option>
                            <option value="rss">RSS Feed</option>
                        </select>

                        @error('type')
                            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- RSS URL -->
                    @if ($type === 'rss')
                        <div>
                            <label class="block text-sm text-gray-300 mb-2">
                                RSS Feed URL *
                            </label>

                            <input
                                type="url"
                                wire:model="rss_url"
                                placeholder="https://example.com/feed"
                                class="w-full bg-[#0B0F14] border border-gray-700 rounded-xl px-4 py-3 text-white outline-none focus:border-blue-500"
                            >

                            @error('rss_url')
                                <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif

                    <!-- STATUS -->
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input
                            type="checkbox"
                            wire:model="is_active"
                            class="w-4 h-4 accent-blue-500"
                        >

                        <span class="text-sm text-gray-300">
                            Activate this source
                        </span>
                    </label>

                    <div class="flex gap-3 pt-2">

                        <button
                            type="submit"
                            class="flex-1 bg-blue-600 hover:bg-blue-500 rounded-xl py-3 font-semibold transition"
                        >
                            {{ $sourceId ? 'Update Source' : 'Create Source' }}
                        </button>

                        @if ($sourceId)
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

            <!-- SOURCES TABLE -->
            <div class="lg:col-span-2 bg-[#111827] border border-gray-800 rounded-2xl p-6">

                <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4 mb-6">

                    <div>
                        <h2 class="text-xl font-bold">All Sources</h2>
                        <p class="text-sm text-gray-400 mt-1">
                            Manage your news providers.
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">

                        <input
                            type="search"
                            wire:model.live.debounce.300ms="search"
                            placeholder="Search sources..."
                            class="bg-[#0B0F14] border border-gray-700 rounded-xl px-4 py-3 text-sm outline-none focus:border-blue-500"
                        >

                        <select
                            wire:model.live="filterStatus"
                            class="bg-[#0B0F14] border border-gray-700 rounded-xl px-4 py-3 text-sm outline-none focus:border-blue-500"
                        >
                            <option value="all">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>

                    </div>

                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead>
                            <tr class="text-gray-400 text-sm border-b border-gray-800">
                                <th class="py-4 pr-4">Source</th>
                                <th class="py-4 pr-4">Type</th>
                                <th class="py-4 pr-4">Articles</th>
                                <th class="py-4 pr-4">Status</th>
                                <th class="py-4">Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($sources as $source)

                                <tr class="border-b border-gray-800/70">

                                    <td class="py-4 pr-4">

                                        <div class="flex items-center gap-3 min-w-48">

                                            @if ($source->logo)
                                                <img
                                                    src="{{ $source->logo }}"
                                                    alt="{{ $source->name }}"
                                                    class="w-10 h-10 rounded-lg object-contain bg-white p-1"
                                                >
                                            @else
                                                <div class="w-10 h-10 rounded-lg bg-blue-500/10 text-blue-400 flex items-center justify-center font-bold">
                                                    {{ strtoupper(substr($source->name, 0, 1)) }}
                                                </div>
                                            @endif

                                            <div>
                                                <p class="font-semibold text-sm">
                                                    {{ $source->name }}
                                                </p>

                                                <a
                                                    href="{{ $source->website_url }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="text-xs text-gray-500 hover:text-blue-400"
                                                >
                                                    Visit website ↗
                                                </a>
                                            </div>

                                        </div>

                                    </td>

                                    <td class="py-4 pr-4">
                                        <span class="text-xs bg-cyan-500/10 text-cyan-400 px-3 py-1 rounded-lg">
                                            {{ strtoupper($source->type) }}
                                        </span>
                                    </td>

                                    <td class="py-4 pr-4 text-cyan-400 font-semibold">
                                        {{ $source->articles_count }}
                                    </td>

                                    <td class="py-4 pr-4">

                                        @if ($source->is_active)
                                            <span class="text-green-400 bg-green-500/10 px-3 py-1 rounded-lg text-xs">
                                                Active
                                            </span>
                                        @else
                                            <span class="text-red-400 bg-red-500/10 px-3 py-1 rounded-lg text-xs">
                                                Inactive
                                            </span>
                                        @endif

                                    </td>

                                    <td class="py-4">

                                        <div class="flex items-center gap-3">

                                            <button
                                                wire:click="edit({{ $source->id }})"
                                                class="text-blue-400 hover:text-blue-300 text-sm"
                                            >
                                                Edit
                                            </button>

                                            <button
                                                wire:click="toggleStatus({{ $source->id }})"
                                                class="text-yellow-400 hover:text-yellow-300 text-sm"
                                            >
                                                {{ $source->is_active ? 'Disable' : 'Activate' }}
                                            </button>

                                            <button
                                                wire:click="delete({{ $source->id }})"
                                                wire:confirm="Are you sure you want to delete this source?"
                                                class="text-red-400 hover:text-red-300 text-sm"
                                            >
                                                Delete
                                            </button>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="py-10 text-center text-gray-500">
                                        No sources found. Add your first source!
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="mt-6">
                    {{ $sources->links() }}
                </div>

            </div>

        </div>

    </div>

</div>
