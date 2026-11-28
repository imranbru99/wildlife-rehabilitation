<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Softwing will follow up as soon as possible — call the hotline for urgent finds.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'intake-triage' => [
                'title' => 'Intake Triage',
                'summary' => 'Hotline and drop-off guidance for found wildlife.',
                'body' => 'Softwing coaches callers on containment, heat, and when transport is actually needed so nestlings are not kidnapped unnecessarily.',
                'image' => 'https://images.unsplash.com/photo-1444464666168-49d633b86797?auto=format&fit=crop&w=1600&q=80',
            ],
            'avian-rehab' => [
                'title' => 'Avian Rehabilitation',
                'summary' => 'Cage rest, wound care, and flight conditioning for birds.',
                'body' => 'Avian cases include species-specific diets and flight-cage milestones before release.',
                'image' => 'https://images.unsplash.com/photo-1484406566174-9da000fda645?auto=format&fit=crop&w=1600&q=80',
            ],
            'mammal-rehab' => [
                'title' => 'Mammal Rehabilitation',
                'summary' => 'Stabilization and quiet recovery for common valley mammals.',
                'body' => 'Mammal protocols emphasize minimal imprinting and secure enclosure hygiene.',
                'image' => 'https://images.unsplash.com/photo-1546182990-dffeafbe841d?auto=format&fit=crop&w=1600&q=80',
            ],
            'orphan-rearing' => [
                'title' => 'Orphan Rearing',
                'summary' => 'Age-appropriate feeding schedules for true orphans.',
                'body' => 'Orphan plans track weights and wean criteria so volunteers feed consistently.',
                'image' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=1600&q=80',
            ],
            'release-conditioning' => [
                'title' => 'Release Conditioning',
                'summary' => 'Pre-release fitness, soft-release setups, and site selection notes.',
                'body' => 'Release days are logged with weather and site conditions for permit records.',
                'image' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1600&q=80',
            ],
            'community-education' => [
                'title' => 'Community Education',
                'summary' => 'Talks and tip sheets on coexistence and seasonal wildlife.',
                'body' => 'Education sessions reduce avoidable intakes during nesting and fawn seasons.',
                'image' => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
