import Link from "next/link";

const GITHUB_URL = "https://github.com/matthewb2/c4board";

const features = [
  {
    title: "클릭 몇 번으로 설치 및 구축",
    description:
      "복잡한 설정 없이 웹 인스톨러와 기본 환경 구성만으로 게시판, 카테고리, 회원 기능을 갖춘 커뮤니티를 빠르게 열 수 있습니다.",
  },
  {
    title: "PHP & MariaDB 호스팅 호환",
    description:
      "PHP와 MariaDB를 지원하는 일반 웹호스팅·자체 서버 계정에 그대로 업로드하여 바로 운영할 수 있는 완성형 구조입니다.",
  },
  {
    title: "반응형 목록과 관리자 제어",
    description:
      "데스크톱과 모바일 화면에 맞춘 레이아웃, 게시글·카테고리 관리, 회원·관리자 기능을 하나의 보드로 통합했습니다.",
  },
];

const installSteps = [
  {
    step: "01",
    title: "PHP · MariaDB 계정 준비",
    desc: "PHP와 MariaDB가 지원되는 웹호스팅 또는 서버 계정에 파일과 데이터베이스를 준비합니다.",
  },
  {
    step: "02",
    title: "파일 업로드 및 DB 연결",
    desc: "c4board 파일을 웹 루트에 배치하고 MariaDB 접속 정보와 환경 설정을 반영합니다.",
  },
  {
    step: "03",
    title: "커뮤니티 운영 시작",
    desc: "게시판과 카테고리를 구성하고 회원·관리자 메뉴를 확인한 뒤 바로 커뮤니티를 운영합니다.",
  },
];

function GitHubIcon({ className = "h-4 w-4" }: { className?: string }) {
  return (
    <svg
      viewBox="0 0 24 24"
      fill="currentColor"
      aria-hidden="true"
      className={className}
    >
      <path
        fillRule="evenodd"
        clipRule="evenodd"
        d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"
      />
    </svg>
  );
}

export default function C4BoardLandingPage() {
  return (
    <div className="min-h-screen bg-slate-50 text-slate-900">
      {/* 상단 내비게이션 */}
      <header className="sticky top-0 z-20 border-b border-slate-200 bg-white/95 backdrop-blur">
        <div className="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6">
          <Link href="/" className="inline-flex items-center gap-2.5">
          <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36" fill="none">
  <defs>
    <linearGradient id="c4-grad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#FF512F" />
      <stop offset="100%" stop-color="#DD2476" />
    </linearGradient>
    <filter id="c4-shadow" x="-10%" y="-10%" width="120%" height="125%">
      <feDropShadow dx="0" dy="1" stdDeviation="1" flood-color="#000000" flood-opacity="0.08" />
    </filter>
  </defs>

  <rect width="36" height="36" rx="12" fill="url(#c4-grad)" filter="url(#c4-shadow)" />

  <text x="18" y="18" fill="#FFFFFF" font-family="ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, &#39;Segoe UI&#39;, Roboto, sans-serif" font-size="14" font-weight="800" text-anchor="middle" dominant-baseline="central">C4</text>
</svg>
            <span className="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-[#FF512F] to-[#DD2476] text-sm font-extrabold text-white shadow-sm">
              C4
            </span>
            <span className="text-xl font-extrabold tracking-tight text-slate-900">
              c4<span className="text-[#FF512F]">board</span>
            </span>
          </Link>

          <nav className="hidden items-center gap-6 text-sm font-medium text-slate-600 md:flex">
            <a href="#features" className="transition-colors hover:text-slate-900">
              주요 특징
            </a>
            <a href="#compatibility" className="transition-colors hover:text-slate-900">
              호환 환경
            </a>
            <a href="#install" className="transition-colors hover:text-slate-900">
              설치 절차
            </a>
          </nav>

          <div className="flex items-center gap-2.5">
            <a
              href={GITHUB_URL}
              target="_blank"
              rel="noopener noreferrer"
              className="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-100"
            >
              <GitHubIcon />
              <span>GitHub</span>
            </a>
            <a
              href="#compatibility"
              className="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-slate-800"
            >
              시작하기
            </a>
          </div>
        </div>
      </header>

      <main>
        {/* 히어로 섹션 */}
        <section className="border-b border-slate-200 bg-white">
          <div className="mx-auto grid max-w-6xl gap-10 px-4 py-16 sm:px-6 lg:grid-cols-12 lg:items-center lg:py-24">
            <div className="lg:col-span-7">
              <div className="inline-flex items-center gap-2 rounded-full border border-orange-200 bg-orange-50 px-3.5 py-1 text-xs font-bold text-[#E04324]">
                <span>PHP · MariaDB 지원 계정 설치형 완성형 보드</span>
              </div>

              <h1 className="mt-5 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-5xl sm:leading-[1.15]">
                클릭 몇 번으로 완성하는
                <span className="block text-[#FF512F]">커뮤니티 보드 C4Board</span>
              </h1>

              <p className="mt-5 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg">
                c4board는 별도의 복잡한 빌드 과정 없이{" "}
                <strong className="font-semibold text-slate-900">
                  PHP와 MariaDB를 지원하는 계정
                </strong>
                에 설치해 바로 사용할 수 있는 완성형 커뮤니티 보드입니다. 게시판 운영에
                필요한 핵심 기능을 한곳에 담아 누구나 빠르게 커뮤니티를 열 수 있습니다.
              </p>

              <div className="mt-8 flex flex-wrap items-center gap-3">
                <a
                  href="#install"
                  className="inline-flex items-center justify-center rounded-xl bg-[#FF512F] px-6 py-3.5 text-sm font-bold text-white shadow-sm transition-colors hover:bg-[#e54323]"
                >
                  설치 방법 보기
                </a>
                <a
                  href={GITHUB_URL}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-6 py-3.5 text-sm font-bold text-slate-700 transition-colors hover:bg-slate-50"
                >
                  <GitHubIcon />
                  <span>GitHub 저장소</span>
                </a>
              </div>

              <p className="mt-4 text-xs font-medium text-slate-500">
                - PHP 및 MariaDB 데이터베이스를 지원하는 웹호스팅·리눅스/윈도우 서버 계정에서 구동됩니다.
              </p>
            </div>

            {/* 우측 요약 카드 */}
            <div className="lg:col-span-5">
              <div className="rounded-2xl border border-slate-200 bg-slate-50 p-6 shadow-sm">
                <div className="flex items-center justify-between border-b border-slate-200 pb-4">
                  <div>
                    <p className="text-xs font-bold uppercase tracking-wider text-[#FF512F]">
                      DEPLOYMENT SPEC
                    </p>
                    <h2 className="mt-1 text-lg font-bold text-slate-900">
                      c4board 설치 요약
                    </h2>
                  </div>
                  <span className="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">
                    완성형 보드
                  </span>
                </div>

                <dl className="mt-5 space-y-4 text-sm">
                  <div className="flex items-start justify-between gap-4 border-b border-slate-200/80 pb-3">
                    <dt className="font-medium text-slate-500">지원 환경</dt>
                    <dd className="text-right font-semibold text-slate-900">
                      PHP 및 MariaDB 지원 계정
                    </dd>
                  </div>
                  <div className="flex items-start justify-between gap-4 border-b border-slate-200/80 pb-3">
                    <dt className="font-medium text-slate-500">구축 방식</dt>
                    <dd className="text-right font-semibold text-slate-900">
                      클릭 몇 번으로 초기 구성 완료
                    </dd>
                  </div>
                  <div className="flex items-start justify-between gap-4">
                    <dt className="font-medium text-slate-500">활용 목적</dt>
                    <dd className="text-right font-semibold text-slate-900">
                      커뮤니티·공지·회원 게시판
                    </dd>
                  </div>
                </dl>

                <div className="mt-6 rounded-xl bg-slate-900 p-4 text-xs leading-relaxed text-slate-200">
                  <span className="font-bold text-amber-400">안내:</span> PHP와
                  MariaDB를 지원하는 계정이 있다면 별도의 상용 SaaS 구독 없이
                  직접 설치하여 독립적인 커뮤니티를 운영할 수 있습니다.
                </div>
              </div>
            </div>
          </div>
        </section>

        {/* 주요 특징 */}
        <section id="features" className="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:py-20">
          <div className="max-w-2xl">
            <p className="text-xs font-bold uppercase tracking-wider text-[#FF512F]">
              KEY FEATURES
            </p>
            <h2 className="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
              커뮤니티 개설에 필요한 핵심을 갖춘 완성형 보드
            </h2>
            <p className="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
              초기 세팅 부담을 줄이고 실제 게시판 운영과 관리에 집중할 수 있도록 구성했습니다.
            </p>
          </div>

          <div className="mt-10 grid gap-6 md:grid-cols-3">
            {features.map((item) => (
              <div
                key={item.title}
                className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
              >
                <h3 className="text-lg font-bold text-slate-900">{item.title}</h3>
                <p className="mt-3 text-sm leading-relaxed text-slate-600">
                  {item.description}
                </p>
              </div>
            ))}
          </div>
        </section>

        {/* 호환 환경 강조 배너 */}
        <section
          id="compatibility"
          className="border-y border-slate-200 bg-white"
        >
          <div className="mx-auto max-w-6xl px-4 py-14 sm:px-6">
            <div className="rounded-2xl border border-slate-200 bg-slate-900 px-6 py-10 text-white sm:px-10">
              <div className="max-w-3xl">
                <span className="inline-block rounded-md bg-white/10 px-3 py-1 text-xs font-bold text-amber-300">
                  SERVER &amp; HOSTING GUIDE
                </span>
                <h2 className="mt-4 text-2xl font-extrabold tracking-tight sm:text-3xl">
                  PHP와 MariaDB를 지원하는 계정에 바로 설치할 수 있습니다
                </h2>
                <p className="mt-3 text-sm leading-relaxed text-slate-300 sm:text-base">
                  공용 웹호스팅 계정이나 직접 관리하는 서버 환경에서 PHP와 MariaDB
                  데이터베이스만 사용할 수 있다면 c4board를 설치해 커뮤니티를
                  구축할 수 있습니다.
                </p>
              </div>
            </div>
          </div>
        </section>

        {/* 설치 절차 */}
        <section id="install" className="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:py-20">
          <div className="max-w-2xl">
            <p className="text-xs font-bold uppercase tracking-wider text-[#FF512F]">
              QUICK SETUP
            </p>
            <h2 className="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
              클릭 몇 번으로 이어지는 간단한 설치 흐름
            </h2>
          </div>

          <div className="mt-10 grid gap-6 md:grid-cols-3">
            {installSteps.map((item) => (
              <div
                key={item.step}
                className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
              >
                <span className="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-orange-50 text-xs font-extrabold text-[#FF512F]">
                  {item.step}
                </span>
                <h3 className="mt-4 text-lg font-bold text-slate-900">{item.title}</h3>
                <p className="mt-2 text-sm leading-relaxed text-slate-600">{item.desc}</p>
              </div>
            ))}
          </div>
        </section>
      </main>

      {/* 푸터 */}
      <footer className="border-t border-slate-200 bg-white">
        <div className="mx-auto flex max-w-6xl flex-col items-start justify-between gap-4 px-4 py-8 text-sm text-slate-500 sm:flex-row sm:items-center sm:px-6">
          <p className="font-semibold text-slate-700">
            c4board — PHP &amp; MariaDB 지원 계정용 완성형 커뮤니티 보드
          </p>
          <div className="flex items-center gap-4 text-xs">
            <a
              href={GITHUB_URL}
              target="_blank"
              rel="noopener noreferrer"
              className="inline-flex items-center gap-1.5 font-semibold text-slate-700 transition-colors hover:text-slate-900"
            >
              <GitHubIcon />
              <span>GitHub</span>
            </a>
            <span>Built with Next.js &amp; Tailwind CSS</span>
          </div>
        </div>
      </footer>
    </div>
  );
}