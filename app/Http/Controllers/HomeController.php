<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Collection;
use App\Models\Contact;
use App\Models\Page;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

use function Laravel\Prompts\error;

class HomeController extends Controller
{
    //
    public function index(): View
    {
        $banners = Banner::all();
        $collections = Collection::all();

        $featured = Product::where("isFeatured", 1)->orderBy("id", "desc")->get();
        $newArrivals = Product::where("isNewArrival", 1)->orderBy("id", "desc")->get();
        $bestSeller = Product::where("isBestSeller", 1)->orderBy("id", "desc")->get();
        $available = Product::where("isAvailable", 1)->orderBy("id", "desc")->get();
        $specialOffer = Product::where("isSpecialOffer", 1)->orderBy("id", "desc")->get();


        return view('home', [
            'banners' => $banners,
            'collections' => $collections,
            'featured' => $featured,
            'newArrivals' => $newArrivals,
            'bestSeller' => $bestSeller,
            'available' => $available,
            'specialOffer' => $specialOffer,
        ]);
    }
    //Affichage de pages
    public function showPage(string $slug)
    {
        $page = Page::where('slug', $slug)->firstOrFail();
        return view('sb.page', ['page' => $page]);
    }
    //Affichage d'un produit
    public function showProduct(string $slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        return view('sb.product', ['product' => $product]);
    }

    public function contact()
    {
        return view('sb.contact');
    }
    public function shop(Request $req)
    {

        $sort = $req->input('sort');
        $showing = $req->input('showing');
        $pageLimit = 8;
        if ($showing && is_numeric($showing)) {
            $pageLimit = (int)$showing;
        }
        $products = Product::query();

        if ($sort) {
            $filter = $sort === 'price-desc' ? 'desc' : 'asc';
            $products = $products->orderBy('soldePrice', $filter);
        }
        $products = $products->paginate($pageLimit)->onEachSide(1);


        return view('sb.shop', ['products' => $products]);
    }
}
