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

        return back()->with('success', 'Thanks! Tessera will follow up within one business day.');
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
            'floor-tile' => [
                'title' => 'Floor Tile',
                'summary' => 'Ceramic and porcelain floors with flatness checks and movement joints.',
                'body' => 'Tessera meters substrate flatness and photographs layouts before thinset.',
                'image' => 'https://images.unsplash.com/photo-1615876230745-1b0ee2a9d2ac?auto=format&fit=crop&w=1600&q=80',
            ],
            'wall-tile' => [
                'title' => 'Wall Tile',
                'summary' => 'Feature walls and wainscot with plumb lines and cut schedules.',
                'body' => 'Wall installs store layout photos and grout cures on the job.',
                'image' => 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=1600&q=80',
            ],
            'shower-system' => [
                'title' => 'Shower System',
                'summary' => 'Pans, membranes, niches, and tile with wet-area checklists.',
                'body' => 'Shower jobs document waterproofing steps before tile goes up.',
                'image' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=80',
            ],
            'backsplash-tile' => [
                'title' => 'Backsplash',
                'summary' => 'Kitchen backsplashes with outlet cutouts and pattern alignment.',
                'body' => 'Backsplash packages include outlet templates and sealant notes.',
                'image' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1600&q=80',
            ],
            'outdoor-patio-tile' => [
                'title' => 'Outdoor Patio Tile',
                'summary' => 'Exterior tile with slope and drainage awareness.',
                'body' => 'Patio installs note slope and expansion for coastal temperature swings.',
                'image' => 'https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?auto=format&fit=crop&w=1600&q=80',
            ],
            'large-format-porcelain' => [
                'title' => 'Large-Format Porcelain',
                'summary' => 'Big panels with leveling systems and lippage control.',
                'body' => 'LFT jobs use leveling clips and light checks before grout.',
                'image' => 'https://images.unsplash.com/photo-1600210492493-0946911123ea?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
