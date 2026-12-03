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
  <div class="container">
    <div class="hero-content">
      <p class="hero-kicker">UNOFFICIAL COMMUNITY — PHP KANSAI</p>
      <h1 class="hero-title">{site.name}</h1>
      <p class="hero-tagline">{site.tagline}</p>
      <p class="hero-description">{site.description}</p>

      <div class="hero-actions">
        <a href="#upcoming" class="btn-primary">
          募集中のイベントを見る
          <span class="meta-count" aria-hidden="true">({upcomingCount})</span>
          <span aria-hidden="true">→</span>
        </a>
        <a href="#past" class="btn-secondary">
          過去の開催実績
          <span class="meta-count" aria-hidden="true">({pastCount})</span>
        </a>
      </div>
    </div>
  </div>
</section>

<style>
  .hero {
    padding: 3.25rem 0 2.75rem;
    background: var(--color-bg);
    border-bottom: 1px solid var(--color-border);
  }

  .hero-content {
    max-width: 720px;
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
    max-width: 620px;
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

  .meta-count {
    font-family: var(--font-mono);
    font-size: 0.82em;
    opacity: 0.85;
  }

  @media (max-width: 640px) {
    .hero {
      padding: 2.5rem 0 2.25rem;
    }

    .btn-primary,
    .btn-secondary {
      width: 100%;
      justify-content: center;
    }
  }
</style>
