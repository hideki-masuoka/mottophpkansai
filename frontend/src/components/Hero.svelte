<script lang="ts">
  import type { SiteConfig } from '../types';

  interface Props {
    site: SiteConfig;
    upcomingCount: number;
    pastCount: number;
  }

  let { site, upcomingCount, pastCount }: Props = $props();
</script>

<section id="top" class="hero">
  <div class="container hero-inner">
    <div class="hero-content">
      <p class="hero-pill">
        <span class="pill-dot" aria-hidden="true"></span>
        PHPカンファレンス関西 非公式コミュニティ
      </p>
      <h1 class="hero-title">{site.name}</h1>
      <p class="hero-tagline">{site.tagline}</p>
      <p class="hero-description">{site.description}</p>

      <div class="hero-actions">
        <a href="#upcoming" class="btn-primary">
          募集中のイベントを見る
          <span aria-hidden="true">→</span>
        </a>
        <a href="#past" class="btn-secondary">これまでの開催実績</a>
      </div>
    </div>

    <aside class="hero-stats" aria-label="イベント開催状況">
      <div class="stat-card stat-highlight">
        <span class="stat-label">現在募集中</span>
        <strong class="stat-value">{upcomingCount}<span class="stat-unit">件</span></strong>
        <span class="stat-note">PHPカンファレンス関西2026 関連</span>
      </div>
      <div class="stat-card">
        <span class="stat-label">これまでの開催</span>
        <strong class="stat-value">{pastCount}<span class="stat-unit">件</span></strong>
        <span class="stat-note">京都・神戸・大阪で開催</span>
      </div>
      <div class="stat-card">
        <span class="stat-label">参加資格</span>
        <strong class="stat-value">どなたでも</strong>
        <span class="stat-note">本編参加者以外も大歓迎！</span>
      </div>
    </aside>
  </div>
</section>

<style>
  .hero {
    position: relative;
    overflow: hidden;
    padding: 5rem 0 4.5rem;
    background:
      radial-gradient(circle at 12% 15%, rgba(99, 102, 241, 0.16), transparent 45%),
      radial-gradient(circle at 88% 20%, rgba(249, 115, 22, 0.14), transparent 42%),
      linear-gradient(180deg, #ffffff 0%, var(--color-bg) 100%);
    border-bottom: 1px solid var(--color-border);
  }

  .hero-inner {
    display: grid;
    grid-template-columns: 1.35fr 0.9fr;
    gap: 2.75rem;
    align-items: center;
  }

  .hero-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    margin: 0 0 1.15rem;
    padding: 0.4rem 0.9rem;
    border-radius: var(--radius-pill);
    background: var(--color-primary-light);
    color: var(--color-primary-dark);
    font-size: 0.85rem;
    font-weight: 700;
  }

  .pill-dot {
    width: 0.55rem;
    height: 0.55rem;
    border-radius: 50%;
    background: var(--color-accent);
  }

  .hero-title {
    margin: 0 0 0.75rem;
    font-family: var(--font-display);
    font-size: clamp(2.25rem, 5vw, 3.4rem);
    font-weight: 800;
    letter-spacing: -0.03em;
    line-height: 1.1;
    background: linear-gradient(
      125deg,
      var(--color-primary-dark) 0%,
      var(--color-primary) 55%,
      var(--color-accent) 100%
    );
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
  }

  .hero-tagline {
    margin: 0 0 1rem;
    font-size: clamp(1.15rem, 2.2vw, 1.4rem);
    font-weight: 800;
    color: var(--color-text);
    line-height: 1.45;
  }

  .hero-description {
    margin: 0 0 2rem;
    color: var(--color-text-muted);
    font-size: 1rem;
    max-width: 580px;
  }

  .hero-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.85rem;
  }

  .btn-primary,
  .btn-secondary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.85rem 1.5rem;
    border-radius: var(--radius-pill);
    font-weight: 700;
    font-size: 0.95rem;
    text-decoration: none;
    transition:
      transform 0.15s ease,
      box-shadow 0.15s ease,
      background-color 0.15s ease;
  }

  .btn-primary {
    background: linear-gradient(135deg, var(--color-primary), #6366f1);
    color: #ffffff;
    box-shadow: 0 10px 24px rgba(79, 70, 229, 0.28);
  }

  .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 28px rgba(79, 70, 229, 0.34);
  }

  .btn-secondary {
    background: var(--color-surface);
    color: var(--color-text);
    border: 1px solid var(--color-border);
  }

  .btn-secondary:hover {
    border-color: var(--color-primary);
    color: var(--color-primary);
    transform: translateY(-1px);
  }

  .hero-stats {
    display: grid;
    gap: 0.9rem;
  }

  .stat-card {
    display: flex;
    flex-direction: column;
    gap: 0.15rem;
    padding: 1.2rem 1.4rem;
    border-radius: var(--radius-md);
    background: var(--color-surface);
    border: 1px solid var(--color-border);
    box-shadow: var(--shadow-sm);
  }

  .stat-highlight {
    border-color: rgba(79, 70, 229, 0.3);
    background: linear-gradient(135deg, #ffffff 0%, var(--color-primary-light) 100%);
    box-shadow: var(--shadow-md);
  }

  .stat-label {
    font-size: 0.8rem;
    font-weight: 700;
    color: var(--color-text-subtle);
  }

  .stat-value {
    font-family: var(--font-display);
    font-size: 1.75rem;
    font-weight: 800;
    line-height: 1.2;
    color: var(--color-text);
  }

  .stat-unit {
    font-size: 0.95rem;
    font-weight: 700;
    margin-left: 0.15rem;
  }

  .stat-note {
    font-size: 0.82rem;
    color: var(--color-text-muted);
  }

  @media (max-width: 860px) {
    .hero {
      padding: 3.5rem 0 3.25rem;
    }

    .hero-inner {
      grid-template-columns: 1fr;
      gap: 2rem;
    }

    .hero-stats {
      grid-template-columns: repeat(3, 1fr);
    }
  }

  @media (max-width: 600px) {
    .hero-stats {
      grid-template-columns: 1fr;
    }
  }
</style>
