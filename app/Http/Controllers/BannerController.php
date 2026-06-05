<?php

namespace App\Http\Controllers;

use App\Http\Requests\BannerFormRequest;
use App\Models\Banner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function index(): View
    {
        $banners = Banner::orderBy('created_at', 'desc')->paginate(5);
        return view('banners/index', ['banners' => $banners]);
    }

    public function show($id): View
    {
        $banner = Banner::findOrFail($id);

        return view('banners/show', ['banner' => $banner]);
    }
    public function create(): View
    {
        return view('banners/create');
    }

    public function edit($id): View
    {
        $banner = Banner::findOrFail($id);
        return view('banners/edit', ['banner' => $banner]);
    }

    public function store(BannerFormRequest $req): RedirectResponse
    {
        $data = $req->validated();

        if ($req->hasFile('imageUrl')) {
            $data['imageUrl'] = $this->handleImageUpload($req->file('imageUrl'));
        }

        $banner = Banner::create($data);
        return redirect()->route('admin.banner.show', ['id' => $banner->id]);
    }

    public function update(Banner $banner, BannerFormRequest $req)
    {
        $data = $req->validated();

        if ($req->hasFile('imageUrl')) {
            // Suppression de l'ancienne image si elle existe
            if ($banner->imageUrl) {
                Storage::disk('public')->delete($banner->imageUrl);
            }
            $data['imageUrl'] = $this->handleImageUpload($req->file('imageUrl'));
        }

        $banner->update($data);

        return redirect()->route('admin.banner.show', ['id' => $banner->id]);
    }

    public function updateSpeed(Banner $banner, Request $req)
    {
        foreach ($req->all() as $key => $value) {
            $banner->update([
                $key => $value
            ]);
        }

        return [
            'isSuccess' => true,
            'data' => $req->all()
        ];
    }

    public function delete(Banner $banner)
    {
        if ($banner->imageUrl) {
            Storage::disk('public')->delete($banner->imageUrl);
        }
        $banner->delete();

        return [
            'isSuccess' => true
        ];
    }

    private function handleImageUpload(\Illuminate\Http\UploadedFile|array $images): string|array
    {
        if (is_array($images)) {
            $uploadedImages = [];
            foreach ($images as $image) {
                $imageName = uniqid() . '_' . $image->getClientOriginalName();
                $image->storeAs('images', $imageName, 'public');
                $uploadedImages[] = 'images/' . $imageName;
            }
            return $uploadedImages;
        } else {
            $imageName = uniqid() . '_' . $images->getClientOriginalName();
            $images->storeAs('images', $imageName, 'public');
            return 'images/' . $imageName;
        }
    }
    // private function handleImageUpload(\Illuminate\Http\UploadedFile|array $images): string|array
    // {
    //     // Cas multiple
    //     if (is_array($images)) {

    //         $uploadedImages = [];

    //         foreach ($images as $image) {

    //             $filename = time() . '_' . Str::slug(
    //                 pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME)
    //             );

    //             $extension = $image->getClientOriginalExtension();

    //             $finalName = $filename . '.' . $extension;

    //             $image->storeAs('images', $finalName, 'public');

    //             $uploadedImages[] = 'storage/images/' . $finalName;
    //         }

    //         return $uploadedImages;
    //     }

    //     // Cas simple
    //     else {

    //         $filename = time() . '_' . Str::slug(
    //             pathinfo($images->getClientOriginalName(), PATHINFO_FILENAME)
    //         );

    //         $extension = $images->getClientOriginalExtension();

    //         $finalName = $filename . '.' . $extension;

    //         $images->storeAs('images', $finalName, 'public');

    //         return 'storage/images/' . $finalName;
    //     }
    // }
}
