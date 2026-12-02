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
      <a href="#upcoming" class="nav-link">
        募集中
        {#if upcomingCount > 0}
          <span class="nav-badge">{upcomingCount}</span>
        {/if}
      </a>
      <a href="#about" class="nav-link">コミュニティ</a>
      <a href="#past" class="nav-link">過去のイベント</a>
      <a href="#contact" class="nav-cta">お問い合わせ</a>
    </nav>
  </div>
</header>

<style>
  .site-header {
    position: sticky;
    top: 0;
    z-index: 50;
    background: rgba(250, 250, 255, 0.88);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid var(--color-border);
  }

  .header-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    min-height: 4.25rem;
  }

  .brand {
    display: inline-flex;
    align-items: center;
    gap: 0.65rem;
    text-decoration: none;
    font-family: var(--font-display);
    font-weight: 800;
    font-size: 1.1rem;
    letter-spacing: -0.02em;
  }

  .brand-mark {
    display: grid;
    place-items: center;
    width: 2rem;
    height: 2rem;
    border-radius: 10px;
    background: linear-gradient(135deg, var(--color-primary), var(--color-accent));
    color: #ffffff;
    font-size: 0.95rem;
    box-shadow: var(--shadow-sm);
  }

  .nav {
    display: flex;
    align-items: center;
    gap: 0.35rem;
    flex-wrap: wrap;
  }

  .nav-link {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.45rem 0.75rem;
    border-radius: var(--radius-pill);
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 600;
    color: var(--color-text-muted);
    transition:
      background-color 0.15s ease,
      color 0.15s ease;
  }

  .nav-link:hover {
    background: var(--color-primary-light);
    color: var(--color-primary);
  }

  .nav-badge {
    display: inline-grid;
    place-items: center;
    min-width: 1.25rem;
    height: 1.25rem;
    padding: 0 0.35rem;
    border-radius: var(--radius-pill);
    background: var(--color-accent);
    color: #ffffff;
    font-size: 0.72rem;
    font-weight: 800;
  }

  .nav-cta {
    margin-left: 0.25rem;
    padding: 0.48rem 1rem;
    border-radius: var(--radius-pill);
    background: var(--color-primary);
    color: #ffffff;
    text-decoration: none;
    font-size: 0.88rem;
    font-weight: 700;
    transition:
      background-color 0.15s ease,
      transform 0.15s ease;
  }

  .nav-cta:hover {
    background: var(--color-primary-dark);
    transform: translateY(-1px);
  }

  @media (max-width: 640px) {
    .nav-link {
      font-size: 0.82rem;
      padding: 0.35rem 0.55rem;
    }

    .nav-cta {
      display: none;
    }
  }
</style>
