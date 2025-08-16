<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class LinkController extends Controller
{
    public function LinkStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|url',
            'project' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
        ]);

        $links = Link::create([
            'title' => $request->input('title'),
            'url' => $request->input('url'),
            'project' => $request->input('project'),
            'description' => $request->input('description'),
            'user_id' => Auth::user()->id
        ]);

        return redirect()->route('pages')->with('success', 'Link created successfully.');
    }
    
    public function LinkIndex(){

        $CountLink = Link::where('user_id', Auth::user()?->id)->count();
        $links = Link::where('user_id', Auth::user()?->id)->get();
    
        return view('welcome', compact('links', 'CountLink'));
    }



    // delete logic 
    public function LinkDestroy($id)
    {
        $link = Link::findOrFail($id);
        $link->delete();

        return redirect()->route('pages')->with('success', 'Link deleted successfully.');
    }

    // Search Logic 
        public function search(Request $request)
    {
        $q = trim($request->get('q', ''));

        $links = Link::query()
            ->where('user_id', Auth::user()->id)
            ->when($q !== '', function ($query) use ($q) {
                $query->where('title', 'like', "%{$q}%");
            })
            ->orderByDesc('created_at')
            ->limit(30)                                // keep it light for realtime UX
            ->get();

        return view('_items', compact('links'))->render();
    }
}