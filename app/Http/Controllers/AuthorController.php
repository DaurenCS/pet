<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAuthorRequest;
use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{


    public function getAuthors()
    {
        $authors = Author::query()
            ->select(['id','full_name','email','avatar'])
            ->paginate(20);

        return response()->json($authors);
    }
    public function getAuthor($id)
    {
        $author = Author::query()
            ->where('id', $id)
            ->select(['id','full_name','email','avatar'])
            ->first();

        return response()->json($author);

    }


}
