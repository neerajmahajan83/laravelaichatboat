<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel OpenAI App</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="{{ asset('css/chat.css') }}">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-2xl bg-white rounded-lg shadow-md p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">Ask AI Anything</h1>
        
        <form action="{{ route('chat.generate') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="prompt" class="block text-sm font-medium text-gray-700">Your Prompt:</label>
                <textarea name="prompt" id="prompt" rows="4" required
                    class="mt-1 block w-full p-3 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                    placeholder="Type your message here..."></textarea>
            </div>
            <p>&nbsp;</p>
            
            <button type="submit" 
                class="btn-submit primary-button w-full bg-indigo-600 text-white font-semibold py-2 px-4 rounded-md hover:bg-indigo-700 transition">
                Submit to AI.....
            </button>
        </form>

        @if($response)
            <div class="mt-6 p-4 bg-gray-50 border-l-4 border-indigo-500 rounded">
                <h3 class="text-sm font-semibold text-gray-700 mb-2">AI Response:</h3>
                <p class="text-gray-800 whitespace-pre-wrap">{{ $response }}</p>
            </div>
        @endif
    </div>

</body>
</html>