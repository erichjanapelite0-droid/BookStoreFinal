<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BookController extends Controller
{
    private $url;
    private $key;

    public function __construct()
    {
        $this->url = env('SUPABASE_URL');
        $this->key = env('SUPABASE_KEY');
    }

    private function headers()
    {
        return [
            'apikey'        => $this->key,
            'Authorization' => 'Bearer ' . $this->key,
            'Content-Type'  => 'application/json',
        ];
    }

    // READ - Show all books
    public function index()
    {
        $response = Http::withHeaders($this->headers())
            ->get($this->url . '/rest/v1/books?select=*&order=created_at.desc');

        $books = $response->json();
        return view('books.index', compact('books'));
    }

    // STORE - Save new book
    public function store(Request $request)
    {
        $request->validate([
            'title'  => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'price'  => 'required|numeric|min:0',
        ]);

        Http::withHeaders($this->headers())
            ->post($this->url . '/rest/v1/books', [
                'title'       => $request->title,
                'author'      => $request->author,
                'price'       => $request->price,
                'description' => $request->description,
                'image_url'   => $request->image_url,
            ]);

        return redirect()->route('books.index')->with('success', 'Book added successfully!');
    }

    // UPDATE - Edit book
    public function update(Request $request, $id)
    {
        $request->validate([
            'title'  => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'price'  => 'required|numeric|min:0',
        ]);

        Http::withHeaders($this->headers())
            ->patch($this->url . '/rest/v1/books?id=eq.' . $id, [
                'title'       => $request->title,
                'author'      => $request->author,
                'price'       => $request->price,
                'description' => $request->description,
                'image_url'   => $request->image_url,
            ]);

        return redirect()->route('books.index')->with('success', 'Book updated successfully!');
    }

public function edit($id)
{
    $response = Http::withHeaders($this->headers())
        ->get($this->url . '/rest/v1/books?id=eq.' . $id . '&select=*');

    $book = $response->json()[0];
    return view('books.edit', compact('book'));
}

    // DELETE - Remove book
    public function destroy($id)
    {
        Http::withHeaders($this->headers())
            ->delete($this->url . '/rest/v1/books?id=eq.' . $id);

        return redirect()->route('books.index')->with('success', 'Book deleted successfully!');
    }

    // API ENDPOINT - For FlutterFlow
    public function api()
    {
        $response = Http::withHeaders($this->headers())
            ->get($this->url . '/rest/v1/books?select=*&order=created_at.desc');

        return response()->json($response->json());
    }
}