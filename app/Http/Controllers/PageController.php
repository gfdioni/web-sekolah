<?php

namespace App\Http\Controllers;

use App\Models\UniversityPartner;
use App\Settings\BoardingHouseSettings;
use App\Settings\HomeSettings;
use App\Settings\VisionMissionSettings;
use TomatoPHP\FilamentCms\Models\Post;

class PageController extends Controller
{
    public function home()
    {
        $settings = app(HomeSettings::class);

        $latestNews = Post::where('type', 'news')
            ->where('is_published', true)
            ->with('categories')
            ->latest('published_at')
            ->take(3)
            ->get();

        $latestGallery = Post::where('type', 'gallery')
            ->where('is_published', true)
            ->latest('published_at')
            ->take(6)
            ->get();

        $universityPartners = UniversityPartner::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('pages.home', compact(
            'settings',
            'latestNews',
            'latestGallery',
            'universityPartners',
        ));
    }

    public function visionMission()
    {
        $settings = app(VisionMissionSettings::class);

        return view('pages.vision-mission', compact('settings'));
    }

    public function extracurricular()
    {
        $post = Post::where('type', 'extracurricular')
            ->where('is_published', true)
            ->first();

        return view('pages.extracurricular', compact('post'));
    }

    public function boardingHouse()
    {
        $settings = app(BoardingHouseSettings::class);

        return view('pages.boarding-house', compact('settings'));
    }

    public function universityPartners()
    {
        $partners = UniversityPartner::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('pages.university-partners', compact('partners'));
    }

    public function news()
    {
        $posts = Post::where('type', 'news')
            ->where('is_published', true)
            ->latest('published_at')
            ->paginate(9);

        return view('pages.news', compact('posts'));
    }

    public function newsDetail(string $slug)
    {
        $post = Post::where('slug', $slug)
            ->where('type', 'news')
            ->where('is_published', true)
            ->firstOrFail();

        $post->increment('views');

        $relatedPosts = Post::where('type', 'news')
            ->where('is_published', true)
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('pages.news-detail', compact('post', 'relatedPosts'));
    }

    public function gallery()
    {
        $posts = Post::where('type', 'gallery')
            ->where('is_published', true)
            ->latest('published_at')
            ->paginate(12);

        return view('pages.gallery', compact('posts'));
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
