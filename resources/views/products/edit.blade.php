<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 500px;
            margin: 40px auto;
            background: #fff;
            padding: 25px 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h1 {
            margin-bottom: 20px;
            font-size: 22px;
            color: #333;
            text-align: center;
        }

        a {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #007bff;
            font-size: 14px;
        }
        a:hover {
            text-decoration: underline;
        }

        ul {
            background: #ffe5e5;
            border: 1px solid #ffcccc;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            color: #cc0000;
            font-size: 14px;
        }

        form p {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #555;
        }

        input[type="text"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }

        textarea {
            min-height: 80px;
            resize: vertical;
        }

        img {
            margin-top: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        button {
            display: block;
            width: 100%;
            background: #2b29c5;
            color: #fff;
            border: none;
            padding: 12px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        button:hover {
            background: #218838;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Product</h1>
        <a href="{{ route('products.index') }}">← Back to Products</a>

        @if($errors->any())
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <p>
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ $product->name }}">
            </p>

            <p>
                <label for="price">Price</label>
                <input type="text" id="price" name="price" value="{{ $product->price }}">
            </p>

            <p>
                <label for="description">Description</label>
                <textarea id="description" name="description">{{ $product->description }}</textarea>
            </p>

            <p>
                <label for="image">Image</label>
                <input type="file" id="image" name="image">
                @if($product->image)
                    <img src="{{ asset('images/'.$product->image) }}" width="70">
                @endif
            </p>

            <button type="submit">Update Product</button>
        </form>
    </div>
</body>
</html>
