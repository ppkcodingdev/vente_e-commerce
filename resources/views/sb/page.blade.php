@extends('base')

@section('title')
    {{ $page -> title }} | Sbusiness
@endsection

@section('content')
    @include('sb/components/top_page', ['title'=> $page->title])
        <div class="container">
            {!! $page->content !!}
        </div>

@endsection
