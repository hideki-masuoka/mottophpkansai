<script lang="ts">
  import type { GalleryPhoto, PhotoGalleryConfig } from '../types';

  interface Props {
    galleryConfig?: PhotoGalleryConfig | null;
    photos?: GalleryPhoto[];
  }

  let { galleryConfig = null, photos = [] }: Props = $props();

  let activeIndex = $state<number | null>(null);

  const activePhoto = $derived(
    activeIndex !== null && photos[activeIndex] ? photos[activeIndex] : null,
  );

  function openLightbox(index: number): void {
    activeIndex = index;
  }

  function closeLightbox(): void {
    activeIndex = null;
  }

  function showPrev(): void {
    if (activeIndex === null || photos.length === 0) return;
    activeIndex = (activeIndex - 1 + photos.length) % photos.length;
  }

  function showNext(): void {
    if (activeIndex === null || photos.length === 0) return;
    activeIndex = (activeIndex + 1) % photos.length;
  }

  function handleWindowKeydown(event: KeyboardEvent): void {
    if (activeIndex === null) return;
    if (event.key === 'Escape') {
      closeLightbox();
    } else if (event.key === 'ArrowLeft') {
      showPrev();
    } else if (event.key === 'ArrowRight') {
      showNext();
    }
  }
</script>

<svelte:window onkeydown={handleWindowKeydown} />

{#if photos.length > 0 || galleryConfig?.albumUrl}
  <section id="gallery" class="section gallery-section">
    <div class="container">
      <div class="section-header gallery-header">
        <div>
          <p class="section-index">03</p>
          <h2 class="section-title">開催の様子</h2>
          <p class="section-lead">
            これまでのイベントで撮影された会場の雰囲気や交流の様子をまとめています。
          </p>
        </div>

        {#if photos.length > 0 && galleryConfig?.albumUrl}
          <a
            href={galleryConfig.albumUrl}
            target="_blank"
            rel="noopener noreferrer"
            class="gallery-album-link"
          >
            Google フォトですべて見る
            <span aria-hidden="true">↗</span>
          </a>
        {/if}
      </div>

      {#if photos.length > 0}
        <div class="photo-grid">
          {#each photos as photo, index (photo.id)}
            <button
              type="button"
              class="photo-item"
              onclick={() => openLightbox(index)}
              aria-label={`写真を拡大表示: ${photo.name}`}
            >
              <img src={photo.imageUrl} alt={photo.name} loading="lazy" decoding="async" />
            </button>
          {/each}
        </div>
      {:else if galleryConfig?.albumUrl}
        <div class="gallery-fallback">
          <div class="fallback-main">
            <p class="fallback-kicker">PHOTO ARCHIVE</p>
            <h3 class="fallback-title">過去の開催フォトアルバム</h3>
            <p class="fallback-text">
              過去のイベントの様子や会場の雰囲気は、Google フォトの共有アルバムでご覧いただけます。
            </p>
          </div>
          <a
            href={galleryConfig.albumUrl}
            target="_blank"
            rel="noopener noreferrer"
            class="fallback-btn"
          >
            Google フォトで写真を見る
            <span aria-hidden="true">↗</span>
          </a>
        </div>
      {/if}
    </div>
  </section>
{/if}

{#if activePhoto && activeIndex !== null}
  <div class="lightbox-backdrop" role="dialog" aria-modal="true" aria-label={activePhoto.name}>
    <div class="lightbox-dialog">
      <div class="lightbox-bar">
        <span class="lightbox-counter">
          {activeIndex + 1} / {photos.length}
        </span>
        <button type="button" class="lightbox-close" onclick={closeLightbox} aria-label="閉じる">
          ✕
        </button>
      </div>

      <div class="lightbox-stage">
        {#if photos.length > 1}
          <button type="button" class="lightbox-nav" onclick={showPrev} aria-label="前の写真">
            ←
          </button>
        {/if}

        <img src={activePhoto.imageUrl} alt={activePhoto.name} class="lightbox-image" />

        {#if photos.length > 1}
          <button type="button" class="lightbox-nav" onclick={showNext} aria-label="次の写真">
            →
          </button>
        {/if}
      </div>

      <p class="lightbox-caption">{activePhoto.name}</p>
    </div>
  </div>
{/if}

<style>
  .gallery-header {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    justify-content: space-between;
    gap: 1rem;
  }

  .gallery-album-link {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.45rem 0.9rem;
    border-radius: var(--radius-sm);
    border: 1px solid var(--color-border-strong);
    background: var(--color-surface);
    color: var(--color-text);
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 600;
    transition:
      border-color 0.15s ease,
      color 0.15s ease,
      background-color 0.15s ease;
  }

  .gallery-album-link:hover {
    border-color: var(--color-primary);
    color: var(--color-primary);
    background: var(--color-primary-light);
  }

  .photo-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 0.85rem;
  }

  .photo-item {
    display: block;
    padding: 0;
    border: 1px solid var(--color-border);
    border-radius: var(--radius-sm);
    overflow: hidden;
    background: var(--color-surface-muted);
    aspect-ratio: 4 / 3;
    cursor: pointer;
    transition: border-color 0.15s ease;
  }

  .photo-item:hover {
    border-color: var(--color-primary);
  }

  .photo-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }

  .gallery-fallback {
    display: grid;
    grid-template-columns: 1fr auto;
    gap: 1.5rem 2rem;
    align-items: center;
    padding: 1.5rem 1.75rem;
    border-radius: var(--radius-md);
    border: 1px solid var(--color-border);
    background: var(--color-surface-muted);
  }

  .fallback-kicker {
    margin: 0 0 0.3rem;
    font-family: var(--font-mono);
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.08em;
    color: var(--color-primary);
  }

  .fallback-title {
    margin: 0 0 0.4rem;
    font-size: 1.02rem;
    font-weight: 700;
    color: var(--color-text);
  }

  .fallback-text {
    margin: 0;
    font-size: 0.88rem;
    color: var(--color-text-muted);
    line-height: 1.65;
  }

  .fallback-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
    padding: 0.65rem 1.15rem;
    border-radius: var(--radius-sm);
    border: 1px solid var(--color-border-strong);
    background: var(--color-surface);
    color: var(--color-text);
    text-decoration: none;
    font-size: 0.86rem;
    font-weight: 600;
    white-space: nowrap;
    transition:
      border-color 0.15s ease,
      color 0.15s ease,
      background-color 0.15s ease;
  }

  .fallback-btn:hover {
    border-color: var(--color-primary);
    color: var(--color-primary);
    background: var(--color-primary-light);
  }

  /* Lightbox */
  .lightbox-backdrop {
    position: fixed;
    inset: 0;
    z-index: 100;
    background: rgba(17, 24, 39, 0.88);
    display: grid;
    place-items: center;
    padding: 1.25rem;
  }

  .lightbox-dialog {
    width: 100%;
    max-width: 920px;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
  }

  .lightbox-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    color: #ffffff;
  }

  .lightbox-counter {
    font-family: var(--font-mono);
    font-size: 0.82rem;
    color: rgba(255, 255, 255, 0.8);
  }

  .lightbox-close {
    cursor: pointer;
    padding: 0.35rem 0.65rem;
    border-radius: var(--radius-sm);
    border: 1px solid rgba(255, 255, 255, 0.25);
    background: rgba(255, 255, 255, 0.08);
    color: #ffffff;
    font-size: 0.9rem;
  }

  .lightbox-stage {
    display: grid;
    grid-template-columns: auto 1fr auto;
    align-items: center;
    gap: 0.75rem;
  }

  .lightbox-nav {
    cursor: pointer;
    width: 2.5rem;
    height: 2.5rem;
    border-radius: var(--radius-sm);
    border: 1px solid rgba(255, 255, 255, 0.25);
    background: rgba(255, 255, 255, 0.1);
    color: #ffffff;
    font-size: 1.05rem;
  }

  .lightbox-image {
    max-height: 75vh;
    width: 100%;
    object-fit: contain;
    border-radius: var(--radius-sm);
    background: #000000;
  }

  .lightbox-caption {
    margin: 0;
    text-align: center;
    font-family: var(--font-mono);
    font-size: 0.78rem;
    color: rgba(255, 255, 255, 0.78);
  }

  @media (max-width: 760px) {
    .gallery-fallback {
      grid-template-columns: 1fr;
      padding: 1.25rem;
      gap: 1.15rem;
    }

    .fallback-btn {
      width: 100%;
    }
  }
</style>
