<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hybrid API Response</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }
        pre { background: #1f2937; color: #a5b4fc; padding: 1.5rem; border-radius: 0.5rem; overflow-x: auto; }
    </style>
</head>
<body class="p-8">
    <div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow-lg border border-gray-100">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Hybrid API View</h1>
        
        @if(isset($intendedView))
        <div class="mb-6 p-4 bg-amber-50 border-l-4 border-amber-400 text-amber-700 rounded">
            <strong>Notice:</strong> This is a generic fallback view. The intended view <code class="bg-amber-100 px-1 rounded">{{ $intendedView }}</code> was not found.
        </div>
        @endif

        <h2 class="text-xl font-semibold text-gray-700 mb-4">Response Data:</h2>
        
        <pre class="text-sm shadow-inner"><code>@php
            echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        @endphp</code></pre>
        
        <div class="mt-8 pt-6 border-t border-gray-100 text-sm text-gray-500">
            Rendered by HybridResponseMiddleware
        </div>
    </div>
</body>
</html>
