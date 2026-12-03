<script lang="ts">
  import type { EventContributor } from '../types';

  interface Props {
    label: string;
    items: EventContributor[];
    variant: 'sponsor' | 'supporter';
  }

  let { label, items, variant }: Props = $props();

  let brokenImages = $state<Record<number, boolean>>({});

  function initialOf(name: string): string {
    const trimmed = name.trim();
    return trimmed ? Array.from(trimmed)[0].toUpperCase() : '?';
  }

  function handleImageError(index: number): void {
    brokenImages = { ...brokenImages, [index]: true };
  }
</script>

{#if items.length > 0}
  <div class="contributor-group" class:is-sponsor={variant === 'sponsor'}>
    <p class="contributor-label">{label}</p>
    <ul class="contributor-list" aria-label={label}>
      {#each items as item, index (`${item.name}-${index}`)}
        {@const showImage = Boolean(item.iconUrl) && !brokenImages[index]}
        <li class="contributor-item">
          {#if item.url}
            <a
              href={item.url}
              target="_blank"
              rel="noopener noreferrer"
              class="contributor-badge"
              class:is-sponsor={variant === 'sponsor'}
              class:is-supporter={variant === 'supporter'}
              title={item.name}
              aria-label={item.name}
              data-tooltip={item.name}
            >
              {#if showImage && item.iconUrl}
                <img
                  src={item.iconUrl}
                  alt={item.name}
                  loading="lazy"
                  decoding="async"
                  onerror={() => handleImageError(index)}
                />
              {:else}
                <span class="initial" aria-hidden="true">{initialOf(item.name)}</span>
              {/if}
            </a>
          {:else}
            <span
              class="contributor-badge is-static"
              class:is-sponsor={variant === 'sponsor'}
              class:is-supporter={variant === 'supporter'}
              title={item.name}
              aria-label={item.name}
              data-tooltip={item.name}
            >
              {#if showImage && item.iconUrl}
                <img
                  src={item.iconUrl}
                  alt={item.name}
                  loading="lazy"
                  decoding="async"
                  onerror={() => handleImageError(index)}
                />
              {:else}
                <span class="initial" aria-hidden="true">{initialOf(item.name)}</span>
              {/if}
            </span>
          {/if}
        </li>
      {/each}
    </ul>
  </div>
{/if}

<style>
  .contributor-group {
    display: flex;
    flex-direction: column;
    gap: 0.45rem;
  }

  .contributor-label {
    margin: 0;
    font-size: 0.74rem;
    font-weight: 700;
    color: var(--color-text-subtle);
    letter-spacing: 0.03em;
  }

  .contributor-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    list-style: none;
    margin: 0;
    padding: 0;
  }

  .contributor-item {
    position: relative;
  }

  .contributor-badge {
    position: relative;
    display: inline-grid;
    place-items: center;
    border: 1px solid var(--color-border);
    background: var(--color-bg);
    color: var(--color-primary-dark);
    text-decoration: none;
    transition:
      transform 0.15s ease,
      border-color 0.15s ease,
      box-shadow 0.15s ease;
  }

  .contributor-badge.is-sponsor {
    width: 2.75rem;
    height: 2.75rem;
    border-radius: 10px;
    background: var(--color-surface);
  }

  .contributor-badge.is-supporter {
    width: 2.25rem;
    height: 2.25rem;
    border-radius: 50%;
  }

  a.contributor-badge:hover {
    transform: translateY(-2px);
    border-color: var(--color-primary);
    box-shadow: var(--shadow-sm);
  }

  .contributor-badge img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: inherit;
    display: block;
  }

  .contributor-badge.is-sponsor img {
    object-fit: contain;
    padding: 0.2rem;
  }

  .initial {
    font-family: var(--font-display);
    font-size: 0.85rem;
    font-weight: 800;
    line-height: 1;
  }

  .contributor-badge::after {
    content: attr(data-tooltip);
    position: absolute;
    left: 50%;
    bottom: calc(100% + 6px);
    transform: translateX(-50%) translateY(4px);
    padding: 0.25rem 0.55rem;
    border-radius: 6px;
    background: var(--color-text);
    color: #ffffff;
    font-size: 0.72rem;
    font-weight: 600;
    white-space: nowrap;
    pointer-events: none;
    opacity: 0;
    transition:
      opacity 0.15s ease,
      transform 0.15s ease;
    z-index: 20;
  }

  .contributor-badge:hover::after,
  .contributor-badge:focus-visible::after {
    opacity: 1;
    transform: translateX(-50%) translateY(0);
  }
</style>
