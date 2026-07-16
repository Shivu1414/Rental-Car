<?php

namespace App\Http\Controllers\Rental;


class RentalController
{
    public function index()
    {
        $blogs = Blog::with('category')
            ->latest()
            ->paginate(9);


        return view('blogs.index', compact('blogs'));
    }
}