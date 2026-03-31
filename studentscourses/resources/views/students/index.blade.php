<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة الطلبة</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen p-8">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-3xl font-bold text-center mb-6 text-green-600">قائمة الطلبة</h1>
        <div class="mb-4">
            <a href="{{ route('students.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded mr-2">إضافة طالب</a>
            <a href="{{ route('courses.index') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">قائمة الدورات</a>
        </div>
        <hr class="mb-4">
        <div class="space-y-4">
            @foreach($students as $student)
                <div class="bg-gray-50 p-4 rounded-lg border flex justify-between items-center">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800">{{ $student->name }}</h2>
                        <p class="text-gray-600">{{ $student->email }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500">الدورة: {{ $student->course->name }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>