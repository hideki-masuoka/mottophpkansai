<script lang="ts">
  interface Props {
    title: string;
    url: string;
    hashtag?: string;
    compact?: boolean;
  }

  let { title, url, hashtag = '#mottophpkansai', compact = false }: Props = $props();
  let copied = $state(false);

  const xIntentUrl = $derived(
    `https://twitter.com/intent/tweet?text=${encodeURIComponent(`${title} ${hashtag}`)}&url=${encodeURIComponent(url)}`,
  );

  async function copyLink(): Promise<void> {
    if (!navigator.clipboard) return;
    try {
      await navigator.clipboard.writeText(url);
      copied = true;
      setTimeout(() => {
        copied = false;
      }, 2000);
    } catch {
      // ignore clipboard errors
    }
  }
</script>

<div class="share-buttons" class:compact aria-label="SNS共有">
  <a
    href={xIntentUrl}
    target="_blank"
    rel="noopener noreferrer"
    class="share-btn share-btn-x"
  >
    X でポスト
  </a>
  <button type="button" class="share-btn" onclick={copyLink}>
    {copied ? 'コピーしました' : 'リンクをコピー'}
  </button>
</div>

<style>
  .share-buttons {
    display: inline-flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.45rem;
  }

  .share-btn {
    display: inline-flex;
    align-items: center;
    padding: 0.35rem 0.7rem;
    border-radius: var(--radius-sm);
    border: 1px solid var(--color-border-strong);
    background: var(--color-surface);
    color: var(--color-text);
    font-family: var(--font-sans);
    font-size: 0.78rem;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition:
      border-color 0.15s ease,
      background-color 0.15s ease,
      color 0.15s ease;
  }

  .compact .share-btn {
    padding: 0.25rem 0.55rem;
    font-size: 0.74rem;
  }

  .share-btn:hover {
    border-color: var(--color-primary);
    background: var(--color-primary-light);
    color: var(--color-primary-dark);
  }

  .share-btn-x {
    background: var(--color-text);
    border-color: var(--color-text);
    color: #ffffff;
  }

  .share-btn-x:hover {
    background: #1f2937;
    border-color: #1f2937;
    color: #ffffff;
  }
</style>
