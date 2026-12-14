<?php

declare(strict_types=1);

namespace TypiCMS\Modules\News\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use TypiCMS\Modules\Core\Http\Controllers\BaseAdminController;
use TypiCMS\Modules\News\Exports\Export;
use TypiCMS\Modules\News\Http\Requests\FormRequest;
use TypiCMS\Modules\News\Models\News;

final class AdminController extends BaseAdminController
{
    public function index(): View
    {
        return view('admin.news.index');
    }

    public function export(Request $request): BinaryFileResponse
    {
        $filename = now()->format('Y-m-d').' '.config()->string('app.name').' news.xlsx';

        return Excel::download(new Export, $filename);
    }

    public function create(): View
    {
        $model = new News;

        return view('admin.news.create', ['model' => $model]);
    }

    public function edit(News $news): View
    {
        return view('admin.news.edit', ['model' => $news]);
    }

    public function store(FormRequest $request): RedirectResponse
    {
        $news = News::query()->create($request->validated());

        return $this->redirect($request, $news)->withMessage(__('Item successfully created.'));
    }

    public function update(News $news, FormRequest $request): RedirectResponse
    {
        $news->update($request->validated());

        return $this->redirect($request, $news)->withMessage(__('Item successfully updated.'));
    }
}
