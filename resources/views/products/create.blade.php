<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <style>
        /* Reset / Base */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f8;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            width: 100%;
            max-width: 500px;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 1.5rem;
            color: #333;
        }

        .header a {
            text-decoration: none;
            color: #007bff;
            font-size: 0.9rem;
        }

        .errors {
            margin-bottom: 15px;
            padding: 10px;
            background: #ffe5e5;
            border-left: 4px solid #ff4d4d;
            border-radius: 6px;
            color: #d10000;
            font-size: 0.9rem;
        }

        form label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 6px;
            font-size: 0.9rem;
        }

        form input[type="text"],
        form textarea,
        form input[type="file"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 0.95rem;
            margin-bottom: 15px;
            transition: border-color 0.2s;
        }

        form input[type="text"]:focus,
        form textarea:focus,
        form input[type="file"]:focus {
            border-color: #007bff;
            outline: none;
        }

        form textarea {
            resize: vertical;
            min-height: 80px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #007bff;
            border: none;
            border-radius: 6px;
            color: #fff;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Add Product</h1>
            <a href="{{ route('products.index') }}">← Back</a>
        </div>

        @if($errors->any())
            <div class="errors">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <label for="name">Product Name</label>
            <input type="text" name="name" id="name" placeholder="Enter product name">

            <label for="price">Price</label>
            <input type="text" name="price" id="price" placeholder="Enter price">

            <label for="description">Description</label>
            <textarea name="description" id="description" placeholder="Write a short description"></textarea>

            <label for="image">Product Image</label>
            <input type="file" name="image" id="image">

            <button type="submit">Save Product</button>
        </form>
    </div>
</body>
</html>
