@props([
    'headers' => [],
    'rows' => [],
])

@php
    $headersWithActions = [...$headers, 'إجراءات'];
@endphp

<div class="overflow-x-auto bg-white rounded-2xl shadow-xl p-5 border-2 border-blue-500">
    <table class="w-full border-collapse text-gray-700 text-sm">
        <thead class="bg-blue-50 text-blue-700">
            <tr>
                @foreach ($headersWithActions as $header)
                    <th class="py-3 px-4 border border-blue-200 font-semibold text-center">{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr class="hover:bg-blue-50 transition">
                    @foreach ($row as $cell)
                        <td class="py-3 px-4 text-center border border-blue-100">{{ $cell }}</td>
                    @endforeach
                    <td class="py-3 px-4 text-center border border-blue-100 space-x-1">
                        <a href="#" class="text-blue-600 hover:text-blue-800" title="عرض">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="#" class="text-green-600 hover:text-green-800" title="تعديل">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="#" onclick="return confirm('هل أنت متأكد؟')" class="text-red-600 hover:text-red-800" title="حذف">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headersWithActions) }}" class="text-center py-4 text-blue-400 border border-blue-200">
                        لا توجد بيانات لعرضها.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
