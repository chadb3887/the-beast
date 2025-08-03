<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Stream;

class StreamController extends Controller
{
    public function index()
    {
        $streams = Stream::all();
        return view('admin.streams.index', compact('streams'));
    }

    public function create()
    {
        return view('admin.streams.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'source_url' => 'required|url',
            'type' => 'required|in:live,vod,series',
        ]);

        Stream::create($request->all());
        return redirect()->route('streams.index')->with('success', 'Stream added successfully.');
    }

    public function edit(Stream $stream)
    {
        return view('admin.streams.edit', compact('stream'));
    }

    public function update(Request $request, Stream $stream)
    {
        $request->validate([
            'name' => 'required|string',
            'source_url' => 'required|url',
            'type' => 'required|in:live,vod,series',
        ]);

        $stream->update($request->all());
        return redirect()->route('streams.index')->with('success', 'Stream updated successfully.');
    }

    public function destroy(Stream $stream)
    {
        $stream->delete();
        return redirect()->route('streams.index')->with('success', 'Stream deleted.');
    }
}
