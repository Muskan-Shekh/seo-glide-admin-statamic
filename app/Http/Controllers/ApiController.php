<?php

namespace App\Http\Controllers;

use Statamic\Facades\Entry;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    // Method to get a specific page by slug
    public function getPage($slug)
    {
        // Use the query method to find an entry by slug
        $page = Entry::query()->where('slug', $slug)->first();

        if ($page) {
            // Return the page data as JSON
            return response()->json($page);
        }

        // Return a 404 error if the page is not found
        return response()->json(['error' => 'Page not found'], 404);
    }
}
