<?php

use Livewire\Component;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Source;

return new class extends Component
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

    protected function view($data = [])
    {
        return app('view')->file('C:\Users\souha\Documents\projects\hack-news\storage\framework\views/livewire/views/c55e0c40.blade.php', $data);
    }
};
