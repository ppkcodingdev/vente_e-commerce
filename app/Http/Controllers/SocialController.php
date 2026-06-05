<?php

namespace App\Http\Controllers;

use App\Models\Social;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\SocialFormRequest;
use Illuminate\Support\Facades\Storage;

class SocialController extends Controller
{
    public function index(): View
    {
        $socials = Social::orderBy('created_at', 'desc')->paginate(5);
        return view('socials/index', ['socials' => $socials]);
    }

    public function show($id): View
    {
        $social = Social::findOrFail($id);

        return view('socials/show',['social' => $social]);
    }
    public function create(): View
    {
        return view('socials/create');
    }

    public function edit($id): View
    {
        $social = Social::findOrFail($id);
        return view('socials/edit', ['social' => $social]);
    }

    public function store(SocialFormRequest $req): RedirectResponse
    {
        $data = $req->validated();

        

        $social = Social::create($data);
        return redirect()->route('admin.social.show', ['id' => $social->id]);
    }

    public function update(Social $social, SocialFormRequest $req)
    {
        $data = $req->validated();

        

        $social->update($data);

        return redirect()->route('admin.social.show', ['id' => $social->id]);
    }

    public function updateSpeed(Social $social, Request $req)
    {
        foreach ($req->all() as $key => $value) {
            $social->update([
                $key => $value
            ]);
        }

        return [
            'isSuccess' => true,
            'data' => $req->all()
        ];
    }

    public function delete(Social $social)
    {
        
        $social->delete();

        return [
            'isSuccess' => true
        ];
    }

    
}