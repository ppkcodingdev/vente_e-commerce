<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductFormRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use LDAP\Result;

class ProductController extends Controller
{

    public function load()
    {
        set_time_limit(600);
        if (Product::count() < 10) {

            $filePath = __DIR__ . "/products.json";
            $fileContent = file_get_contents($filePath);
            $products = json_decode($fileContent, true);

            foreach ($products as $key => $product) {
                // $imageUrls = $product["imageUrls"];
                $imageUrls = array_map(function ($img) {
                    return 'images/' . ltrim($img, '/');
                }, $product["imageUrls"]);

                $newProduct = new Product();
                $newProduct->name = $product["name"];
                $newProduct->description = $product["description"];
                $newProduct->slug = Str::slug($product["name"] . ' ' . $key);
                $newProduct->moreDescription = $product["more_description"];
                $newProduct->additionalInfos = $product["more_description"];
                $newProduct->soldePrice = $product["solde_price"];
                $newProduct->regularPrice = $product["regular_price"];
                $newProduct->imageUrls = $imageUrls;
                $newProduct->stock = rand(200, 600);
                $newProduct->isAvailable = $product["isAvailable"];
                $newProduct->isBestSeller = $product["isBestSeller"];
                $newProduct->isNewArrival = $product["isNewArrival"];
                $newProduct->isFeatured = $product["isFeatured"];
                $newProduct->isSpecialOffer = $product["isSpecialOffer"];
                $newProduct->isSpecialOffer = $product["isSpecialOffer"];

                $newProduct->save();
            }
            return [
                'result' => "created"
            ];
        }
        return [
            'result' => "error"
        ];
    }
    /**
     * Liste des produits
     */
    public function index(): View
    {
        $products = Product::orderBy('created_at', 'desc')
            ->paginate(5);

        return view('products/index', [
            'products' => $products
        ]);
    }

    /**
     * Afficher un produit
     */
    public function show($id): View
    {
        $product = Product::findOrFail($id);

        return view('products/show', [
            'product' => $product
        ]);
    }

    /**
     * Formulaire création
     */
    public function create(): View
    {
        $categories = Category::All();
        $tags = Tag::All();
        return view('products/create', [
            'categories' => $categories,
            'tags' => $tags
        ]);
    }

    /**
     * Formulaire édition
     */
    public function edit($id): View
    {
        $product = Product::findOrFail($id);

        $categories = Category::all();
        $tags = Tag::All();

        return view('products/edit', [
            'product' => $product,
            'categories' => $categories,
            'tags' => $tags
        ]);
    }

    /**
     * Enregistrement produit
     */
    public function store(ProductFormRequest $req): RedirectResponse
    {
        $data = $req->validated();
        $tags = $req->validated('tags');

        // Booléens
        $data['isAvailable'] = $req->boolean('isAvailable');

        $data['isBestSeller'] = $req->boolean('isBestSeller');

        $data['isNewArrival'] = $req->boolean('isNewArrival');

        $data['isFeatured'] = $req->boolean('isFeatured');

        $data['isSpecialOffer'] = $req->boolean('isSpecialOffer');

        // Upload images
        if ($req->hasFile('imageUrls')) {

            $data['imageUrls'] = $this->handleImageUpload(
                $req->file('imageUrls')
            );
        }

        // Création produit
        $product = Product::create($data);

        // Synchronisation catégories
        $product->categories()->sync(
            $req->input('categories', [])
        );
        if($tags){

            $product->tags()->sync(
                $req->input('tags', [])
            );
        }

        return redirect()->route(
            'admin.product.show',
            ['id' => $product->id]
        );
    }

    /**
     * Mise à jour produit
     */
    public function update(Product $product, ProductFormRequest $req): RedirectResponse
    {

        $data = $req->validated();
        $categories = Category::all();
        $tags = $req->validated('tags');


        // Conversion booléens
        $data['isAvailable'] = $req->boolean('isAvailable');

        $data['isBestSeller'] = $req->boolean('isBestSeller');

        $data['isNewArrival'] = $req->boolean('isNewArrival');

        $data['isFeatured'] = $req->boolean('isFeatured');

        $data['isSpecialOffer'] = $req->boolean('isSpecialOffer');

        // Upload nouvelles images
        if ($req->hasFile('imageUrls')) {

            $uploadedImages = $this->handleImageUpload(
                $req->file('imageUrls')
            );

            // Suppression anciennes images
            if (
                $product->imageUrls &&
                is_array($product->imageUrls)
            ) {

                foreach ($product->imageUrls as $imageUrl) {

                    Storage::disk('public')
                        ->delete($imageUrl);
                }
            }

            $data['imageUrls'] = $uploadedImages;
        }

        $product->update($data);

        $product->categories()->sync(
            $req->input('categories', [])
        );
        if ($tags) {

            $product->tags()->sync(
                $req->input('tags', [])
            );
        }
        return redirect()->route('admin.product.show', [
            'id' => $product->id
        ]);
    }

    /**
     * Mise à jour rapide via AJAX
     */
    public function updateSpeed(
        Product $product,
        Request $req
    ) {
        $allowedFields = [
            'isAvailable',
            'isBestSeller',
            'isNewArrival',
            'isFeatured',
            'isSpecialOffer'
        ];

        foreach ($allowedFields as $field) {

            if ($req->has($field)) {

                $product->update([
                    $field => $req->boolean($field)
                ]);
            }
        }

        return response()->json([
            'isSuccess' => true,
            'data' => $product
        ]);
    }

    /**
     * Suppression produit
     */
    public function delete(Product $product)
    {
        // Suppression images
        if (
            $product->imageUrls &&
            is_array($product->imageUrls)
        ) {

            foreach ($product->imageUrls as $image) {

                Storage::disk('public')
                    ->delete($image);
            }
        }

        $product->delete();

        return response()->json([
            'isSuccess' => true
        ]);
    }

    /**
     * Upload images
     */
    private function handleImageUpload(
        \Illuminate\Http\UploadedFile|array $images
    ): string|array {

        // Plusieurs images
        if (is_array($images)) {

            $uploadedImages = [];

            foreach ($images as $image) {

                $imageName =
                    uniqid() . '_' .
                    $image->getClientOriginalName();

                $image->storeAs(
                    'images',
                    $imageName,
                    'public'
                );

                $uploadedImages[] =
                    'images/' . $imageName;
            }

            return $uploadedImages;
        }

        // Une seule image
        $imageName =
            uniqid() . '_' .
            $images->getClientOriginalName();

        $images->storeAs(
            'images',
            $imageName,
            'public'
        );

        return 'images/' . $imageName;
    }
}