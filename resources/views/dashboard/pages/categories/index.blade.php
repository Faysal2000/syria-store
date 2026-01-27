@extends('layouts.dashboard.dashboard')

@section('page_title')
    Categories
@endsection
{{-- @section('title')
    Home
@endsection --}}
@section('title', 'Categories')
@section('breadcrumb')
    <li class="breadcrumb-item active">index</li>
@endsection

@section('content')


    <x-flash-message />

    <a href="{{ route('categories.create') }}" class="btn btn-primary mb-2">Create Category</a>



    <table class="table table-hover">

        <th>#</th>
        <th>name</th>
        <th>description</th>

        <th>status</th>
        <th>Created Date</th>

        <th colspan="2">settings</th>
        </tr>
        @foreach ($all_categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>{{ $category->name }}</td>
                <td>{{ $category->description }}</td>
                <td>{{ $category->status }}</td>
                <td>{{ $category->created_at }}</td>
                <td>
                    <a href="{{ route('categories.edit', $category->id) }}">
                        <button class="btn btn-secondary"> Edit</button>
                    </a>

                </td>
                <td>
                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>

                </td>
            </tr>
        @endforeach

        </tr>
    </table>


@endsection
@push('stayles')
    <style>
        table {
            width: 100%;
            margin: 0 auto;
            text-align: center;
            background-color: lightgray !important;
        }

        /* .btn {
                                                                                                                    display: block;
                                                                                                                    width: 100px;
                                                                                                                    margin: 0 auto;
                                                                                                                    margin-bottom: 20px;
                                                                                                                    margin-top: 40px;
                                                                                                                    text-align: center;
                                                                                                                    background-color: blue;
                                                                                                                    text-decoration: none;
                                                                                                                    color: white;
                                                                                                                    border-radius: 30px;
                                                                                                                    padding: 4px 30px;
                                                                                                                } */

        .alret {
            background-color: green;
            width: 300px;
            color: white;
            padding: 3px 5px;
            margin-bottom: 10px;

        }

        .alret-delete {
            background-color: red;
            width: 300px;
            color: white;
            padding: 3px 5px;
            margin-bottom: 10px;

        }
    </style>
@endpush
@push('scripts')
@endpush
