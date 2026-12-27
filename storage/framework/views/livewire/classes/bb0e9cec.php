<?php

use Livewire\Component;
use App\Models\Article;
use App\Models\Category;

return new class extends Component
{
    public $category = 'all';
    public $search = '';

    public function filterByCategory($slug)
    {
        $this->category = $slug;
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

        $articles = $query->latest('published_at')->get();

        return [
            'categories' => Category::orderBy('name')->get(),
            'featured' => $articles->first(),
            'articles' => $articles->skip(1),
            'totalArticles' => $articles->count(),
        ];
    }

    protected function view($data = [])
    {
        return app('view')->file('C:\Users\souha\Documents\projects\hack-news\storage\framework\views/livewire/views/bb0e9cec.blade.php', $data);
    }
};
