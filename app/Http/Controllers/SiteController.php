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

        return back()->with('success', 'Thanks! Snaporch will follow up within one business day.');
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
            'open-air-booth' => [
                'title' => 'Open-Air Booth',
                'summary' => 'Mirror and iPad open-air setups for receptions that want a modern look.',
                'body' => 'Snaporch stages lighting and a branded overlay so guest shares match the invite palette.',
                'image' => 'https://images.unsplash.com/photo-1527529482830-6ea74c1d5b5e?auto=format&fit=crop&w=1600&q=80',
            ],
            'classic-enclosure' => [
                'title' => 'Classic Enclosure Booth',
                'summary' => 'Curtained booths with dual strips and guest books.',
                'body' => 'Enclosure kits include spare ink and a quiet corner layout for venues with loud dance floors.',
                'image' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1600&q=80',
            ],
            '360-spin-booth' => [
                'title' => '360 Spin Booth',
                'summary' => 'Rotating platforms with slow-motion share links.',
                'body' => '360 jobs include floor clearance notes and attendant coaching for guest safety.',
                'image' => 'https://images.unsplash.com/photo-1516035069371-29a1b824cc32?auto=format&fit=crop&w=1600&q=80',
            ],
            'custom-overlay' => [
                'title' => 'Custom Overlay Design',
                'summary' => 'Brand marks and wedding monograms on every print and GIF.',
                'body' => 'Artwork approvals sit on the job so night-of files are never the wrong version.',
                'image' => 'https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?auto=format&fit=crop&w=1600&q=80',
            ],
            'prop-crate' => [
                'title' => 'Prop Crate Add-On',
                'summary' => 'Curated props matched to wedding, corporate, or holiday themes.',
                'body' => 'Crates are scanned in and out so missing hats do not surprise the next client.',
                'image' => 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=1600&q=80',
            ],
            'booth-attendant' => [
                'title' => 'Booth Attendant',
                'summary' => 'On-site host for prints, props, and gallery QR coaching.',
                'body' => 'Attendant hours book against setup and strike so planners know coverage.',
                'image' => 'https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
