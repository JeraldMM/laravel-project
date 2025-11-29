<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Equipment Lending System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold">Equipment Lending System</h1>
                <ul class="flex space-x-6">
                    <li><a href="{{ route('borrowers.index') }}" class="hover:text-blue-200">Borrowers</a></li>
                    <li><a href="{{ route('equipment-records.index') }}" class="hover:text-blue-200">Equipment</a></li>
                    <li><a href="{{ route('lending-requests.index') }}" class="hover:text-blue-200">Requests</a></li>
                    <li><a href="{{ route('records.index') }}" class="hover:text-blue-200">Records</a></li>
                    <li><a href="{{ route('approvers.index') }}" class="hover:text-blue-200">Approvers</a></li>
                    <li><a href="{{ route('system-administrators.index') }}" class="hover:text-blue-200">Admins</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-8">
        @yield('content')
    </main>


</body>
</html>
