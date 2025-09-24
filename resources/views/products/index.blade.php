<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 26px;
            color: #333;
        }

        a.add-btn {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 15px;
            background: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            transition: background 0.3s ease;
        }
        a.add-btn:hover {
            background: #0056b3;
        }

        .success {
            background: #e6ffed;
            border: 1px solid #b3f0c2;
            color: #2e7d32;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 6px;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #007bff;
            color: #fff;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        tr:hover {
            background: #f1f5ff;
        }

        img {
            border-radius: 4px;
            border: 1px solid #ddd;
        }

        .actions a,
        .actions button {
            margin-right: 5px;
            padding: 6px 10px;
            font-size: 13px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .actions a {
            background: #ffc107;
            color: #000;
        }
        .actions a:hover {
            background: #e0a800;
        }

        .actions button {
            background: #dc3545;
            color: #fff;
        }
        .actions button:hover {
            background: #b02a37;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Products</h1>

        <a href="{{ route('products.create') }}" class="add-btn">+ Add Product</a>

        @if(session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        <table>
            <tr>
                <th>ID</th><th>Name</th><th>Price</th><th>Image</th><th>Actions</th>
            </tr>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>${{ $product->price }}</td>
                <td>
                    @if($product->image)
                        <img src="{{ asset('images/'.$product->image) }}" width="50">
                    @endif
                </td>
                <td class="actions">
                    <a href="{{ route('products.edit', $product->id) }}">Edit</a>
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Delete this product?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</body>
</html>
