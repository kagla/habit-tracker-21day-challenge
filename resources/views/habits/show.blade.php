@extends('layouts.app')

@section('content')
    <div class="flex items-center gap-3 mb-6">
        <span class="w-5 h-5 rounded-full inline-block" style="background-color: {{ $habit->color }}"></span>
        <h1 class="text-2xl font-bold text-gray-800">{{ $habit->name }}</h1>
    </div>

    {{-- 오늘 체크 --}}
    @php
        $todayLog = $habit->logs->firstWhere('checked_date', today()->format('Y-m-d'));
    @endphp
    <div class="bg-white rounded-lg shadow-sm border p-5 mb-6">
        <h2 class="font-semibold text-gray-700 mb-3">오늘 ({{ today()->format('Y년 m월 d일') }})</h2>
        <form action="{{ route('habits.toggle', $habit) }}" method="POST" class="flex items-center gap-3">
            @csrf
            <input type="hidden" name="checked_date" value="{{ today()->format('Y-m-d') }}">
            <input type="text" name="note" placeholder="메모 (선택사항)"
                   value="{{ $todayLog?->note }}"
                   class="flex-1 border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
            <button type="submit"
                    class="px-4 py-2 rounded-lg text-white transition {{ $todayLog ? 'bg-red-400 hover:bg-red-500' : 'bg-green-500 hover:bg-green-600' }}">
                {{ $todayLog ? '체크 해제' : '체크!' }}
            </button>
        </form>
    </div>

    {{-- 기록 목록 --}}
    <div class="bg-white rounded-lg shadow-sm border p-5">
        <h2 class="font-semibold text-gray-700 mb-3">기록</h2>
        @forelse($habit->logs as $log)
            <div class="flex items-center justify-between py-2 border-b last:border-b-0">
                <div>
                    <span class="font-medium text-gray-800">{{ $log->checked_date->format('Y-m-d') }}</span>
                    @if($log->note)
                        <span class="text-gray-500 ml-2">- {{ $log->note }}</span>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-gray-400">아직 기록이 없습니다.</p>
        @endforelse
    </div>

    <div class="mt-4">
        <a href="{{ route('habits.index') }}" class="text-blue-500 hover:underline">&larr; 목록으로</a>
    </div>
@endsection
