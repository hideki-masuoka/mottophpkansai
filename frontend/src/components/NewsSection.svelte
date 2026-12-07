<script lang="ts">
  import type { NewsItem } from '../types';

  interface Props {
    items: NewsItem[];
  }

  let { items }: Props = $props();
</script>

{#if items.length > 0}
  <section id="news" class="section" aria-labelledby="news-heading">
    <div class="container">
      <div class="section-header news-header">
        <div>
          <p class="section-index">NEWS</p>
          <h2 id="news-heading" class="section-title">最新のお知らせ</h2>
        </div>
        <a href="/news" class="all-news-link">お知らせ一覧を見る &rarr;</a>
      </div>

      <ul class="news-list">
        {#each items as item (item.slug)}
          <li class="news-row">
            <a href={`/news/${item.slug}`} class="news-link">
              <div class="news-meta">
                <time class="news-date" datetime={item.publishedAt}>{item.publishedAt}</time>
                <span class="news-category">{item.category}</span>
              </div>
              <span class="news-title">{item.title}</span>
            </a>
          </li>
        {/each}
      </ul>
    </div>
  </section>
{/if}

<style>
  .news-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 1rem;
    flex-wrap: wrap;
  }

  .all-news-link {
    font-size: 0.88rem;
    font-weight: 600;
    color: var(--color-primary);
    text-decoration: none;
  }

  .all-news-link:hover {
    text-decoration: underline;
  }

  .news-list {
    list-style: none;
    margin: 0;
    padding: 0;
    border-top: 1px solid var(--color-border);
  }

  .news-row {
    border-bottom: 1px solid var(--color-border);
  }

  .news-link {
    display: flex;
    align-items: baseline;
    gap: 1rem;
    padding: 0.95rem 0.25rem;
    text-decoration: none;
    transition: background-color 0.15s ease;
  }

  .news-link:hover {
    background: var(--color-surface-muted);
  }

  .news-link:hover .news-title {
    color: var(--color-primary);
    text-decoration: underline;
  }

  .news-meta {
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    flex-shrink: 0;
  }

  .news-date {
    font-family: var(--font-mono);
    font-size: 0.82rem;
    color: var(--color-text-subtle);
  }

  .news-category {
    display: inline-block;
    padding: 0.1rem 0.55rem;
    border-radius: var(--radius-pill);
    background: var(--color-primary-light);
    color: var(--color-primary);
    font-size: 0.74rem;
    font-weight: 600;
  }

  .news-title {
    font-size: 0.96rem;
    font-weight: 600;
    color: var(--color-text);
    line-height: 1.45;
  }

  @media (max-width: 640px) {
    .news-link {
      flex-direction: column;
      gap: 0.35rem;
    }
  }
</style>
