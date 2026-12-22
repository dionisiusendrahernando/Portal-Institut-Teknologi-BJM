<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

abstract class ResourceController extends Controller
{
    use Concerns\HandlesUploads;

    /**
     * @param  class-string<Model>  $modelClass
     * @param  array<string, string>  $columns
     */
    protected function indexView(string $title, string $routeName, string $modelClass, LengthAwarePaginator $records, array $columns): View
    {
        $this->authorize('viewAny', $modelClass);

        return view('admin.resources.index', compact('title', 'routeName', 'modelClass', 'records', 'columns'));
    }

    /**
     * @param  class-string<Model>  $modelClass
     * @param  list<array<string, mixed>>  $fields
     */
    protected function createView(string $title, string $routeName, string $modelClass, array $fields): View
    {
        return view('admin.resources.form', [
            'title' => 'Tambah '.$title,
            'routeName' => $routeName,
            'modelClass' => $modelClass,
            'formAction' => route($routeName.'.store'),
            'formMethod' => 'POST',
            'fields' => $fields,
        ]);
    }

    /**
     * @param  class-string<Model>  $modelClass
     * @param  list<array<string, mixed>>  $fields
     */
    protected function editView(string $title, string $routeName, string $modelClass, Model $record, array $fields): View
    {
        return view('admin.resources.form', [
            'title' => 'Ubah '.$title,
            'routeName' => $routeName,
            'modelClass' => $modelClass,
            'formAction' => route($routeName.'.update', $record),
            'formMethod' => 'PUT',
            'fields' => $fields,
        ]);
    }
}
