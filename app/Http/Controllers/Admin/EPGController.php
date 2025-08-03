<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use SimpleXMLElement;

class EPGController extends Controller
{
    public function update()
    {
        $url = config('epg.source_url');

        try {
            $xml = simplexml_load_string(file_get_contents($url), 'SimpleXMLElement', LIBXML_NOCDATA);
            // Parse and update EPG logic here
            return response()->json(['message' => 'EPG updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch EPG: ' . $e->getMessage()], 500);
        }
    }
}
