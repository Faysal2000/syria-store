<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
        }

        .container {
            max-width: 600px;
            margin: 60px auto;
            background-color: #ffffff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        input,
        textarea {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-update {
            background-color: #0d6efd;
            color: white;
        }

        .btn-update:hover {
            background-color: #0b5ed7;
        }

        .back-button {
            display: inline-block;
            margin-bottom: 15px;
            text-decoration: none;
            border-radius: 20px;
            color: white;
            background-color: #6c757d;
            padding: 8px 18px;
            font-size: 14px;
        }

        .back-button:hover {
            background-color: #5a6268;
        }
    </style>
</head>

<body>

    <div class="container">

        <a href="/dashboard/categories" class="back-button">← Back</a>

        <h2>Edit Category</h2>

        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            @include('dashboard.pages.categories._form')

            <div class="form-group" style="text-align:center">
                <button type="submit" class="btn btn-update">Update</button>
            </div>
        </form>

    </div>

</body>

</html>
