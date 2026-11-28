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

        return back()->with('success', 'Thanks! Clearvista will follow up within one business day.');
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
            'comprehensive-eye-exam' => [
                'title' => 'Comprehensive Eye Exam',
                'summary' => 'Full exam with refraction and ocular health screening.',
                'body' => 'Clearvista documents findings and Rx on your visit record with plain-language next steps.',
                'image' => 'https://images.unsplash.com/photo-1551601651-2a8555f1a136?auto=format&fit=crop&w=1600&q=80',
            ],
            'contact-lens-fitting' => [
                'title' => 'Contact Lens Fitting',
                'summary' => 'Trial lenses, training, and follow-up comfort checks.',
                'body' => 'Fittings schedule follow-ups so the final Rx matches how your eyes actually wear the lens.',
                'image' => 'https://images.unsplash.com/photo-1582750433449-648ed127bb54?auto=format&fit=crop&w=1600&q=80',
            ],
            'pediatric-screening' => [
                'title' => 'Pediatric Screening Visit',
                'summary' => 'Age-appropriate vision screening and referral guidance when needed.',
                'body' => 'Pediatric visits keep notes parents can revisit after the appointment.',
                'image' => 'https://images.unsplash.com/photo-1581594693702-fbdc51b2763b?auto=format&fit=crop&w=1600&q=80',
            ],
            'dry-eye-consult' => [
                'title' => 'Dry Eye Consult',
                'summary' => 'Symptom review and a stepwise comfort plan.',
                'body' => 'Dry-eye visits leave a care sequence on the record — not a single bottle recommendation.',
                'image' => 'https://images.unsplash.com/photo-1579684453423-f84349ef60b0?auto=format&fit=crop&w=1600&q=80',
            ],
            'optical-dispense' => [
                'title' => 'Optical Dispense',
                'summary' => 'Frame selection, lens order tracking, and pick-up QC.',
                'body' => 'Optical orders track lab status so you know when glasses are ready.',
                'image' => 'https://images.unsplash.com/photo-1505751172876-fa1923c5c528?auto=format&fit=crop&w=1600&q=80',
            ],
            'rx-renewal' => [
                'title' => 'Rx Renewal Visit',
                'summary' => 'Focused visit when a full exam is not yet due.',
                'body' => 'Renewals confirm acuity and update the Rx on file when clinically appropriate.',
                'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
