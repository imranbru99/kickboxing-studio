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

        return back()->with('success', 'Thanks! Strikehollow will follow up within one business day.');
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
            'group-kickboxing' => [
                'title' => 'Group Kickboxing',
                'summary' => 'Bag work and pad rounds coached for all levels.',
                'body' => 'Group classes mix technique rounds with cardio finishers under coach cues.',
                'image' => 'https://images.unsplash.com/photo-1517438327921-4e91b7ad9d41?auto=format&fit=crop&w=1600&q=80',
            ],
            'pad-clinic' => [
                'title' => 'Pad Clinic',
                'summary' => 'Small-group technical pad sessions.',
                'body' => 'Pad clinics refine combinations, distancing, and power without chaos.',
                'image' => 'https://images.unsplash.com/photo-1601422407692-ec4eeec1d9b3?auto=format&fit=crop&w=1600&q=80',
            ],
            'hiit-combat' => [
                'title' => 'HIIT Combat',
                'summary' => 'Interval kickboxing that keeps form honest.',
                'body' => 'HIIT combat stacks timed rounds with recovery that still trains breathing.',
                'image' => 'https://images.unsplash.com/photo-1571902943202-507ec2618e8f?auto=format&fit=crop&w=1600&q=80',
            ],
            'beginner-foundations' => [
                'title' => 'Beginner Foundations',
                'summary' => 'Stance, guards, and basic kicks for new members.',
                'body' => 'Foundations scale intensity so first-timers leave confident, not crushed.',
                'image' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80',
            ],
            'corporate-team-sweat' => [
                'title' => 'Corporate Team Sweat',
                'summary' => 'Private group bookings for Miami teams.',
                'body' => 'Team sweats include glove staging, coach-led circuits, and optional photos.',
                'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-coaching' => [
                'title' => 'Private Coaching',
                'summary' => '1:1 technique and conditioning.',
                'body' => 'Privates fix form gaps between group weeks.',
                'image' => 'https://images.unsplash.com/photo-1599058917765-a780704555c0?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}