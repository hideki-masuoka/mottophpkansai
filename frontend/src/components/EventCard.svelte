<script lang="ts">
  import type { EventItem } from '../types';
  import ContributorList from './ContributorList.svelte';
  import ShareButtons from './ShareButtons.svelte';

  interface Props {
    event: EventItem;
    hashtag?: string;
  }

  let { event, hashtag = '#mottophpkansai' }: Props = $props();

  const isUpcoming = $derived(event.status === 'upcoming');
  const sponsors = $derived(event.sponsors ?? []);
  const supporters = $derived(event.supporters ?? []);
  const hasContributors = $derived(sponsors.length > 0 || supporters.length > 0);
</script>

<article class="event-card" class:is-upcoming={isUpcoming} class:is-past={!isUpcoming}>
  {#if isUpcoming}
    <div class="card-top">
      <span class="status-badge upcoming">募集中</span>
      <span class="area-label">{event.area}</span>
    </div>

    <h3 class="event-title">{event.title}</h3>

    <div class="event-date-highlight">
      <span class="date-label">開催日時</span>
      <time class="date-value">{event.displayDate}</time>
    </div>

    <dl class="event-meta">
      <div class="meta-row">
        <dt>会場</dt>
        <dd>{event.venue}</dd>
      </div>
    </dl>

    <p class="event-summary">{event.summary}</p>

    {#if event.tags.length > 0}
      <ul class="tag-list" aria-label="タグ">
        {#each event.tags as tag (tag)}
          <li class="tag">#{tag}</li>
        {/each}
      </ul>
    {/if}

    {#if hasContributors}
      <div class="contributors-section">
        <ContributorList label="スポンサー" items={sponsors} variant="sponsor" />
        <ContributorList label="開催支援者" items={supporters} variant="supporter" />
      </div>
    {/if}

    <div class="card-footer">
      <a href={event.url} target="_blank" rel="noopener noreferrer" class="event-link primary">
        connpassで参加登録する
        <span aria-hidden="true">↗</span>
      </a>
      <ShareButtons title={event.title} url={event.url} {hashtag} />
    </div>
  {:else}
    <div class="archive-aside">
      <div class="archive-badges">
        <span class="status-badge past">開催終了</span>
        <span class="area-label">{event.area}</span>
      </div>
      <dl class="archive-meta">
        <div class="archive-meta-item">
          <dt class="sr-only">日時</dt>
          <dd class="archive-date">{event.displayDate}</dd>
        </div>
        <div class="archive-meta-item">
          <dt class="sr-only">会場</dt>
          <dd class="archive-venue">{event.venue}</dd>
        </div>
      </dl>
    </div>

    <div class="archive-main">
      <h3 class="archive-title">{event.title}</h3>
      <p class="archive-summary">{event.summary}</p>

      {#if hasContributors}
        <div class="archive-contributors">
          <ContributorList label="スポンサー" items={sponsors} variant="sponsor" />
          <ContributorList label="開催支援者" items={supporters} variant="supporter" />
        </div>
      {/if}

      <div class="archive-footer">
        {#if event.tags.length > 0}
          <ul class="tag-list compact" aria-label="タグ">
            {#each event.tags as tag (tag)}
              <li class="tag">#{tag}</li>
            {/each}
          </ul>
        {/if}

        <a href={event.url} target="_blank" rel="noopener noreferrer" class="archive-link">
          connpassで詳細を見る
          <span aria-hidden="true">↗</span>
        </a>
        <ShareButtons title={event.title} url={event.url} {hashtag} compact />
      </div>
    </div>
  {/if}
</article>

<style>
  .sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
  }

  /* Upcoming card */
  .event-card.is-upcoming {
    display: flex;
    flex-direction: column;
    height: 100%;
    padding: 1.5rem;
    border-radius: var(--radius-md);
    background: var(--color-surface);
    border: 1px solid var(--color-border);
    border-top: 3px solid var(--color-primary);
    transition: border-color 0.15s ease;
  }

  .event-card.is-upcoming:hover {
    border-color: var(--color-primary);
  }

  .card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
    margin-bottom: 0.85rem;
  }

  .status-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.18rem 0.55rem;
    border-radius: var(--radius-sm);
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.02em;
  }

  .status-badge.upcoming {
    background: var(--color-success-light);
    color: var(--color-success);
    border: 1px solid rgba(4, 120, 87, 0.2);
  }

  .status-badge.past {
    background: var(--color-surface-muted);
    color: var(--color-text-subtle);
    border: 1px solid var(--color-border);
  }

  .area-label {
    font-family: var(--font-mono);
    font-size: 0.76rem;
    font-weight: 500;
    color: var(--color-text-muted);
    padding: 0.16rem 0.5rem;
    border-radius: var(--radius-sm);
    background: var(--color-surface-muted);
    border: 1px solid var(--color-border);
  }

  .event-title {
    margin: 0 0 0.75rem;
    font-size: 1.1rem;
    font-weight: 700;
    line-height: 1.4;
    color: var(--color-text);
  }

  .event-date-highlight {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
    width: 100%;
    margin: 0 0 0.95rem;
    padding: 0.85rem 1.05rem;
    border-radius: var(--radius-md);
    background: var(--color-primary);
    color: #ffffff;
  }

  .date-label {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    color: rgba(255, 255, 255, 0.85);
  }

  .date-value {
    font-family: var(--font-mono);
    font-size: 1.5em;
    font-weight: 700;
    line-height: 1.2;
    letter-spacing: -0.02em;
    color: #ffffff;
  }

  .event-meta {
    margin: 0 0 1rem;
    padding: 0.75rem 0.85rem;
    border-radius: var(--radius-sm);
    border: 1px solid var(--color-border);
    background: var(--color-surface-muted);
    display: grid;
    gap: 0.35rem;
  }

  .meta-row {
    display: grid;
    grid-template-columns: 3rem 1fr;
    gap: 0.5rem;
    font-size: 0.85rem;
  }

  .meta-row dt {
    font-weight: 600;
    color: var(--color-text-subtle);
  }

  .meta-row dd {
    margin: 0;
    color: var(--color-text);
    font-weight: 500;
  }

  .event-summary {
    margin: 0 0 1rem;
    font-size: 0.9rem;
    color: var(--color-text-muted);
    line-height: 1.65;
    flex-grow: 1;
  }

  .tag-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.35rem;
    list-style: none;
    margin: 0 0 1.25rem;
    padding: 0;
  }

  .tag-list.compact {
    margin: 0;
  }

  .tag {
    padding: 0.14rem 0.45rem;
    border-radius: var(--radius-sm);
    border: 1px solid var(--color-border);
    background: var(--color-surface-muted);
    color: var(--color-text-muted);
    font-family: var(--font-mono);
    font-size: 0.74rem;
    font-weight: 500;
  }

  .contributors-section {
    display: flex;
    flex-direction: column;
    gap: 0.85rem;
    margin: 0 0 1.25rem;
    padding-top: 0.9rem;
    border-top: 1px solid var(--color-border);
  }

  .card-footer {
    margin-top: auto;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 0.9rem;
  }

  .event-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.45rem;
    width: 100%;
    padding: 0.8rem 1.2rem;
    border-radius: var(--radius-md);
    border: 1px solid #c83232;
    background: #c83232;
    color: #ffffff;
    text-decoration: none;
    font-size: 0.96rem;
    font-weight: 700;
    transition:
      background-color 0.15s ease,
      border-color 0.15s ease;
  }

  .event-link:hover {
    background: #a82424;
    border-color: #a82424;
  }

  /* Past archive row */
  .event-card.is-past {
    display: grid;
    grid-template-columns: 240px 1fr;
    gap: 1.25rem 2rem;
    padding: 1.5rem 0;
    border-bottom: 1px solid var(--color-border);
    align-items: start;
  }

  .archive-aside {
    display: flex;
    flex-direction: column;
    gap: 0.6rem;
  }

  .archive-badges {
    display: flex;
    align-items: center;
    gap: 0.45rem;
  }

  .archive-meta {
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
  }

  .archive-meta-item dd {
    margin: 0;
  }

  .archive-date {
    font-family: var(--font-mono);
    font-size: 0.8rem;
    font-weight: 500;
    color: var(--color-text);
  }

  .archive-venue {
    font-size: 0.82rem;
    color: var(--color-text-muted);
    line-height: 1.45;
  }

  .archive-main {
    display: flex;
    flex-direction: column;
    gap: 0.65rem;
  }

  .archive-title {
    margin: 0;
    font-size: 1.05rem;
    font-weight: 700;
    line-height: 1.4;
    color: var(--color-text);
  }

  .archive-summary {
    margin: 0;
    font-size: 0.88rem;
    color: var(--color-text-muted);
    line-height: 1.65;
  }

  .archive-contributors {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem 1.75rem;
    padding-top: 0.35rem;
  }

  .archive-footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.9rem 1.25rem;
    margin-top: 0.35rem;
  }

  .archive-link {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    margin-left: auto;
    font-size: 0.84rem;
    font-weight: 600;
    color: var(--color-primary);
    text-decoration: none;
    padding: 0.25rem 0;
    border-bottom: 1px solid transparent;
    transition:
      color 0.15s ease,
      border-color 0.15s ease;
  }

  .archive-link:hover {
    color: var(--color-primary-dark);
    border-bottom-color: var(--color-primary-dark);
  }

  @media (max-width: 760px) {
    .event-card.is-past {
      grid-template-columns: 1fr;
      gap: 0.85rem;
    }

    .archive-link {
      margin-left: 0;
    }
  }
</style>
