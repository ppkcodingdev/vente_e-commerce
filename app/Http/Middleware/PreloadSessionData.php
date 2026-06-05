<?php

namespace App\Http\Middleware;

use App\Models\Category;
use App\Models\Megacollection;
use App\Models\Page;
use App\Models\Setting;
use App\Models\Social;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class PreloadSessionData
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $pages = [
            'headPages' => Page::where('isHead', 1)->get(),
            'footPages' => Page::where('isFoot', 1)->get(),
        ];
        $mega_menus = [
            'categories' => Category::where('IsMega', 1)->take(4)->get(),
            'mega_collections' => Megacollection::all(),
        ];

        Session::put('pages', $pages);
        Session::put('mega_menus', $mega_menus);
        Session::put('setting', Setting::first());
        Session::put('socials', Social::all());

        return $next($request);
    }
}
