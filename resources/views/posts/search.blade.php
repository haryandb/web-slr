@extends('layouts.app')

@section('content')
    @if ($viewModel->posts->count())
        <div class="">
            <h2 class="text-3xl font-bold text-gray-800 mb-6">{{ $viewModel->title() }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($viewModel->posts as $post)
                    @include('posts._related_post_card', ['post' => $post])
                @endforeach
            </div>
            <div class="mt-8">
                {{ $viewModel->posts->withQueryString()->links() }}
            </div>
        </div>
    @else
        <div class="text-center py-10">
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Tidak ada hasil ditemukan</h2>
            <p class="text-gray-600">Coba gunakan kata kunci lain untuk mencari artikel.</p>
        </div>
    @endif
@endsection


@section('right_content')
    @include('posts._trending_post', ['popularPostsThisWeek' => $viewModel->popularPostsThisWeek])
    @include('posts._profil_post', ['profilPosts' => $viewModel->profilPosts])
@endsection

@push('styles')
    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
@endpush
