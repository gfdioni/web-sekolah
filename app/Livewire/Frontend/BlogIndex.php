<?php

namespace App\Livewire\Frontend;

use Livewire\Component;
use Livewire\WithPagination;
use TomatoPHP\FilamentCms\Models\Post;

class BlogIndex extends Component
{
    use WithPagination;

    public function render()
    {
        return view('livewire.frontend.blog-index', [
            // TomatoPHP uses an 'is_published' column or 'status' attribute
            'posts' => Post::where('is_published', true)
                ->with('category') // Eager load category names
                ->latest()
                ->paginate(6),
        ]);
    }
}
