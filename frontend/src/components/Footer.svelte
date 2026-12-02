<script lang="ts">
  import type { TechStackItem } from '../types';

  interface Props {
    siteName: string;
    techStack: TechStackItem[];
  }

  let { siteName, techStack }: Props = $props();
</script>

<footer class="site-footer">
  <div class="container footer-stack">
    {#if techStack.length > 0}
      <div class="tech-row" aria-label="使用技術スタック">
        <span class="tech-label">Built with</span>
        <ul class="tech-list">
          {#each techStack as item (item.name)}
            <li>
              <a href={item.url} target="_blank" rel="noopener noreferrer" class="tech-chip">
                {item.name}
              </a>
            </li>
          {/each}
        </ul>
      </div>
    {/if}

    <div class="footer-inner">
      <p class="footer-brand">{siteName}</p>
      <p class="footer-copy">&copy; {new Date().getFullYear()} {siteName} Community</p>
    </div>
  </div>
</footer>

<style>
  .site-footer {
    padding: 2.25rem 0 2.75rem;
    border-top: 1px solid var(--color-border);
    background: var(--color-surface);
  }

  .footer-stack {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
  }

  .tech-row {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.65rem 0.85rem;
    padding-bottom: 1.35rem;
    border-bottom: 1px solid var(--color-border);
  }

  .tech-label {
    font-family: var(--font-display);
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--color-text-subtle);
  }

  .tech-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.45rem;
    list-style: none;
    margin: 0;
    padding: 0;
  }

  .tech-chip {
    display: inline-flex;
    align-items: center;
    padding: 0.28rem 0.72rem;
    border-radius: var(--radius-pill);
    border: 1px solid var(--color-border);
    background: var(--color-bg);
    color: var(--color-text-muted);
    text-decoration: none;
    font-family: var(--font-display);
    font-size: 0.8rem;
    font-weight: 600;
    transition:
      border-color 0.15s ease,
      background-color 0.15s ease,
      color 0.15s ease;
  }

  .tech-chip:hover {
    border-color: var(--color-primary);
    background: var(--color-primary-light);
    color: var(--color-primary-dark);
  }

  .footer-inner {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
  }

  .footer-brand {
    margin: 0;
    font-family: var(--font-display);
    font-weight: 800;
    color: var(--color-text);
  }

  .footer-copy {
    margin: 0;
    font-size: 0.85rem;
    color: var(--color-text-subtle);
  }
</style>
