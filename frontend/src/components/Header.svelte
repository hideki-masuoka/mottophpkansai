<script lang="ts">
  interface Props {
    siteName: string;
    upcomingCount: number;
  }

  let { siteName, upcomingCount }: Props = $props();
</script>

<header class="site-header">
  <div class="container header-inner">
    <a href="#top" class="brand">
      <span class="brand-mark" aria-hidden="true">M</span>
      <span class="brand-name">{siteName}</span>
    </a>

    <nav class="nav" aria-label="メインナビゲーション">
      <a href="/news" class="nav-link">お知らせ</a>
      <a href="#upcoming" class="nav-link">
        募集中
        {#if upcomingCount > 0}
          <span class="nav-count">{upcomingCount}</span>
        {/if}
      </a>
      <a href="#past" class="nav-link">過去のイベント</a>
      <a href="#gallery" class="nav-link">開催の様子</a>
      <a href="#about" class="nav-link">概要</a>
      <a href="#contact" class="nav-cta">お問い合わせ</a>
    </nav>
  </div>
</header>

<style>
  .site-header {
    position: sticky;
    top: 0;
    z-index: 50;
    background: rgba(255, 255, 255, 0.94);
    backdrop-filter: blur(8px);
    border-bottom: 1px solid var(--color-border);
  }

  .header-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    min-height: 3.75rem;
  }

  .brand {
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    text-decoration: none;
    font-family: var(--font-display);
    font-weight: 700;
    font-size: 1rem;
    letter-spacing: -0.02em;
    color: var(--color-text);
  }

  .brand-mark {
    display: grid;
    place-items: center;
    width: 1.75rem;
    height: 1.75rem;
    border-radius: var(--radius-sm);
    background: var(--color-primary);
    color: #ffffff;
    font-family: var(--font-mono);
    font-size: 0.85rem;
    font-weight: 600;
  }

  .nav {
    display: flex;
    align-items: center;
    gap: 0.25rem;
    flex-wrap: wrap;
  }

  .nav-link {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.4rem 0.65rem;
    border-radius: var(--radius-sm);
    text-decoration: none;
    font-size: 0.86rem;
    font-weight: 500;
    color: var(--color-text-muted);
    transition:
      background-color 0.15s ease,
      color 0.15s ease;
  }

  .nav-link:hover {
    background: var(--color-surface-muted);
    color: var(--color-text);
  }

  .nav-count {
    display: inline-grid;
    place-items: center;
    min-width: 1.2rem;
    height: 1.2rem;
    padding: 0 0.3rem;
    border-radius: var(--radius-sm);
    background: var(--color-primary-light);
    color: var(--color-primary-dark);
    font-family: var(--font-mono);
    font-size: 0.72rem;
    font-weight: 600;
  }

  .nav-cta {
    margin-left: 0.35rem;
    padding: 0.42rem 0.85rem;
    border-radius: var(--radius-sm);
    border: 1px solid var(--color-border-strong);
    background: var(--color-surface);
    color: var(--color-text);
    text-decoration: none;
    font-size: 0.84rem;
    font-weight: 600;
    transition:
      border-color 0.15s ease,
      color 0.15s ease,
      background-color 0.15s ease;
  }

  .nav-cta:hover {
    border-color: var(--color-primary);
    color: var(--color-primary);
    background: var(--color-primary-light);
  }

  @media (max-width: 640px) {
    .nav-link {
      font-size: 0.8rem;
      padding: 0.35rem 0.5rem;
    }

    .nav-cta {
      display: none;
    }
  }
</style>
