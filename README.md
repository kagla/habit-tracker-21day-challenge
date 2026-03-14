# 나만의 습관 체크리스트 - 21일 챌린지

21일 동안 꾸준히 실천하면 습관이 됩니다. Laravel 12 기반의 습관 트래커 웹 애플리케이션입니다.

## 주요 기능

- 습관 추가/삭제 (6가지 프리셋 색상 선택)
- 오늘 체크/언체크 토글 (AJAX, 새로고침 없음)
- 연속 달성 일수 자동 계산 (🔥 N일 연속!)
- 21일 챌린지 진행률 바
- 최근 21일 미니 달력
- 모바일 반응형 디자인

## 기술 스택

- PHP 8.4 / Laravel 12
- SQLite
- Tailwind CSS
- Vite

## 설치 방법

### 1. 저장소 클론

```bash
git clone https://github.com/kagla/habit-tracker-21day-challenge.git
cd habit-tracker-21day-challenge
```

### 2. PHP 의존성 설치

```bash
composer install
```

### 3. 환경 설정

```bash
cp .env.example .env
php artisan key:generate
```

### 4. 데이터베이스 생성 및 마이그레이션

```bash
touch database/database.sqlite
php artisan migrate
```

### 5. 프론트엔드 빌드

```bash
npm install
npm run build
```

### 6. 서버 실행

```bash
php artisan serve
```

브라우저에서 http://localhost:8000 에 접속합니다.

## 사용 방법

1. **습관 추가** — 상단 입력 필드에 습관 이름을 입력하고, 색상을 선택한 뒤 `+ 추가` 버튼을 클릭합니다.
2. **오늘 체크** — 습관 카드 왼쪽의 체크박스를 클릭하면 오늘 날짜로 기록됩니다.
3. **체크 해제** — 이미 체크된 체크박스를 다시 클릭하면 기록이 삭제됩니다.
4. **습관 삭제** — 카드에 마우스를 올리면 나타나는 휴지통 아이콘을 클릭합니다.
5. **진행 확인** — 진행률 바와 미니 달력으로 21일 챌린지 현황을 확인합니다.

## 개발 모드

프론트엔드를 실시간으로 수정하려면 별도 터미널에서 Vite 개발 서버를 실행합니다.

```bash
npm run dev
```
