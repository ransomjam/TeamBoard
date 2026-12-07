<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DocumentCategory;
use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocumentController extends Controller
{
    /**
     * List all shared documents across the organisation for administration.
     */
    public function __invoke(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $category = $request->string('category')->toString();

        $query = Document::query()->with('uploader.department');

        if ($search !== '') {
            $query->where('title', 'like', "%{$search}%");
        }

        if (DocumentCategory::tryFrom($category)) {
            $query->where('category', $category);
        }

        $documents = $query->latest()->paginate(12)->withQueryString();

        return view('admin.documents.index', [
            'documents' => $documents,
            'categories' => DocumentCategory::cases(),
            'filters' => [
                'search' => $search,
                'category' => $category,
            ],
        ]);
    }
}
