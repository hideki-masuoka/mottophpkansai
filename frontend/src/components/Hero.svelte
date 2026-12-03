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
      <p class="hero-kicker">UNOFFICIAL COMMUNITY — PHP KANSAI</p>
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
    padding: 3.5rem 0 3.25rem;
    background: var(--color-bg);
    border-bottom: 1px solid var(--color-border);
  }

  .hero-inner {
    display: grid;
    grid-template-columns: 1.35fr 0.85fr;
    gap: 2.5rem;
    align-items: center;
  }

  .hero-kicker {
    margin: 0 0 0.75rem;
    font-family: var(--font-mono);
    font-size: 0.75rem;
    font-weight: 500;
    letter-spacing: 0.08em;
    color: var(--color-primary);
  }

  .hero-title {
    margin: 0 0 0.5rem;
    font-family: var(--font-display);
    font-size: clamp(2rem, 4.2vw, 2.75rem);
    font-weight: 700;
    letter-spacing: -0.03em;
    line-height: 1.15;
    color: var(--color-text);
  }

  .hero-tagline {
    margin: 0 0 0.75rem;
    font-size: clamp(1.05rem, 1.8vw, 1.25rem);
    font-weight: 600;
    color: var(--color-text);
    line-height: 1.45;
  }

  .hero-description {
    margin: 0 0 1.65rem;
    max-width: 600px;
    color: var(--color-text-muted);
    font-size: 0.95rem;
    line-height: 1.7;
  }

  .hero-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
  }

  .btn-primary,
  .btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.65rem 1.15rem;
    border-radius: var(--radius-sm);
    font-size: 0.9rem;
    font-weight: 600;
    text-decoration: none;
    transition:
      background-color 0.15s ease,
      border-color 0.15s ease,
      color 0.15s ease;
  }

  .btn-primary {
    background: var(--color-primary);
    border: 1px solid var(--color-primary);
    color: #ffffff;
  }

  .btn-primary:hover {
    background: var(--color-primary-dark);
    border-color: var(--color-primary-dark);
  }

  .btn-secondary {
    background: var(--color-surface);
    border: 1px solid var(--color-border-strong);
    color: var(--color-text);
  }

  .btn-secondary:hover {
    border-color: var(--color-primary);
    color: var(--color-primary);
    background: var(--color-primary-light);
  }

  .hero-stats {
    display: grid;
    gap: 0.75rem;
  }

  .stat-card {
    display: flex;
    flex-direction: column;
    gap: 0.18rem;
    padding: 1rem 1.15rem;
    border-radius: var(--radius-md);
    background: var(--color-surface);
    border: 1px solid var(--color-border);
  }

  .stat-highlight {
    background: var(--color-primary-light);
    border-color: rgba(79, 91, 147, 0.3);
    border-left: 3px solid var(--color-primary);
  }

  .stat-label {
    font-size: 0.76rem;
    font-weight: 600;
    color: var(--color-text-subtle);
  }

  .stat-highlight .stat-label {
    color: var(--color-primary-dark);
  }

  .stat-value {
    font-family: var(--font-display);
    font-size: 1.55rem;
    font-weight: 700;
    line-height: 1.2;
    letter-spacing: -0.02em;
    color: var(--color-text);
  }

  .stat-highlight .stat-value {
    color: var(--color-primary-dark);
  }

  .stat-unit {
    margin-left: 0.15rem;
    font-size: 0.9rem;
    font-weight: 600;
  }

  .stat-note {
    font-size: 0.8rem;
    color: var(--color-text-muted);
  }

  @media (max-width: 820px) {
    .hero-inner {
      grid-template-columns: 1fr;
      gap: 2rem;
    }

    .hero-stats {
      grid-template-columns: repeat(3, minmax(0, 1fr));
    }
  }

  @media (max-width: 640px) {
    .hero {
      padding: 2.5rem 0 2.25rem;
    }

    .hero-stats {
      grid-template-columns: 1fr;
    }

    .btn-primary,
    .btn-secondary {
      width: 100%;
      justify-content: center;
    }
  }
</style>
