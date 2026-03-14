@extends('layouts.app')

@section('content')
    {{-- 헤더 --}}
    <div class="text-center mb-10">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-800 tracking-tight">
            나만의 습관 체크리스트
        </h1>
        <p class="mt-2 text-lg text-indigo-500 font-semibold">21일 챌린지</p>
        <p class="mt-1 text-sm text-gray-400">{{ $today->format('Y년 m월 d일') }}</p>
    </div>

    {{-- 습관 추가 폼 --}}
    <form action="{{ route('habits.store') }}" method="POST"
          class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 sm:p-6 mb-8">
        @csrf
        <div class="flex flex-col sm:flex-row gap-3">
            <input type="text" name="name" required placeholder="새로운 습관을 입력하세요"
                   value="{{ old('name') }}"
                   class="flex-1 rounded-xl border-gray-200 bg-gray-50 px-4 py-3 text-gray-700
                          placeholder-gray-400 focus:border-indigo-400 focus:ring-indigo-300
                          focus:ring-2 focus:bg-white transition-all duration-200">
            <button type="submit"
                    class="bg-indigo-500 hover:bg-indigo-600 active:scale-95 text-white font-semibold
                           px-6 py-3 rounded-xl transition-all duration-200 shadow-sm hover:shadow-md
                           whitespace-nowrap">
                + 추가
            </button>
        </div>

        @error('name')
            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
        @enderror

        {{-- 색상 프리셋 --}}
        <input type="hidden" name="color" id="selected-color" value="{{ old('color', '#3B82F6') }}">
        <div class="flex items-center gap-2 mt-4">
            <span class="text-sm text-gray-400 mr-1">색상</span>
            @php
                $colors = [
                    '#3B82F6' => 'bg-blue-500',
                    '#10B981' => 'bg-emerald-500',
                    '#8B5CF6' => 'bg-violet-500',
                    '#F97316' => 'bg-orange-500',
                    '#EF4444' => 'bg-red-500',
                    '#EC4899' => 'bg-pink-500',
                ];
            @endphp
            @foreach($colors as $hex => $class)
                <button type="button"
                        onclick="selectColor('{{ $hex }}')"
                        data-color="{{ $hex }}"
                        class="color-btn w-8 h-8 rounded-full {{ $class }} transition-all duration-200
                               hover:scale-110 focus:outline-none
                               {{ $hex === '#3B82F6' ? 'ring-2 ring-offset-2 ring-gray-400 scale-110' : 'opacity-60 hover:opacity-100' }}">
                </button>
            @endforeach
        </div>
    </form>

    {{-- 습관 목록 --}}
    @forelse($habits as $habit)
        <div class="habit-card group bg-white rounded-2xl shadow-sm border border-gray-100 p-5 sm:p-6 mb-4
                    hover:shadow-md hover:border-gray-200 transition-all duration-300"
             data-habit-id="{{ $habit->id }}"
             data-color="{{ $habit->color }}">
            <div class="flex items-start gap-4">
                {{-- 체크박스 (AJAX) --}}
                <button type="button"
                        onclick="toggleCheck({{ $habit->id }})"
                        class="check-btn shrink-0 mt-0.5 w-10 h-10 rounded-xl border-2 flex items-center justify-center
                               transition-all duration-300 hover:scale-105 active:scale-95 cursor-pointer
                               {{ $habit->checked_today
                                   ? 'border-transparent text-white shadow-sm'
                                   : 'border-gray-300 hover:border-gray-400 text-transparent hover:text-gray-300' }}"
                        style="{{ $habit->checked_today ? 'background-color: ' . $habit->color : '' }}">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </button>

                {{-- 습관 정보 --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $habit->color }}"></span>
                        <h3 class="habit-name font-bold text-gray-800 truncate {{ $habit->checked_today ? 'line-through text-gray-400' : '' }}">
                            {{ $habit->name }}
                        </h3>
                        <span class="streak-badge text-sm font-semibold whitespace-nowrap transition-all duration-300
                                     {{ $habit->streak < 2 ? 'hidden' : '' }}"
                              style="color: {{ $habit->color }}">
                            🔥 <span class="streak-count">{{ $habit->streak }}</span>일 연속!
                        </span>
                    </div>

                    {{-- 21일 진행률 바 --}}
                    <div class="flex items-center gap-3">
                        <div class="flex-1 h-2.5 bg-gray-100 rounded-full overflow-hidden">
                            <div class="progress-bar h-full rounded-full transition-all duration-700 ease-out"
                                 style="width: {{ $habit->progress }}%; background-color: {{ $habit->color }}">
                            </div>
                        </div>
                        <span class="progress-text text-xs font-semibold tabular-nums shrink-0"
                              style="color: {{ $habit->color }}">
                            <span class="total-checks">{{ $habit->total_checks }}</span>/21일
                        </span>
                    </div>

                    <p class="challenge-complete text-xs font-semibold mt-1.5 text-emerald-500
                              {{ $habit->progress >= 100 ? '' : 'hidden' }}">
                        🎉 21일 챌린지 완료!
                    </p>

                    {{-- 최근 21일 미니 달력 --}}
                    <div class="flex gap-0.5 mt-3 recent-calendar">
                        @foreach($habit->recent_dates as $date => $checked)
                            <div class="w-2.5 h-2.5 rounded-sm transition-all duration-300
                                        {{ $checked ? '' : 'bg-gray-100' }}"
                                 style="{{ $checked ? 'background-color: ' . $habit->color : '' }}"
                                 data-date="{{ $date }}"
                                 title="{{ $date }}">
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- 삭제 버튼 --}}
                <form action="{{ route('habits.destroy', $habit) }}" method="POST"
                      onsubmit="return confirm('정말 삭제하시겠습니까?')"
                      class="shrink-0 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-8 h-8 rounded-lg text-gray-300 hover:text-red-400 hover:bg-red-50
                                   flex items-center justify-center transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div id="empty-state" class="text-center py-20">
            <div class="text-6xl mb-4">🌱</div>
            <p class="text-lg font-semibold text-gray-500">첫 습관을 추가해보세요!</p>
            <p class="text-sm text-gray-400 mt-1">21일 동안 꾸준히 실천하면 습관이 됩니다</p>
        </div>
    @endforelse

    <script>
        function selectColor(hex) {
            document.getElementById('selected-color').value = hex;
            document.querySelectorAll('.color-btn').forEach(btn => {
                if (btn.dataset.color === hex) {
                    btn.classList.add('ring-2', 'ring-offset-2', 'ring-gray-400', 'scale-110');
                    btn.classList.remove('opacity-60');
                } else {
                    btn.classList.remove('ring-2', 'ring-offset-2', 'ring-gray-400', 'scale-110');
                    btn.classList.add('opacity-60');
                }
            });
        }

        async function toggleCheck(habitId) {
            const card = document.querySelector(`.habit-card[data-habit-id="${habitId}"]`);
            const btn = card.querySelector('.check-btn');
            const color = card.dataset.color;

            // 버튼 비활성화 (중복 클릭 방지)
            btn.disabled = true;

            try {
                const res = await fetch(`/habits/${habitId}/toggle-check`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                });

                if (!res.ok) throw new Error('요청 실패');

                const data = await res.json();

                // 체크박스 UI 업데이트
                if (data.checked) {
                    btn.classList.remove('border-gray-300', 'hover:border-gray-400', 'text-transparent', 'hover:text-gray-300');
                    btn.classList.add('border-transparent', 'text-white', 'shadow-sm');
                    btn.style.backgroundColor = color;
                } else {
                    btn.classList.add('border-gray-300', 'hover:border-gray-400', 'text-transparent', 'hover:text-gray-300');
                    btn.classList.remove('border-transparent', 'text-white', 'shadow-sm');
                    btn.style.backgroundColor = '';
                }

                // 습관 이름 취소선
                const habitName = card.querySelector('.habit-name');
                if (data.checked) {
                    habitName.classList.add('line-through', 'text-gray-400');
                    habitName.classList.remove('text-gray-800');
                } else {
                    habitName.classList.remove('line-through', 'text-gray-400');
                    habitName.classList.add('text-gray-800');
                }

                // 연속 일수 업데이트
                const streakBadge = card.querySelector('.streak-badge');
                const streakCount = card.querySelector('.streak-count');
                if (data.streak >= 2) {
                    streakCount.textContent = data.streak;
                    streakBadge.classList.remove('hidden');
                } else {
                    streakBadge.classList.add('hidden');
                }

                // 진행률 바 업데이트
                const progressBar = card.querySelector('.progress-bar');
                const totalChecks = card.querySelector('.total-checks');
                progressBar.style.width = data.progress + '%';
                totalChecks.textContent = data.total_checks;

                // 챌린지 완료 메시지
                const completeMsg = card.querySelector('.challenge-complete');
                if (data.progress >= 100) {
                    completeMsg.classList.remove('hidden');
                } else {
                    completeMsg.classList.add('hidden');
                }

                // 미니 달력 업데이트
                const calendar = card.querySelector('.recent-calendar');
                const dots = calendar.querySelectorAll('div[data-date]');
                dots.forEach(dot => {
                    const date = dot.dataset.date;
                    if (data.recent_dates[date]) {
                        dot.style.backgroundColor = color;
                        dot.classList.remove('bg-gray-100');
                    } else {
                        dot.style.backgroundColor = '';
                        dot.classList.add('bg-gray-100');
                    }
                });

                // 체크 시 카드에 살짝 펄스 효과
                card.style.transform = 'scale(1.01)';
                setTimeout(() => { card.style.transform = ''; }, 200);

            } catch (err) {
                console.error('Toggle error:', err);
                alert('오류가 발생했습니다. 다시 시도해주세요.');
            } finally {
                btn.disabled = false;
            }
        }
    </script>
@endsection
