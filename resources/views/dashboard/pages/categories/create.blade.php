@extends('layouts.dashboard.dashboard')
@section('page_title')
    Category
@endsection
{{-- @section('title')
    Home
@endsection --}}
@section('title', 'Home')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('categories.index') }}">Categories</a></li>

    <li class="breadcrumb-item active">Create Category</li>
@endsection

@section('content')
    <a href="/dashboard/categories" class="btn btn-secondary"> Back</a>
    <div class="alert alert-danger">

        @if ($errors->any())
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        @endif

    </div>


    <form action="{{ route('categories.store') }}" method="post">
        @csrf
        @include('dashboard.pages.categories._form')
        <div class="form-group">
            <button type="submit" class="btn btn-info mt-5">Save</button>
        </div>


    </form>
@endsection
@push('styles')
    <style>
        <style>.container {
            max-width: 600px;
            margin: 0 auto;
            width: 100%;
            background-color: skyblue;
            padding: 10px;
        }

        .form-group {
            margin: 10px 100px;
        }
    </style>
    </style>
@endpush
@push('scripts')
    <script></script>
@endpush
