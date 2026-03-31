<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة الدورات</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen p-8">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-3xl font-bold text-center mb-6 text-blue-600">قائمة الدورات</h1>
        <div class="mb-4">
            <a href="{{ route('courses.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mr-2">إضافة دورة</a>
            <a href="{{ route('students.index') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">قائمة الطلبة</a>
        </div>
        <hr class="mb-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($courses as $course)
                <div class="bg-gray-50 p-4 rounded-lg border">
                    <h2 class="text-xl font-semibold text-gray-800">{{ $course->name }}</h2>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>