<!DOCTYPE html>
<html>
<head>
    <title>Import Products</title>
    <meta charset="utf-8">
</head>
<body>
    <h1>Import Products</h1>
    <form action="{{ url('/legacy-admin/products/import') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="file" accept=".csv,.txt,text/csv" required />
        <button type="submit">Import</button>
    </form>
</body>
 </html>
