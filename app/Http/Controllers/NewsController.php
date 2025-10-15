<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNewsRequest;
use App\Models\Category;
use App\Models\News;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class NewsController extends Controller
{
    protected CategoryService $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function getNewsById($id)
    {
        $news = News::query()
            ->where('id', $id)
            ->firstOrFail();

        return response()->json($news);
    }

    public function store(StoreNewsRequest $request)
    {
        $data = $request->validated();

        $news = News::create([
            'title' => $data['title'],
            'announce' => $data['announce'],
            'text' => $data['text'],
            'published_at' => $data['published_at'] ?? null,
            'author_id' => $data['author_id'],
        ]);
        $news->categories()->sync($data['category_ids']);

        try {
            Mail::raw("Ваша новость опубликована: {$news->title}", function ($m) use ($news) {
                $m->to($news->author->email)->subject('Публикация новости');
            });
            Log::info('Mail sent to author', ['news_id' => $news->id]);
        } catch (Throwable $e) {
            Log::error('Mail failed', ['news_id' => $news->id, 'error' => $e->getMessage()]);
        }

        return response()->json($news->load('author','categories'), 201);

    }
    public function getNewsByAuthor($authorId)
    {
        $news = News::query()
            ->with('author')
            ->where('author_id', $authorId)
            ->orderByDesc('published_at')
            ->paginate(15);

        return response()->json($news);

    }

    public function getNewsByCategory($categoryId)
    {
        $news = News::query()
            ->with('categories')
            ->whereHas('categories', function ($q) use ($categoryId) {
                $q->where('categories.id', $categoryId);
            })
            ->orderByDesc('published_at')
            ->paginate(15);

        return response()->json($news);
    }

    public function getNewsByCategories($categoryId)
    {
        $ids = $this->categoryService->collectCategoryIds($categoryId);

        $news = News::query()
            ->with('categories')
            ->whereHas('categories', function ($query) use ($ids) {
                $query->whereIn('categories.id', $ids);
            })
            ->orderByDesc('published_at')
            ->paginate(15);

        return response()->json($news);
    }

    public function searchByTitle(Request $request)
    {
        $q = $request->query('q');

        $news = News::query()
            ->with(['author:id,full_name,email', 'categories:id,name'])
            ->when($q, fn($query) =>
            $query->where('title', 'like', "%{$q}%")
            )
            ->orderByDesc('published_at')
            ->paginate(15);

        return response()->json($news);
    }



}
