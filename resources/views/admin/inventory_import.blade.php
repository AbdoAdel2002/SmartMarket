<!DOCTYPE html>
<html>
<head>
    <title>Import Inventory</title>
    <meta charset="utf-8">
</head>
<body>
    <h1>Import Inventory</h1>
    <form action="{{ url('/legacy-admin/inventory/import') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="file" accept=".csv,.txt,text/csv" required />
        <button type="submit">Import</button>
    </form>
</body>
</html>
