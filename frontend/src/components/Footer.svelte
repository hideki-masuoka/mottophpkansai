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
    padding: 2rem 0 2.5rem;
    border-top: 1px solid var(--color-border);
    background: var(--color-bg);
  }

  .footer-stack {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
  }

  .tech-row {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.6rem 0.75rem;
    padding-bottom: 1.25rem;
    border-bottom: 1px solid var(--color-border);
  }

  .tech-label {
    font-family: var(--font-mono);
    font-size: 0.75rem;
    font-weight: 500;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--color-text-subtle);
  }

  .tech-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.4rem;
    list-style: none;
    margin: 0;
    padding: 0;
  }

  .tech-chip {
    display: inline-flex;
    align-items: center;
    padding: 0.2rem 0.55rem;
    border-radius: var(--radius-sm);
    border: 1px solid var(--color-border);
    background: var(--color-surface-muted);
    color: var(--color-text-muted);
    text-decoration: none;
    font-family: var(--font-mono);
    font-size: 0.76rem;
    font-weight: 500;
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
    font-size: 0.92rem;
    font-weight: 700;
    color: var(--color-text);
  }

  .footer-copy {
    margin: 0;
    font-family: var(--font-mono);
    font-size: 0.78rem;
    color: var(--color-text-subtle);
  }
</style>
