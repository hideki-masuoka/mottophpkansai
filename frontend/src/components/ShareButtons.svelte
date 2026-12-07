<script lang="ts">
  interface Props {
    title: string;
    url: string;
    hashtag?: string;
    compact?: boolean;
  }

  let { title, url, hashtag = '#mottophpkansai', compact = false }: Props = $props();
  let copied = $state(false);

  const shareText = $derived(`${title} ${hashtag}`);
  const xIntentUrl = $derived(
    `https://twitter.com/intent/tweet?text=${encodeURIComponent(shareText)}&url=${encodeURIComponent(url)}`,
  );
  const bskyIntentUrl = $derived(
    `https://bsky.app/intent/compose?text=${encodeURIComponent(`${shareText}\n${url}`)}`,
  );
  const fbShareUrl = $derived(
    `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`,
  );
  const hatenaUrl = $derived(
    `https://b.hatena.ne.jp/entry/panel/?url=${encodeURIComponent(url)}&btitle=${encodeURIComponent(title)}`,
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

  async function webShare(): Promise<void> {
    if (typeof navigator.share === 'function') {
      try {
        await navigator.share({ title, text: shareText, url });
        return;
      } catch (err) {
        if (err instanceof Error && err.name === 'AbortError') return;
      }
    }
    await copyLink();
  }
</script>

<div class="share-buttons" class:compact aria-label="SNS共有">
  <a href={xIntentUrl} target="_blank" rel="noopener noreferrer" class="share-btn share-btn-x">
    X でポスト
  </a>
  <a
    href={bskyIntentUrl}
    target="_blank"
    rel="noopener noreferrer"
    class="share-btn share-btn-bluesky"
  >
    Bluesky
  </a>
  <a
    href={fbShareUrl}
    target="_blank"
    rel="noopener noreferrer"
    class="share-btn share-btn-facebook"
  >
    Facebook
  </a>
  <a href={hatenaUrl} target="_blank" rel="noopener noreferrer" class="share-btn share-btn-hatena">
    はてブ
  </a>
  <button type="button" class="share-btn" onclick={webShare}>共有</button>
  <button type="button" class="share-btn" onclick={copyLink}>
    {copied ? 'コピーしました' : 'リンクをコピー'}
  </button>
</div>

<style>
  .share-buttons {
    display: inline-flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.4rem;
  }

  .share-btn {
    display: inline-flex;
    align-items: center;
    padding: 0.35rem 0.65rem;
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
    padding: 0.25rem 0.5rem;
    font-size: 0.72rem;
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

  .share-btn-bluesky {
    background: #0285ff;
    border-color: #0285ff;
    color: #ffffff;
  }

  .share-btn-bluesky:hover {
    background: #006ce0;
    border-color: #006ce0;
    color: #ffffff;
  }

  .share-btn-facebook {
    background: #1877f2;
    border-color: #1877f2;
    color: #ffffff;
  }

  .share-btn-facebook:hover {
    background: #145dbf;
    border-color: #145dbf;
    color: #ffffff;
  }

  .share-btn-hatena {
    background: #00a4de;
    border-color: #00a4de;
    color: #ffffff;
  }

  .share-btn-hatena:hover {
    background: #0089ba;
    border-color: #0089ba;
    color: #ffffff;
  }
</style>
